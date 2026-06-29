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
  <title>Roaster's Hub — Контакты</title>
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
          <?php

          $profile_link = 'profile.php';
          $role_label = 'Клиент';

          if (isset($_SESSION['user_role'])) {
              if ($_SESSION['user_role'] === 'admin') {
                  $profile_link = 'staff_dashboard.php';
                  $role_label = 'Админ';
              } elseif ($_SESSION['user_role'] === 'barista') {
                  $profile_link = 'staff_dashboard.php';
                  $role_label = 'Бариста';
              }
          }
          ?>
          <a href="<?= $profile_link ?>" class="user-greeting-link" style="color: #fff; margin-right: 15px; font-weight: bold; text-decoration: none; transition: color 0.3s;" onmouseover="this.style.color='#dec5a1'" onmouseout="this.style.color='#fff'">
            👤 <?= htmlspecialchars($_SESSION['user_name']) ?> (<?= $role_label ?>)
          </a>
          <a href="logout.php" class="btn-login" style="background-color: #d9534f;">Выйти</a>
        <?php else: ?>
          <a href="login.php" class="btn-login">Войти</a>
        <?php endif; ?>

      </nav>
    </div>
  </header>


  <main class="contacts-page container">
    <h1 class="contacts-title">Контакты</h1>

    <div class="contacts-wrapper">

      <section class="info-card">
        <h2 class="info-title">Полезная информация</h2>
        
        <div class="info-block">
          <p>Адрес: м. Кунцевская, ул.</p>
          <p>Молодогвардейская, д. 15</p>
        </div>

        <div class="info-block">
          <p>Телефон: 8 (800) 555 35-35</p>
        </div>

        <div class="info-block schedule">
          <p>Пн: 8:00 - 22:00</p>
          <p>Вт: 8:00 - 22:00</p>
          <p>Ср: 8:00 - 22:00</p>
          <p>Чт: 8:00 - 22:00</p>
          <p>Пт: 8:00 - 21:00</p>
          <p>Сб: 9:00 - 22:00</p>
          <p>Вс: 9:00 - 21:00</p>
        </div>

        <div class="info-block holiday">
          <p>В праздничные дни: 10:00 - 20:00</p>
        </div>
      </section>


      <section class="contacts-map" id="map-container">
            <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Abedca4188cc729ef4656559957f8a15b3265b719646161f849bc848548e66555&amp;width=500&amp;height=400&amp;lang=ru_RU&amp;scroll=true"></script>

      </section>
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
        <a href="contacts.php" class="footer-link active">Контакты</a>
      </div>
      
      <div class="footer-logo">Roaster's Hub</div>
      
      <div class="footer-col">
        <a href="login.php" class="footer-link">Авторизация</a>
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