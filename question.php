<?php
include 'includes/header.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$question_id = $_GET['id'];

// Handle new answer submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['post_answer'])) {
    if (isset($_SESSION['user_id'])) {
        $content = trim($_POST['content']);
        if (!empty($content)) {
            $stmt_post = $conn->prepare("INSERT INTO answers (question_id, user_id, content) VALUES (?, ?, ?)");
            $stmt_post->bind_param("iis", $question_id, $_SESSION['user_id'], $content);
            if ($stmt_post->execute()) {
                $_SESSION['message'] = $lang['answer_posted_successfully'];
                header("Location: question.php?id=" . $question_id);
                exit();
            }
        }
    }
}


// Fetch Question Details
$sql_q = "SELECT 
            q.*, u.username,
            (SELECT SUM(vote_value) FROM votes WHERE post_id = q.id AND post_type = 'question') as vote_count
          FROM questions q
          JOIN users u ON q.user_id = u.id
          WHERE q.id = ?";
$stmt_q = $conn->prepare($sql_q);
$stmt_q->bind_param("i", $question_id);
$stmt_q->execute();
$result_q = $stmt_q->get_result();
if ($result_q->num_rows === 0) {
    header("Location: index.php");
    exit();
}
$question = $result_q->fetch_assoc();


// Fetch Answers
$answers = [];
$sql_a = "SELECT
            a.*, u.username,
            (SELECT SUM(vote_value) FROM votes WHERE post_id = a.id AND post_type = 'answer') as vote_count
          FROM answers a
          JOIN users u ON a.user_id = u.id
          WHERE a.question_id = ?
          ORDER BY (a.id = ?) DESC, vote_count DESC"; // Show accepted answer first
$stmt_a = $conn->prepare($sql_a);
$accepted_answer_id = $question['accepted_answer_id'] ?? 0;
$stmt_a->bind_param("ii", $question_id, $accepted_answer_id);
$stmt_a->execute();
$result_a = $stmt_a->get_result();
while ($row = $result_a->fetch_assoc()) {
    $answers[] = $row;
}

?>
<title><?= htmlspecialchars($question['title']) ?> - <?= $lang['app_name'] ?></title>

<?php if (isset($_SESSION['message'])): ?>
    <div class="alert alert-success"><?= $_SESSION['message'] ?></div>
<?php unset($_SESSION['message']);
endif; ?>

<div class="row">
    <!-- Main Content -->
    <div class="col-md-9">
        <!-- Question Section -->
        <div class="d-flex align-items-start">
            <!-- Voting System HTML -->
            <div class="vote-container text-center me-3 flex-shrink-0">
                <form action="actions/vote.php" method="POST" class="vote-form d-inline">
                    <input type="hidden" name="post_id" value="<?= $question['id'] ?>">
                    <input type="hidden" name="post_type" value="question">
                    <input type="hidden" name="vote_value" value="1">
                    <button type="submit" class="btn btn-sm btn-outline-secondary border-0"><i class="bi bi-caret-up-fill fs-4"></i></button>
                </form>
                <h4 class="vote-score my-1 fw-bold"><?= (int)$question['vote_count'] ?></h4>
                <form action="actions/vote.php" method="POST" class="vote-form d-inline">
                    <input type="hidden" name="post_id" value="<?= $question['id'] ?>">
                    <input type="hidden" name="post_type" value="question">
                    <input type="hidden" name="vote_value" value="-1">
                    <button type="submit" class="btn btn-sm btn-outline-secondary border-0"><i class="bi bi-caret-down-fill fs-4"></i></button>
                </form>
            </div>
            <div class="card flex-grow-1">
                <div class="card-body">
                    <h1 class="h3"><?= htmlspecialchars($question['title']) ?></h1>
                    <hr>
                    <div class="fs-5"><?= nl2br(htmlspecialchars($question['content'])) ?></div>
                    <hr>
                    <p class="small text-muted mb-0 text-end"><?= $lang['asked_on'] ?> <?= date("d M Y", strtotime($question['created_at'])) ?> <?= $lang['by'] ?> <a href="profile.php?username=<?= htmlspecialchars($question['username']) ?>" class="text-decoration-none"><strong><?= htmlspecialchars($question['username']) ?></strong></a></p>
                </div>
            </div>
        </div>

        <!-- Answers Section -->
        <h3 class="my-4"><?= count($answers) ?> <?= $lang['answers'] ?></h3>
        <?php foreach ($answers as $answer): ?>
            <?php $is_accepted = ($answer['id'] == $question['accepted_answer_id']); ?>
            <div class="d-flex align-items-start mb-3">
                <div class="vote-container text-center me-3 flex-shrink-0">
                    <form action="actions/vote.php" method="POST" class="vote-form d-inline">
                        <input type="hidden" name="post_id" value="<?= $answer['id'] ?>">
                        <input type="hidden" name="post_type" value="answer">
                        <input type="hidden" name="vote_value" value="1">
                        <button type="submit" class="btn btn-sm btn-outline-secondary border-0"><i class="bi bi-caret-up-fill fs-4"></i></button>
                    </form>
                    <h4 class="vote-score my-1 fw-bold"><?= (int)$answer['vote_count'] ?></h4>
                    <form action="actions/vote.php" method="POST" class="vote-form d-inline">
                        <input type="hidden" name="post_id" value="<?= $answer['id'] ?>">
                        <input type="hidden" name="post_type" value="answer">
                        <input type="hidden" name="vote_value" value="-1">
                        <button type="submit" class="btn btn-sm btn-outline-secondary border-0"><i class="bi bi-caret-down-fill fs-4"></i></button>
                    </form>

                    <?php if ($is_accepted): ?>
                        <i class="bi bi-check-circle-fill text-success fs-3 mt-2" title="<?= $lang['accepted_answer'] ?>"></i>
                    <?php endif; ?>

                </div>
                <div class="card flex-grow-1 <?= $is_accepted ? 'border-success border-2' : '' ?>">
                    <div class="card-body">
                        <div class="fs-5"><?= nl2br(htmlspecialchars($answer['content'])) ?></div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted"><?= $lang['answered_on'] ?> <?= date("d M Y", strtotime($answer['created_at'])) ?> <?= $lang['by'] ?><a href="profile.php?username=<?= htmlspecialchars($answer['username']) ?>" class="text-decoration-none"><strong><?= htmlspecialchars($answer['username']) ?></strong></a>
                            </small>
                            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $question['user_id'] && !$question['accepted_answer_id']): ?>
                                <form action="actions/accept_answer.php" method="POST" class="d-inline">
                                    <input type="hidden" name="question_id" value="<?= $question_id ?>">
                                    <input type="hidden" name="answer_id" value="<?= $answer['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-success">Accept Answer</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <!-- Post Answer Form -->
        <hr class="my-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><?= $lang['your_answer'] ?></h5>
            </div>
            <div class="card-body">
                <form action="question.php?id=<?= $question_id ?>" method="POST">
                    <div class="mb-3"><textarea class="form-control" name="content" rows="6" required></textarea></div>
                    <button type="submit" name="post_answer" class="btn btn-primary"><?= $lang['post_your_answer'] ?></button>
                </form>
            </div>
        </div>
    </div>
    <!-- Sidebar (Optional) -->
    <div class="col-md-3">
        <!-- You can add related questions or ads here later -->
    </div>
</div>

<?php include 'includes/footer.php'; ?>