<?php
include 'includes/header.php';

$search_query = isset($_GET['q']) ? trim($_GET['q']) : '';
$questions = [];

if (!empty($search_query)) {
    $search_term = "%" . $search_query . "%";
    $sql = "SELECT 
                q.id, q.title, q.created_at, 
                u.username,
                (SELECT COUNT(*) FROM answers WHERE question_id = q.id) as answer_count
            FROM questions q
            JOIN users u ON q.user_id = u.id
            WHERE q.title LIKE ? OR q.content LIKE ?
            ORDER BY q.created_at DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $search_term, $search_term);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $questions[] = $row;
    }
}
?>
<title><?= $lang['search_results_for'] ?> "<?= htmlspecialchars($search_query) ?>" - <?= $lang['app_name'] ?></title>

<h1 class="mb-4"><?= $lang['search_results_for'] ?> <span class="text-primary">"<?= htmlspecialchars($search_query) ?>"</span></h1>

<div class="list-group">
    <?php if (empty($questions)): ?>
        <p class="text-center text-muted p-4"><?= $lang['no_results_found'] ?></p>
    <?php else: ?>
        <?php foreach ($questions as $q): ?>
            <a href="question.php?id=<?= $q['id'] ?>" class="list-group-item list-group-item-action">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1"><?= htmlspecialchars($q['title']) ?></h5>
                    <small class="text-muted"><?= date("d M Y", strtotime($q['created_at'])) ?></small>
                </div>
                <p class="mb-1 small">
                    <?= $lang['by'] ?> <strong><?= htmlspecialchars($q['username']) ?></strong>
                </p>
                <span class="badge bg-primary me-2"><?= $q['answer_count'] ?> <?= $lang['answers'] ?></span>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>