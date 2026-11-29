<?php
include 'includes/header.php';

// Fetch questions from the database
$questions = [];
$sql = "SELECT 
            q.id, q.title, q.created_at, 
            u.username,
            (SELECT COUNT(*) FROM answers WHERE question_id = q.id) as answer_count,
            (SELECT SUM(vote_value) FROM votes WHERE post_id = q.id AND post_type = 'question') as vote_count,
            GROUP_CONCAT(t.name SEPARATOR ', ') as tags
        FROM questions q
        JOIN users u ON q.user_id = u.id
        LEFT JOIN question_tags qt ON q.id = qt.question_id
        LEFT JOIN tags t ON qt.tag_id = t.id
        GROUP BY q.id
        ORDER BY q.created_at DESC";

$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }
}
?>
<title><?= $lang['dashboard_title'] ?> - <?= $lang['app_name'] ?></title>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0"><?= $lang['all_questions'] ?></h1>
</div>

<?php if (empty($questions)): ?>
    <div class="text-center p-5 bg-white rounded border">
        <h4><?= $lang['no_questions_found'] ?></h4>
        <p>Be the first to ask a question!</p>
    </div>
<?php else: ?>
    <?php foreach ($questions as $q): ?>
        <div class="card question-card mb-3">
            <div class="stats-container">
                <div class="stats-item">
                    <strong><?= (int)$q['vote_count'] ?></strong>
                    <span><?= $lang['votes'] ?></span>
                </div>
                <div class="stats-item">
                    <strong><?= $q['answer_count'] ?></strong>
                    <span><?= $lang['answers'] ?></span>
                </div>
            </div>
            <div class="content-container">
                <h4 class="card-title h5 mb-2"><a href="question.php?id=<?= $q['id'] ?>"><?= htmlspecialchars($q['title']) ?></a></h4>
                <div class="meta-container">
                    <div class="tags-container">
                        <?php
                        if (!empty($q['tags'])) {
                            $tags_array = explode(', ', $q['tags']);
                            foreach ($tags_array as $tag) {
                                echo '<a href="tags.php?name=' . urlencode($tag) . '" class="badge bg-secondary text-decoration-none me-1">' . htmlspecialchars($tag) . '</a>';
                            }
                        }
                        ?>
                    </div>
                    <div class="user-container text-end">
                        <small class="text-muted">
                            <?= $lang['asked_on'] ?> <?= date("d M Y", strtotime($q['created_at'])) ?><br>
                            <?= $lang['by'] ?> <a href="profile.php?username=<?= htmlspecialchars($q['username']) ?>" class="text-decoration-none"><?= htmlspecialchars($q['username']) ?></a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>