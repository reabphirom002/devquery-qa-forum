<?php
require_once __DIR__ . '/../config/db.php';

$script_name = basename($_SERVER['SCRIPT_NAME']);
if (!isset($_SESSION['user_id']) && $script_name !== 'login.php' && $script_name !== 'register.php') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?? 'en' ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?php echo time(); ?>">
</head>

<body class="<?= ($script_name == 'login.php' || $script_name == 'register.php') ? 'auth-body' : '' ?>">

    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="wrapper">
            <aside class="sidebar">
                <h4 class="mb-4"><a href="index.php" class="text-decoration-none text-dark"><i class="bi bi-chat-left-dots-fill text-primary"></i> <?= $lang['app_name'] ?></a></h4>

                <form action="search.php" method="GET" class="d-flex mb-3">
                    <input class="form-control" type="search" name="q" placeholder="<?= $lang['search'] ?>...">
                </form>

                <nav class="nav flex-column nav-pills">
                    <a class="nav-link <?= ($script_name == 'index.php') ? 'active' : '' ?>" href="index.php"><i class="bi bi-house-door-fill me-2"></i> Home</a>
                    <a class="nav-link <?= ($script_name == 'tags.php') ? 'active' : '' ?>" href="tags.php"><i class="bi bi-tags-fill me-2"></i> Tags</a>
                </nav>
                <hr>
                <a href="ask.php" class="btn btn-primary w-100 mb-3"><?= $lang['ask_question'] ?></a>
                <div class="dropdown mt-auto">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
                    </a>
                    <ul class="dropdown-menu text-small shadow">
                        <li><a class="dropdown-item" href="profile.php?username=<?= htmlspecialchars($_SESSION['username']) ?>"><?= $lang['profile'] ?></a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="logout.php"><?= $lang['logout'] ?></a></li>
                    </ul>
                </div>
            </aside>
            <main class="main-content">
            <?php endif; ?>