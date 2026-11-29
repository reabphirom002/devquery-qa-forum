<?php
require_once 'config/db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();
        }
    }
    $error = $lang['login_failed'];
}
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?? 'en' ?>">

<head>
    <title><?= $lang['login'] ?> - <?= $lang['app_name'] ?></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css?v=<?php echo time(); ?>">
</head>

<body class="auth-body">
    <div class="auth-card card">
        <div class="card-body p-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold"><?= $lang['login_welcome'] ?></h2>
                <p class="text-muted"><?= $lang['login_prompt'] ?></p>
            </div>
            <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label"><?= $lang['email'] ?></label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><?= $lang['password'] ?></label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary"><?= $lang['login'] ?></button>
                </div>
            </form>
            <p class="text-center small mt-3"><?= $lang['no_account'] ?> <a href="register.php"><?= $lang['register_now'] ?></a></p>
        </div>
    </div>