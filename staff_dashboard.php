<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_id']) || ($_SESSION['user_role'] !== 'admin' && $_SESSION['user_role'] !== 'barista')) {
    header("Location: login.php");
    exit();
}

require_once 'db.php'; 
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Roaster's Hub — Личный кабинет сотрудника</title>
  <link rel="stylesheet" href="style.css">
  <style>

    .dashboard-container {
        display: flex;
        gap: 30px;
        margin-top: 40px;
        margin-bottom: 60px;
        align-items: flex-start;
    }
    .sidebar-menu {
        background-color: #d7c2a7;
        padding: 30px 20px;
        border-radius: 12px;
        width: 250px;
        flex-shrink: 0;
        text-align: center;
    }
    .sidebar-avatar {
        width: 100px;
        height: 100px;
        background-color: #fff;
        border-radius: 50%;
        margin: 0 auto 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 50px;
        color: #ccc;
    }
    .sidebar-name {
        font-weight: bold;
        font-size: 18px;
        color: #333;
        margin-bottom: 25px;
    }
    .sidebar-nav {
        display: flex;
        flex-direction: column;
        gap: 15px;
        text-align: left;
    }
    .tab-btn {
        background: none;
        border: none;
        font-size: 16px;
        color: #444;
        cursor: pointer;
        padding: 5px 0;
        text-align: left;
        width: 100%;
        border-bottom: 1px solid transparent;
        transition: all 0.3s;
    }
    .tab-btn:hover, .tab-btn.active {
        color: #000;
        font-weight: bold;
        border-bottom: 1px solid #444;
    }
    .btn-logout-sidebar {
        color: #d9534f;
        text-decoration: none;
        display: block;
        text-align: left;
        margin-top: 15px;
        font-weight: bold;
    }
    

    .dashboard-content {
        flex-grow: 1;
    }
    .dashboard-title {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 25px;
        color: #222;
    }
    .tab-content {
        display: none; 
    }
    .tab-content.active {
        display: block; 
    }


    .item-card {
        background-color: #e3d3be;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
    }
    .item-info {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    .item-img {
        width: 120px;
        height: 120px;
        border-radius: 8px;
        object-fit: cover;
    }
    .item-details p {
        margin: 5px 0;
        color: #444;
    }
    .item-name {
        font-size: 18px;
        font-weight: bold;
        color: #000 !important;
    }
    .item-price {
        font-weight: bold;
        font-size: 18px;
        color: #000;
    }
    .btn-action-dash {
        background-color: #bc9c74;
        color: #fff;
        border: none;
        padding: 10px 25px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
        transition: background 0.3s;
    }
    .btn-action-dash:hover {
        background-color: #a4835c;
    }
  </style>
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

  <main class="container">
    <div class="dashboard-container">
      
      <aside class="sidebar-menu">
        <div class="sidebar-avatar">👤</div>
        <div class="sidebar-name"><?= htmlspecialchars($_SESSION['user_name']) ?></div>
        
        <nav class="sidebar-nav">
          <button class="tab-btn active" data-tab="upcoming-tab">Предстоящие заказы</button>
          <button class="tab-btn" data-tab="history-tab">История заказов</button>
          <button class="tab-btn" data-tab="birthdays-tab">Дни рождения</button>
          <a href="logout.php" class="btn-logout-sidebar">Выйти из профиля</a>
        </nav>
      </aside>

      <section class="dashboard-content">
        
        <div id="upcoming-tab" class="tab-content active">
          <h2 class="dashboard-title">Предстоящие заказы</h2>
          
          <div class="item-card">
            <div class="item-info">
              <img src="img/caramel-smoke.png" alt="Карамельный дым" class="item-img" onerror="this.src='img/logo.png'">
              <div class="item-details">
                <p class="item-name">Карамельный дым</p>
                <p>Дата заказа: 15.07.2026</p>
              </div>
            </div>
            <button class="btn-action-dash">С собой</button>
            <div class="item-price">270 р.</div>
          </div>

          <div class="item-card">
            <div class="item-info">
              <img src="img/macarons.png" alt="Макаруны" class="item-img" onerror="this.src='img/logo.png'">
              <div class="item-details">
                <p class="item-name">Макаруны</p>
                <p>Дата заказа: 15.07.2026</p>
              </div>
            </div>
            <button class="btn-action-dash">С собой</button>
            <div class="item-price">300 р.</div>
          </div>
        </div>

        <div id="history-tab" class="tab-content">
          <h2 class="dashboard-title">История заказов</h2>
          
          <div class="item-card">
            <div class="item-info">
              <img src="img/ethiopia-300.png" alt="Эфиопия" class="item-img" onerror="this.src='img/logo.png'">
              <div class="item-details">
                <p class="item-name">Эфиопия, 300 г., медиум</p>
                <p>Дата заказа: 15.02.2026</p>
              </div>
            </div>
            <button class="btn-action-dash" style="background-color: #8c7355; cursor: default;">В кафе</button>
            <div class="item-price">699 р.</div>
          </div>

          <div class="item-card">
            <div class="item-info">
              <img src="img/cookies.png" alt="Кукис" class="item-img" onerror="this.src='img/logo.png'">
              <div class="item-details">
                <p class="item-name">Кукис</p>
                <p>Дата заказа: 15.02.2026</p>
              </div>
            </div>
            <button class="btn-action-dash" style="background-color: #8c7355; cursor: default;">В кафе</button>
            <div class="item-price">100 р.</div>
          </div>
        </div>

        <div id="birthdays-tab" class="tab-content">
          <h2 class="dashboard-title">Дни рождения клиентов</h2>
          
          <div class="item-card">
            <div class="item-info">
              <div class="item-details">
                <p class="item-name" style="font-size: 20px;">Екатерина Власова: 04.08.2001</p>
              </div>
            </div>
            <button class="btn-action-dash" onclick="alert('Бонусы успешно начислены!')">Начислить</button>
          </div>

          <div class="item-card">
            <div class="item-info">
              <div class="item-details">
                <p class="item-name" style="font-size: 20px;">Екатерина Власова: 27.10.1997</p>
              </div>
            </div>
            <button class="btn-action-dash" onclick="alert('Бонусы успешно начислены!')">Начислить</button>
          </div>
        </div>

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
        <a href="contacts.php" class="footer-link">Контакты</a>
      </div>
      <div class="footer-logo">Roaster's Hub</div>
      <div class="footer-col">
        <a href="login.php" class="footer-link">Авторизация</a>
        <a href="register.php" class="footer-link">Регистрация</a>
      </div>
      <div class="footer-col socials">
        <a href="https://instagram.com" target="_blank" class="footer-link icon-link">📸 Instagram</a>
        <a href="https://vk.com" target="_blank" class="footer-link icon-link">🔹 VKontakte</a>
      </div>
    </div>
  </footer>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
        const tabs = document.querySelectorAll(".tab-btn");
        const contents = document.querySelectorAll(".tab-content");

        tabs.forEach(tab => {
            tab.addEventListener("click", function() {

                tabs.forEach(t => t.classList.remove("active"));
                contents.forEach(c => c.classList.remove("active"));


                this.classList.add("active");
                

                const targetId = this.getAttribute("data-tab");
                document.getElementById(targetId).classList.add("active");
            });
        });
    });
  </script>
</body>
</html>