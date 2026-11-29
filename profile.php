<?php
include 'includes/header.php';

if (!isset($_GET['username'])) {
    header("Location: index.php");
    exit();
}
$username = $_GET['username'];

// 1. Fetch User Data
$stmt_user = $conn->prepare("SELECT id, username, reputation, created_at FROM users WHERE username = ?");
$stmt_user->bind_param("s", $username);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

if ($result_user->num_rows === 0) {
    echo "<div class='alert alert-danger'>" . $lang['user_not_found'] . "</div>";
    include 'includes/footer.php';
    exit();
}
$user = $result_user->fetch_assoc();
$user_id = $user['id'];

// 2. Fetch Questions Asked by this User
$questions_asked = [];
$stmt_q = $conn->prepare("SELECT id, title, created_at FROM questions WHERE user_id = ? ORDER BY created_at DESC");
$stmt_q->bind_param("i", $user_id);
$stmt_q->execute();
$result_q = $stmt_q->get_result();
while ($row = $result_q->fetch_assoc()) {
    $questions_asked[] = $row;
}

// 3. Fetch Answers Given by this User
$answers_given = [];
$stmt_a = $conn->prepare("SELECT a.content, a.created_at, q.id as question_id, q.title as question_title 
                          FROM answers a 
                          JOIN questions q ON a.question_id = q.id 
                          WHERE a.user_id = ? 
                          ORDER BY a.created_at DESC");
$stmt_a->bind_param("i", $user_id);
$stmt_a->execute();
$result_a = $stmt_a->get_result();
while ($row = $result_a->fetch_assoc()) {
    $answers_given[] = $row;
}
?>
<title><?= $lang['profile'] ?>: <?= htmlspecialchars($user['username']) ?> - <?= $lang['app_name'] ?></title>

<div class="card">
    <div class="card-body">
        <h1><?= htmlspecialchars($user['username']) ?></h1>
        <p class="text-muted">
            <?= $lang['member_since'] ?> <?= date("d M Y", strtotime($user['created_at'])) ?> |
            <strong><?= $user['reputation'] ?></strong> <?= $lang['reputation'] ?>
        </p>
    </div>
</div>

<div class="mt-4">
    <ul class="nav nav-tabs" id="profileTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="questions-tab" data-bs-toggle="tab" data-bs-target="#questions" type="button" role="tab"><?= $lang['questions_asked'] ?> (<?= count($questions_asked) ?>)</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="answers-tab" data-bs-toggle="tab" data-bs-target="#answers" type="button" role="tab"><?= $lang['answers_given'] ?> (<?= count($answers_given) ?>)</button>
        </li>
    </ul>
    <div class="tab-content" id="profileTabsContent">
        <!-- Questions Tab Pane -->
        <div class="tab-pane fade show active" id="questions" role="tabpanel">
            <div class="list-group list-group-flush">
                <?php if (empty($questions_asked)): ?>
                    <p class="p-3 text-muted">This user has not asked any questions yet.</p>
                <?php else: ?>
                    <?php foreach ($questions_asked as $q): ?>
                        <a href="question.php?id=<?= $q['id'] ?>" class="list-group-item list-group-item-action">
                            <?= htmlspecialchars($q['title']) ?>
                            <span class="small text-muted float-end"><?= date("d M Y", strtotime($q['created_at'])) ?></span>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <!-- Answers Tab Pane -->
        <div class="tab-pane fade" id="answers" role="tabpanel">
            <div class="list-group list-group-flush">
                <?php if (empty($answers_given)): ?>
                    <p class="p-3 text-muted">This user has not answered any questions yet.</p>
                <?php else: ?>
                    <?php foreach ($answers_given as $a): ?>
                        <a href="question.php?id=<?= $a['question_id'] ?>" class="list-group-item list-group-item-action">
                            <p class="mb-1">Answered on: <strong><?= htmlspecialchars($a['question_title']) ?></strong></p>
                            <small class="text-muted">"<?= htmlspecialchars(substr($a['content'], 0, 100)) ?>..."</small>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>