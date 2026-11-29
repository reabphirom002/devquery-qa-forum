<?php
include 'includes/header.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $tags_string = trim($_POST['tags']);

    if (!empty($title) && !empty($content)) {
        $conn->begin_transaction();
        try {
            // 1. Insert the question
            $stmt_q = $conn->prepare("INSERT INTO questions (user_id, title, content) VALUES (?, ?, ?)");
            $stmt_q->bind_param("iss", $user_id, $title, $content);
            $stmt_q->execute();
            $question_id = $conn->insert_id;

            // 2. Handle tags
            $tags_array = array_map('trim', explode(',', $tags_string));
            $tags_array = array_filter($tags_array); // Remove empty tags

            if (!empty($tags_array)) {
                $stmt_tag_find = $conn->prepare("SELECT id FROM tags WHERE name = ?");
                $stmt_tag_insert = $conn->prepare("INSERT INTO tags (name) VALUES (?)");
                $stmt_q_tag_insert = $conn->prepare("INSERT INTO question_tags (question_id, tag_id) VALUES (?, ?)");

                foreach ($tags_array as $tag_name) {
                    // Find if tag exists
                    $stmt_tag_find->bind_param("s", $tag_name);
                    $stmt_tag_find->execute();
                    $result = $stmt_tag_find->get_result();
                    if ($result->num_rows > 0) {
                        $tag_id = $result->fetch_assoc()['id'];
                    } else {
                        // If not, insert it
                        $stmt_tag_insert->bind_param("s", $tag_name);
                        $stmt_tag_insert->execute();
                        $tag_id = $conn->insert_id;
                    }
                    // Link tag to question
                    $stmt_q_tag_insert->bind_param("ii", $question_id, $tag_id);
                    $stmt_q_tag_insert->execute();
                }
            }

            $conn->commit();
            header("Location: question.php?id=" . $question_id); // Redirect to the new question page
            exit();
        } catch (mysqli_sql_exception $exception) {
            $conn->rollback();
            $error = "An error occurred. Please try again.";
        }
    }
}
?>

<h1 class="mb-4"><?= $lang['ask_question'] ?></h1>

<?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<div class="card">
    <div class="card-body">
        <form action="ask.php" method="POST">
            <div class="mb-3">
                <label for="title" class="form-label fw-bold"><?= $lang['title'] ?></label>
                <input type="text" class="form-control" id="title" name="title" placeholder="<?= $lang['title_placeholder'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="content" class="form-label fw-bold"><?= $lang['content'] ?></label>
                <textarea class="form-control" id="content" name="content" rows="8" placeholder="<?= $lang['content_placeholder'] ?>" required></textarea>
            </div>
            <div class="mb-3">
                <label for="tags" class="form-label fw-bold"><?= $lang['tags'] ?></label>
                <input type="text" class="form-control" id="tags" name="tags" placeholder="<?= $lang['tags_placeholder'] ?>">
            </div>
            <button type="submit" class="btn btn-primary"><?= $lang['submit_question'] ?></button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>