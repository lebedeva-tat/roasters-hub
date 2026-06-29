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
  <title>Roaster's Hub — О кофейне</title>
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

  <main class="about-page container">
    <h1 class="about-title">О кофейне</h1>
    <p class="about-subtitle">Roaster’s Hub — искусство видеть свет в каждой чашке</p>
    <p class="about-lead">Мы превращаем искусство обжарки в ежедневный ритуал, наполненный смыслом и ароматом.</p>

    <section class="history-section">
      <div class="history-text">
        <h2>Наша история</h2>
        <p class="history-tagline">От мечты к идеальной обжарке</p>
        <p>
          История Roaster’s Hub началась с простого вопроса: можно ли создать кофе, который будет таким же ярким, как утренний свет? Мы начали свой путь с глубокого погружения в химию экстракции и физику теплообмена.
        </p>
        <p>
          Мы не просто продаем кофе — мы создаем его. В центре нашего производства стоит профессиональный ростер, который позволяет нам с хирургической точностью контролировать процесс обжарки каждой партии.
        </p>
        <p>
          Мы вручную отбираем лучшие лоты зеленого зерна из Бразилии, Колумбии, Кении и Гватемалы, превращая их в продукт, которым мы гордимся. Для нас каждый этап — от анализа плотности зерна до настройки профиля обжарки — это способ поделиться с вами нашей страстью.
        </p>
      </div>
      <div class="history-image">
        <img src="img/coffee-guide.png" alt="Кофейные напитки и их приготовление">
      </div>
    </section>

    <section class="values-section">
      <h2 class="values-main-title">Наши ценности</h2>
      <p class="values-subtitle">Мастерство, точность, уют</p>
      <p class="values-lead">Мы верим, что хороший кофе требует двух вещей: технологий и души.</p>

      <div class="values-grid">
        <div class="value-card">
          <div class="value-icon">
            <img src="img/icon-control.png" alt="Контроль">
          </div>
          <p class="value-text">
            <strong>Контроль:</strong> Мы следим за параметрами обжарки так же внимательно, как за кодом в наших проектах. Стабильный вкус — наш главный приоритет.
          </p>
        </div>

        <div class="value-card">
          <div class="value-icon">
            <img src="img/icon-honesty.png" alt="Честность">
          </div>
          <p class="value-text">
            <strong>Честность:</strong> Мы знаем имена фермеров, которые вырастили наш кофе, и строго следим за свежестью каждой поставки.
          </p>
        </div>

        <div class="value-card">
          <div class="value-icon">
            <img src="img/icon-atmosphere.png" alt="Атмосфера">
          </div>
          <p class="value-text">
            <strong>Атмосфера:</strong> Lumière — это пространство, где технологии встречаются с комфортом. Мы хотим, чтобы здесь вы чувствовали себя как дома.
          </p>
        </div>
      </div>
    </section>

    <section class="geography-section">
      <h2 class="section-main-title">География вкуса</h2>

      <div class="geo-row">
        <div class="geo-image">
          <img src="img/map-brazil.png" alt="Бразилия">
        </div>
        <div class="geo-text-card">
          <h3>Бразилия — Плавная классика</h3>
          <p>
            Это ваш идеальный утренний кофе. Плотное тело с глубокими нотами молочного шоколада, обжаренного фундука и легким карамельным послевкусием. Стабильный, мягкий и невероятно уютный — он согревает, как теплый плед в прохладное утро.
          </p>
        </div>
      </div>

      <div class="geo-row reverse">
        <div class="geo-image">
          <img src="img/map-ethiopia.png" alt="Эфиопия">
        </div>
        <div class="geo-text-card">
          <h3>Эфиопия — Родина кофейных легенд</h3>
          <p>
            Попробуйте кофе там, где всё началось. Эфиопия подарит вам нежный цветочный аромат, напоминающий жасмин, и изысканный вкус спелых персиков или бергамота. Это невероятно «чайный», легкий и утонченный кофе, который покоряет своей элегантностью с первого вдоха.
          </p>
        </div>
      </div>

      <div class="geo-row">
        <div class="geo-image">
          <img src="img/map-guatemala.png" alt="Гватемала">
        </div>
        <div class="geo-text-card">
          <h3>Гватемала — Специи и страсть</h3>
          <p>
            Сложный и многогранный кофе с высокогорных плантаций. Насыщенный профиль, в котором пряные нотки гвоздики и корицы встречаются с глубоким шоколадным оттенком. Это кофе для неспешного наслаждения, где каждый глоток раскрывается по-новому.
          </p>
        </div>
      </div>

      <div class="geo-row reverse">
        <div class="geo-image">
          <img src="img/map-colombia.png" alt="Колумбия">
        </div>
        <div class="geo-text-card">
          <h3>Колумбия — Баланс и яркость</h3>
          <p>
            Настоящее воплощение гармонии. В каждой чашке вы почувствуете сочную сладость красного яблока, которая идеально переплетается с нежными оттенками тростникового сахара. Кофе, который никогда не надоедает и всегда радует чистотой вкуса.
          </p>
        </div>
      </div>

      <div class="geo-row">
        <div class="geo-image">
          <img src="img/map-kenya.png" alt="Кения">
        </div>
        <div class="geo-text-card">
          <h3>Кения — Взрывной характер</h3>
          <p>
            Выбор тех, кто ищет приключений. Кенийский кофе славится своей «винной» кислотностью, напоминающей сочную черную смородину, спелые ягоды и цитрусовую цедру. Это невероятно яркий, экспрессивный напиток, который оставляет долгое, запоминающееся послевкусие.
          </p>
        </div>
      </div>
    </section>

    
  </main>

  <footer class="main-footer">
    <div class="container footer-container">
      <div class="footer-col">
        <a href="index.php" class="footer-link">Главная</a>
        <a href="menu.php" class="footer-link">Меню</a>
        <a href="beans.php" class="footer-link">Зерна кофе</a>
      </div>
      
      <div class="footer-col">
        <a href="about.php" class="footer-link active">О кофейне</a>
        <a href="reviews.php" class="footer-link">Отзывы</a>
        <a href="contacts.php" class="footer-link">Контакты</a>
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