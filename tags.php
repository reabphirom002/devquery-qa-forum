<?php
include 'includes/header.php';

$questions = [];
$tag_name = '';

// Check if a specific tag is requested
if (isset($_GET['name'])) {
    $tag_name = $_GET['name'];
    $sql = "SELECT 
                q.id, q.title, q.created_at, u.username,
                (SELECT COUNT(*) FROM answers WHERE question_id = q.id) as answer_count
            FROM questions q
            JOIN users u ON q.user_id = u.id
            JOIN question_tags qt ON q.id = qt.question_id
            JOIN tags t ON qt.tag_id = t.id
            WHERE t.name = ?
            ORDER BY q.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $tag_name);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }
} else {
    // If no tag is specified, list all tags
    $tags = [];
    $sql_tags = "SELECT name, COUNT(qt.question_id) as question_count 
                 FROM tags t
                 LEFT JOIN question_tags qt ON t.id = qt.tag_id
                 GROUP BY t.id
                 ORDER BY question_count DESC";
    $result_tags = $conn->query($sql_tags);
    while ($row = $result_tags->fetch_assoc()) {
        $tags[] = $row;
    }
}
?>

<?php if ($tag_name): ?>
    <title><?= $lang['questions_tagged_with'] ?> "<?= htmlspecialchars($tag_name) ?>" - <?= $lang['app_name'] ?></title>
    <h1 class="mb-4"><?= $lang['questions_tagged_with'] ?> <span class="badge bg-primary fs-5"><?= htmlspecialchars($tag_name) ?></span></h1>
    <div class="list-group">
        <?php foreach ($questions as $q): ?>
            <a href="question.php?id=<?= $q['id'] ?>" class="list-group-item list-group-item-action">
                <h5 class="mb-1"><?= htmlspecialchars($q['title']) ?></h5>
                <small><?= $lang['by'] ?> <?= htmlspecialchars($q['username']) ?></small>
            </a>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <title><?= $lang['all_tags'] ?> - <?= $lang['app_name'] ?></title>
    <h1 class="mb-4"><?= $lang['all_tags'] ?></h1>
    <div class="d-flex flex-wrap">
        <?php foreach ($tags as $tag): ?>
            <a href="tags.php?name=<?= urlencode($tag['name']) ?>" class="btn btn-outline-secondary m-1">
                <?= htmlspecialchars($tag['name']) ?>
                <span class="badge bg-dark ms-1"><?= $tag['question_count'] ?></span>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>