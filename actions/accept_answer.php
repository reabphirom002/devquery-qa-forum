<?php
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['question_id'], $_POST['answer_id'])) {
    $user_id = $_SESSION['user_id'];
    $question_id = $_POST['question_id'];
    $answer_id = $_POST['answer_id'];

    // Verify that the current user is the owner of the question
    $stmt_verify = $conn->prepare("SELECT user_id FROM questions WHERE id = ?");
    $stmt_verify->bind_param("i", $question_id);
    $stmt_verify->execute();
    $result = $stmt_verify->get_result();

    if ($result->num_rows === 1) {
        $question_owner_id = $result->fetch_assoc()['user_id'];
        if ($question_owner_id == $user_id) {
            // User is the owner, proceed to update
            $stmt_update = $conn->prepare("UPDATE questions SET accepted_answer_id = ? WHERE id = ?");
            $stmt_update->bind_param("ii", $answer_id, $question_id);
            $stmt_update->execute();
            $_SESSION['message'] = $lang['answer_accepted_successfully'];
        }
    }
}

header("Location: ../question.php?id=" . $question_id);
exit();
