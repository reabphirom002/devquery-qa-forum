<?php
require_once '../config/db.php';
header('Content-Type: application/json');

// --- 1. PRELIMINARY CHECKS ---
// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit();
}
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to vote.']);
    exit();
}
// Check if all required data is sent
if (!isset($_POST['post_id'], $_POST['post_type'], $_POST['vote_value'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required data.']);
    exit();
}

// --- 2. SANITIZE & VALIDATE INPUT ---
$user_id = $_SESSION['user_id'];
$post_id = (int)$_POST['post_id'];
$post_type = $_POST['post_type'];
$vote_value = (int)$_POST['vote_value'];

if (!in_array($post_type, ['question', 'answer'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid post type.']);
    exit();
}
if (!in_array($vote_value, [1, -1])) {
    echo json_encode(['success' => false, 'message' => 'Invalid vote value.']);
    exit();
}

// --- 3. DATABASE TRANSACTION ---
$conn->begin_transaction();

try {
    // Get post owner's ID for reputation update
    $table = ($post_type == 'question') ? 'questions' : 'answers';
    $stmt_owner = $conn->prepare("SELECT user_id FROM `$table` WHERE id = ?");
    $stmt_owner->bind_param("i", $post_id);
    $stmt_owner->execute();
    $result_owner = $stmt_owner->get_result();
    if ($result_owner->num_rows === 0) {
        throw new Exception("Post not found.");
    }
    $post_owner_id = $result_owner->fetch_assoc()['user_id'];

    // Check if user is trying to vote on their own post
    if ($user_id == $post_owner_id) {
        throw new Exception("You cannot vote on your own post.");
    }

    // Function to update reputation
    function updateReputation($conn, $target_user_id, $change)
    {
        $stmt_rep = $conn->prepare("UPDATE users SET reputation = reputation + ? WHERE id = ?");
        $stmt_rep->bind_param("ii", $change, $target_user_id);
        $stmt_rep->execute();
    }

    // Check for existing vote
    $stmt_check = $conn->prepare("SELECT vote_value FROM votes WHERE user_id = ? AND post_id = ? AND post_type = ?");
    $stmt_check->bind_param("iis", $user_id, $post_id, $post_type);
    $stmt_check->execute();
    $result = $stmt_check->get_result();
    $existing_vote = $result->fetch_assoc();

    $rep_change_map = [
        'question' => ['up' => 5, 'down' => -2],
        'answer' => ['up' => 10, 'down' => -2]
    ];

    if ($existing_vote) { // User has voted before
        $old_vote = $existing_vote['vote_value'];
        // Reverse old reputation change
        updateReputation($conn, $post_owner_id, ($old_vote > 0 ? -$rep_change_map[$post_type]['up'] : -$rep_change_map[$post_type]['down']));
        if ($old_vote < 0) updateReputation($conn, $user_id, 1); // Give back rep to downvoter

        if ($old_vote == $vote_value) { // User cancels their vote
            $stmt_del = $conn->prepare("DELETE FROM votes WHERE user_id = ? AND post_id = ? AND post_type = ?");
            $stmt_del->bind_param("iis", $user_id, $post_id, $post_type);
            $stmt_del->execute();
        } else { // User changes their vote
            $stmt_update = $conn->prepare("UPDATE votes SET vote_value = ? WHERE user_id = ? AND post_id = ? AND post_type = ?");
            $stmt_update->bind_param("iiis", $vote_value, $user_id, $post_id, $post_type);
            $stmt_update->execute();
            // Apply new reputation change
            updateReputation($conn, $post_owner_id, ($vote_value > 0 ? $rep_change_map[$post_type]['up'] : $rep_change_map[$post_type]['down']));
            if ($vote_value < 0) updateReputation($conn, $user_id, -1); // Cost to downvote
        }
    } else { // New vote
        $stmt_insert = $conn->prepare("INSERT INTO votes (user_id, post_id, post_type, vote_value) VALUES (?, ?, ?, ?)");
        $stmt_insert->bind_param("iisi", $user_id, $post_id, $post_type, $vote_value);
        $stmt_insert->execute();
        // Apply new reputation change
        updateReputation($conn, $post_owner_id, ($vote_value > 0 ? $rep_change_map[$post_type]['up'] : $rep_change_map[$post_type]['down']));
        if ($vote_value < 0) updateReputation($conn, $user_id, -1); // Cost to downvote
    }

    // Commit the transaction
    $conn->commit();

    // Recalculate total score and send back
    $stmt_score = $conn->prepare("SELECT SUM(vote_value) as score FROM votes WHERE post_id = ? AND post_type = ?");
    $stmt_score->bind_param("is", $post_id, $post_type);
    $stmt_score->execute();
    $score = $stmt_score->get_result()->fetch_assoc()['score'] ?? 0;

    echo json_encode(['success' => true, 'new_score' => (int)$score]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
