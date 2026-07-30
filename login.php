<?php

require_once 'includes/db.php';

if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? LIMIT 1");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && (password_verify($password, $user['password']) || $password === $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

if ($user['role'] === 'admin') {

    header('Location: ' . rtrim(BASE_URL, '/') . '/admin/index.php');
    exit();

} elseif ($user['role'] === 'client') {

    header('Location: ' . rtrim(BASE_URL, '/') . '/client/client-index.php');
    exit();

} else {

    header('Location: ' . rtrim(BASE_URL, '/') . '/index.php');
    exit();

}

exit();
    } else {
        $error = "Invalid email or password";
    }
}

require_once 'includes/header.php';
?>

    <div class="hero fade-in">
    <div>
        <h1>Welcome back to NovaTech</h1>

        <p class="muted">
            Sign in to your account and continue where you left off.
        </p>
    </div>
    <div>
        <div class="login-card">
            <h2>Sign in</h2>
            <?php if ($error): ?>
                <p style="color:red"><?php echo htmlspecialchars($error); ?></p>
            <?php endif; ?>
            <form method="POST" style="display:flex;flex-direction:column;gap:10px">
                <div class="field input-with-icon">
                    <label class="label">Email</label>
                    <span class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 4h16v16H4z" stroke-width="0"></path><path d="M3 7l9 6 9-6" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </span>
                    <input class="input" type="email" name="email" placeholder="you@domain.com" required>
                </div>
                <div class="field input-with-icon">
                    <label class="label">Password</label>
                    <span class="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="11" width="18" height="11" rx="2" stroke-width="1.5"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                    </span>
                    <input class="input" type="password" name="password" placeholder="Your password" required>
                </div>
                <button class="btn btn-primary" type="submit">Login</button>
            </form>
            <div class="login-footer text-sm muted">Don't have an account? <a href="<?php echo rtrim(BASE_URL, '/'); ?>/register.php">Create one here</a></div>
        </div>
    </div>
</div>

<p style="text-align:center;margin-top:10px" class="text-sm muted">Don't have an account? <a href="<?php echo rtrim(BASE_URL, '/'); ?>/register.php">Create one here</a></p>

<?php require_once 'includes/footer.php'; ?>
