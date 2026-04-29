<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" href="incl/login2.css">    
</head>
<body>

<?php
 include_once 'incl/dbConn.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // --- Replace this block with your real auth logic ---
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } elseif ($username === 'admin' && $password === 'secret') {
        $success = 'Welcome back, ' . htmlspecialchars($username) . '! Redirecting…';
        // header('Location: dashboard.php'); exit;
    } else {
        $error = 'Invalid username or password.';
    }
    // --- End of auth block ---
}
?>

<div class="page-wrapper">
    <div class="brand">
        <div class="brand-mark">
            <img src="incl/images/logo.png" alt="Logo">
        </div>
        <h1>Mbizo's Trading and Projects</h1>
        <p>Secure access portal</p>
    </div>

    <?php if ($error): ?>
        <div class="result-banner error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="result-banner success"><?= $success ?></div>
    <?php endif; ?>

    <div class="card">
        <h2>Sign in</h2>

        <form method="POST" action="" novalidate id="loginForm">

            <div class="field">
                <label for="username">Username</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <circle cx="8" cy="5" r="3" stroke="currentColor" stroke-width="1.3"/>
                            <path d="M2 14c0-3.314 2.686-5 6-5s6 1.686 6 5" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <input type="text" id="username" name="username"
                           placeholder="Enter your username"
                           value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
                           autocomplete="username">
                </div>
                <div class="error-msg" id="usernameError">Username is required.</div>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <span class="input-icon">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <rect x="3" y="7" width="10" height="7" rx="2" stroke="currentColor" stroke-width="1.3"/>
                            <path d="M5 7V5a3 3 0 0 1 6 0v2" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <input type="password" id="password" name="password"
                           placeholder="Enter your password"
                           autocomplete="current-password">
                    <button type="button" class="toggle-password" onclick="togglePwd()" aria-label="Toggle password visibility">
                        <svg id="eyeIcon" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M1 8s2.5-5 7-5 7 5 7 5-2.5 5-7 5-7-5-7-5z" stroke="currentColor" stroke-width="1.3"/>
                            <circle cx="8" cy="8" r="2" stroke="currentColor" stroke-width="1.3"/>
                        </svg>
                    </button>
                </div>
                <div class="error-msg" id="passwordError">Password is required.</div>
            </div>

            <div class="row-between">
                <label class="remember">
                    <input type="checkbox" name="remember"> Remember me
                </label>
                <a href="#" class="forgot">Forgot password?</a>
            </div>

            <button type="submit" class="btn-primary">Sign in</button>

            <div class="divider"><span>or continue with</span></div>

            <button type="button" class="btn-secondary">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
                    <path d="M17.64 9.2c0-.637-.057-1.251-.164-1.84H9v3.481h4.844a4.14 4.14 0 0 1-1.796 2.716v2.259h2.908C16.658 14.337 17.64 11.946 17.64 9.2z" fill="#4285F4"/>
                    <path d="M9 18c2.43 0 4.467-.806 5.956-2.18l-2.908-2.259c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 0 0 9 18z" fill="#34A853"/>
                    <path d="M3.964 10.71A5.41 5.41 0 0 1 3.682 9c0-.593.102-1.17.282-1.71V4.958H.957A8.996 8.996 0 0 0 0 9c0 1.452.348 2.827.957 4.042l3.007-2.332z" fill="#FBBC05"/>
                    <path d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0A8.997 8.997 0 0 0 .957 4.958L3.964 6.29C4.672 4.163 6.656 3.58 9 3.58z" fill="#EA4335"/>
                </svg>
                Sign in with Google
            </button>

        </form>
    </div>

    <p class="register-link">
        Don't have an account? <a href="register.php">Create one</a>
    </p>

</div>

<footer class="footer">
    <a href="#">Privacy</a> &nbsp;&middot;&nbsp;
    <a href="#">Terms</a>
</footer>

<script>
function togglePwd() {
    const input = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.innerHTML = '<path d="M1 1l14 14M6.53 6.55A3 3 0 0 0 8 11a3 3 0 0 0 2.47-1.45M3.37 3.37C2.01 4.5 1 6 1 8s2.5 5 7 5a9.6 9.6 0 0 0 3.63-.7M8 3c4.5 0 7 5 7 5a9.8 9.8 0 0 1-1.37 1.93" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>';
    } else {
        input.type = 'password';
        icon.innerHTML = '<path d="M1 8s2.5-5 7-5 7 5 7 5-2.5 5-7 5-7-5-7-5z" stroke="currentColor" stroke-width="1.3"/><circle cx="8" cy="8" r="2" stroke="currentColor" stroke-width="1.3"/>';
    }
}

document.getElementById('loginForm').addEventListener('submit', function(e) {
    let valid = true;
    const u = document.getElementById('username');
    const p = document.getElementById('password');
    const ue = document.getElementById('usernameError');
    const pe = document.getElementById('passwordError');

    if (!u.value.trim()) {
        ue.style.display = 'block';
        u.style.borderColor = 'rgba(255,100,100,0.5)';
        valid = false;
    } else {
        ue.style.display = 'none';
        u.style.borderColor = '';
    }

    if (!p.value) {
        pe.style.display = 'block';
        p.style.borderColor = 'rgba(255,100,100,0.5)';
        valid = false;
    } else {
        pe.style.display = 'none';
        p.style.borderColor = '';
    }

    if (!valid) e.preventDefault();
});
</script>

</body>
</html>