<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php'; 

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_data = trim($_POST['login_data'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($login_data) && !empty($password)) {

        if (strpos($login_data, '@') === false) {

            if (!preg_match('/^(?:\+7|8)?\d{10}$/', preg_replace('/[^\d+]/', '', $login_data))) {
                $error_message = "Неверный формат номера телефона! Используйте шаблон +79XXXXXXXXX или 89XXXXXXXXX.";
            }
        }

        if (empty($error_message)) {
            try {
                $stmt = $pdo->prepare("SELECT * FROM `users` WHERE `email` = ? OR `phone` = ?");
                $stmt->execute([$login_data, $login_data]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password_hash'])) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['first_name'];
                    $_SESSION['user_role'] = $user['role'] ?? 'client';

                    if ($_SESSION['user_role'] === 'admin') {
                        header("Location: admin_panel.php");
                        exit();
                    } elseif ($_SESSION['user_role'] === 'barista') {
                        header("Location: staff_dashboard.php");
                        exit();
                    } else {
                        header("Location: index.php");
                        exit();
                    }
                } else {
                    $error_message = "Неверный логин (Email/Телефон) или пароль!";
                }
            } catch (PDOException $e) {
                $error_message = "Ошибка базы данных: " . $e->getMessage();
            }
        }
    } else {
        $error_message = "Пожалуйста, заполните все поля.";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Roaster's Hub — Авторизация</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header class="main-header">
    <div class="container header-container">
      <nav class="nav-left">
        <a href="index.php" class="nav-link">Главная</a>
        <a href="menu.php" class="nav-link">Меню</a>
        <a href="beans.php" class="nav-link">Кофе в зернах</a>
      </nav>
      
      <div class="logo">Roaster's Hub</div>
      
      <nav class="nav-right">
        <a href="contacts.php" class="nav-link">Контакты</a>
        <a href="reviews.php" class="nav-link">Отзывы</a>
        
        <?php if (isset($_SESSION['user_id'])): ?>
          <span class="user-greeting" style="color: #fff; margin-right: 15px; font-weight: bold;">
            👤 <?= htmlspecialchars($_SESSION['user_name']) ?>
          </span>
          <a href="logout.php" class="btn-login" style="background-color: #d9534f;">Выйти</a>
        <?php else: ?>
          <a href="login.php" class="btn-login active">Войти</a>
        <?php endif; ?>
        
      </nav>
    </div>
  </header>

  <main class="login-page container">
    <h1 class="login-title">Авторизация</h1>

    <div class="auth-card">
      
      <div style="text-align: center; margin-top: 15px; margin-bottom: 35px; width: 100%; display: block;">
        <img src="img/logo.png" alt="Roaster's Hub" style="max-width: 150px; width: 100%; height: auto; display: inline-block; object-fit: contain;">
      </div>

      <?php if (!empty($error_message)): ?>
        <div style="color: #d9534f; text-align: center; margin-bottom: 15px; font-weight: bold;">
          <?= htmlspecialchars($error_message) ?>
        </div>
      <?php endif; ?>

      <form class="auth-form" action="login.php" method="POST">
        <div class="auth-form-group">
          <input type="text" name="login_data" placeholder="Номер телефона/Email" required class="auth-input">
        </div>
        
        <div class="auth-form-group">
          <input type="password" name="password" placeholder="Пароль" required class="auth-input">
        </div>

        <button type="submit" class="btn-auth-submit">Войти</button>
        <a href="register.php" class="btn-auth-register">Зарегистрироваться</a>
      </form>

    </div>
  </main>

  <footer class="main-footer">
    <div class="container footer-container">
      <div class="footer-col">
        <a href="index.php" class="footer-link">Главная</a>
        <a href="menu.php" class="footer-link">Меню</a>
        <a href="beans.php" class="footer-link">Зерна кофе</a>
      </div>
      <div class="footer-col">
        <a href="about.php" class="footer-link">О кофейне</a>
        <a href="reviews.php" class="footer-link">Отзывы</a>
        <a href="contacts.php" class="footer-link">Контакты</a>
      </div>
      <div class="footer-logo">Roaster's Hub</div>
      <div class="footer-col">
        <a href="login.php" class="footer-link active">Авторизация</a>
        <a href="register.php" class="footer-link">Регистрация</a>
      </div>
      <div class="footer-col socials">
        <a href="https://instagram.com" target="_blank" class="footer-link icon-link">
          <span class="social-icon">📸</span> Instagram
        </a>
        <a href="https://vk.com" target="_blank" class="footer-link icon-link">
          <span class="social-icon">🔹</span> VKontakte
        </a>
      </div>
    </div>
  </footer>

</body>
</html>