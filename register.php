<?php
require_once 'config/db.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['confirm_password'];

    if ($password !== $password_confirm) {
        $error = $lang['passwords_no_match'];
    } else {
        $stmt_check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt_check->bind_param("ss", $username, $email);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            $error = $lang['email_username_taken'];
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt_insert = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("sss", $username, $email, $hashed_password);
            if ($stmt_insert->execute()) {
                $success = $lang['registration_success'];
            } else {
                $error = $lang['registration_failed'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?? 'en' ?>">

<head>
    <title><?= $lang['register'] ?> - <?= $lang['app_name'] ?></title>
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
                <h2 class="fw-bold"><?= $lang['register_welcome'] ?></h2>
                <p class="text-muted"><?= $lang['register_prompt'] ?></p>
            </div>

            <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
            <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

            <form action="register.php" method="POST">
                <div class="mb-3"><label class="form-label"><?= $lang['username'] ?></label><input type="text" name="username" class="form-control" required></div>
                <div class="mb-3"><label class="form-label"><?= $lang['email'] ?></label><input type="email" name="email" class="form-control" required></div>
                <div class="mb-3"><label class="form-label"><?= $lang['password'] ?></label><input type="password" name="password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label"><?= $lang['confirm_password'] ?></label><input type="password" name="confirm_password" class="form-control" required></div>
                <div class="d-grid mt-4"><button type="submit" class="btn btn-primary"><?= $lang['register'] ?></button></div>
            </form>
            <p class="text-center small mt-3"><?= $lang['already_account'] ?> <a href="login.php"><?= $lang['login_now'] ?></a></p>
        </div>
    </div>
</body>

</html>