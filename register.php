<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Roaster's Hub — Регистрация</title>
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
          <a href="login.php" class="btn-login">Войти</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <main class="register-page container">
    <h1 class="register-title">Регистрация</h1>

    <div class="auth-card register-card">
      
      <div style="text-align: center; margin-top: 15px; margin-bottom: 35px; width: 100%; display: block;">
        <img src="img/logo.png" alt="Roaster's Hub" style="max-width: 150px; width: 100%; height: auto; display: inline-block; object-fit: contain;">
      </div>

      <form class="auth-form" action="vendor/signup.php" method="POST">
        <div class="auth-form-group">
          <input type="text" name="first_name" placeholder="Имя" required class="auth-input">
        </div>

        <div class="auth-form-group">
          <input type="text" name="last_name" placeholder="Фамилия" required class="auth-input">
        </div>

        <div class="auth-form-group">
          <input type="tel" name="phone" placeholder="Номер телефона" required class="auth-input">
        </div>

        <div class="auth-form-group">
          <input type="email" name="email" placeholder="Email" required class="auth-input">
        </div>

        <div class="auth-form-group">
          <input type="text" name="birthdate" placeholder="Дата рождения (дд.мм.гггг)" onfocus="(this.type='date')" onblur="if(!this.value)this.type='text'" required class="auth-input">
        </div>
        
        <div class="auth-form-group">
          <input type="password" name="password" placeholder="Пароль" required class="auth-input">
        </div>

        <div class="auth-form-group">
          <input type="password" name="password_confirm" placeholder="Повторите пароль" required class="auth-input">
        </div>

        <button type="submit" class="btn-auth-submit">Зарегистрироваться</button>
        <a href="login.php" class="btn-auth-register">Авторизоваться</a>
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
        <a href="login.php" class="footer-link">Авторизация</a>
        <a href="register.php" class="footer-link active">Регистрация</a>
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