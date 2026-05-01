<?php
require_once __DIR__ . '/../includes/functions.php';
if (is_admin_logged_in()) {
    redirect('dashboard.php');
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $mysqli->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    $stmt->close();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        redirect('dashboard.php');
    } else {
        $error = t('login_error');
    }
}
$pageTitle = SITE_NAME . ' - ' . raw_t('admin_login');
include __DIR__ . '/../includes/header.php';
?>
<section class="section">
    <div class="container narrow">
        <div class="glass-card login-card">
            <h1><?= t('admin_login') ?></h1>
            <?php if ($error): ?><div class="alert-error"><?= e($error) ?></div><?php endif; ?>
            <form method="POST" class="admin-form">
                <label><?= t('username') ?></label>
                <input type="text" name="username" required>
                <label><?= t('password') ?></label>
                <input type="password" name="password" required>
                <button type="submit" class="btn btn-primary btn-full"><?= t('login') ?></button>
            </form>
            <p class="muted">Demo login: <strong>admin</strong> / <strong>admin123</strong></p>
        </div>
    </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
