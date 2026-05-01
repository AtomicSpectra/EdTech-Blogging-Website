<?php
require_once 'includes/config.php';
if (isLoggedIn()) redirect(SITE_URL . '/index.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';

    if (!$email || !$password) {
        $error = 'Please enter your email and password.';
    } else {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            redirect(SITE_URL . '/index.php');
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Sign In';
include 'includes/header.php';
?>

<div class="auth-page">
    <div class="container">
        <div class="auth-card">
            <h1 class="auth-title">Welcome back</h1>
            <p class="auth-subtitle">Sign in to your account to continue reading and commenting.</p>

            <?php if ($error): ?>
            <div class="alert alert-error"><?= sanitize($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" required autofocus placeholder="you@example.com">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn-submit" style="width:100%;">Sign In</button>
            </form>

            <p class="auth-footer">
                Don't have an account? <a href="<?= SITE_URL ?>/register.php">Create one</a>
            </p>
            <p class="auth-footer" style="margin-top:8px;font-size:12px;">
                Default admin: <code>admin@blog.com</code> / <code>password</code>
            </p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
