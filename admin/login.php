<?php
session_start();
require_once '../config.php';

// Если уже авторизован — редирект на дашборд
if (isAdmin()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if ($password === ADMIN_PASSWORD) {
        $_SESSION['valery_admin'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Неверный пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Вход в админ-панель | Valery ballet</title>
<meta name="robots" content="noindex">
<link rel="icon" type="image/svg+xml" href="../assets/logo.svg">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../style.css">
<style>
  body { margin: 0; background: var(--bg); font-family: 'Manrope', sans-serif; }
  .admin-login {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }
  .login-card {
    background: var(--bg-alt);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 40px;
    max-width: 400px;
    width: 100%;
    box-shadow: 0 20px 60px rgba(0,0,0,0.4);
  }
  .login-card .logo { text-align: center; margin-bottom: 32px; }
  .login-card img { width: 60px; height: 60px; display: block; margin: 0 auto 12px; }
  .login-card h2 { color: var(--white); font-size: 24px; margin-bottom: 8px; text-align: center; }
  .login-card p { color: var(--text-muted); font-size: 14px; text-align: center; margin-bottom: 28px; }
  .form-group { margin-bottom: 18px; position: relative; }
  .form-group label { display: block; color: var(--text-muted); font-size: 14px; margin-bottom: 8px; font-weight: 500; }
  .form-group input { width: 100%; padding: 12px 52px 12px 16px; background: var(--bg); border: 1px solid var(--border); border-radius: 10px; color: var(--white); font-size: 15px; font-family: inherit; box-sizing: border-box; }
  .form-group input:focus { outline: none; border-color: var(--accent); }
  .password-toggle {
    position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
    width: 44px; height: 44px; background: rgba(255,255,255,0.06); border: 1px solid var(--border);
    border-radius: 8px; color: var(--text-muted); cursor: pointer; display: flex; align-items: center; justify-content: center; z-index: 2;
  }
  .password-toggle:hover { background: rgba(255,255,255,0.12); color: var(--accent); border-color: var(--accent); }
  .password-toggle svg { width: 22px; height: 22px; display: block; margin: 0; }
  .login-btn { width: 100%; padding: 14px; background: var(--accent); color: var(--white); border: none; border-radius: 10px; font-size: 16px; font-weight: 700; font-family: inherit; cursor: pointer; transition: 0.25s; text-transform: uppercase; }
  .login-btn:hover { background: var(--accent-hover); }
  .error-msg { color: var(--accent); font-size: 13px; text-align: center; margin-top: 16px; display: <?php echo $error ? 'block' : 'none'; ?>; }
  .back-link { display: block; text-align: center; margin-top: 24px; color: var(--text-muted); font-size: 13px; text-decoration: none; }
  .back-link:hover { color: var(--accent); }
  @media (max-width: 640px) { .login-card { padding: 28px 20px; } }
</style>
</head>
<body>
<div class="admin-login">
  <div class="login-card">
    <div class="logo">
      <img src="../assets/logo.svg" alt="Valery ballet">
      <h2>Админ-панель</h2>
      <p>Войдите для управления контентом сайта</p>
    </div>
    <form method="POST" id="adminLoginForm">
      <div class="form-group">
        <label for="adminPassword">Пароль</label>
        <input type="password" id="adminPassword" name="password" placeholder="Введите пароль" required>
        <button type="button" class="password-toggle" id="togglePassword" aria-label="Показать пароль">
          <svg viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8zM12 9a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/></svg>
        </button>
      </div>
      <button type="submit" class="login-btn">Войти</button>
      <?php if ($error): ?>
        <div class="error-msg" id="loginError"><?php echo htmlspecialchars($error); ?></div>
      <?php else: ?>
        <div class="error-msg" id="loginError">Неверный пароль. Попробуйте снова.</div>
      <?php endif; ?>
    </form>
    <a href="../index.php" class="back-link">← Вернуться на сайт</a>
  </div>
</div>
<script>
  const toggleBtn = document.getElementById('togglePassword');
  const passwordInput = document.getElementById('adminPassword');
  let showPassword = false;
  toggleBtn.addEventListener('click', function () {
    showPassword = !showPassword;
    passwordInput.type = showPassword ? 'text' : 'password';
    const path = toggleBtn.querySelector('path');
    if (showPassword) {
      path.setAttribute('d', 'M1 7a9 9 0 0 1 9 9 9 9 0 0 0-9-9m10-1a10 10 0 0 1 10 10c-5.857 0-10-4.143-10-10s4.143-10 10-10');
    } else {
      path.setAttribute('d', 'M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z');
    }
  });
</script>
</body>
</html>