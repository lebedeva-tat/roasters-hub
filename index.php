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
  <title>Roaster's Hub — Главная</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>


  <header class="main-header">
    <div class="container header-container">
      <nav class="nav-left">
        <a href="index.php" class="nav-link active">Главная</a>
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

  <div style="width: 100%; padding: 0 20px; box-sizing: border-box; margin-top: 20px; margin-bottom: 40px; display: block;">
    <div style="max-width: 1920px; height: 600px; margin: 0 auto; overflow: hidden; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); position: relative;">
      
      <div class="my-slide" style="display: block; width: 100%; height: 100%;">
        <img src="img/banner.png" alt="Акции и скидки 1" style="width: 100%; height: 100%; display: block; object-fit: cover; object-position: center;">
      </div>
      
      <div class="my-slide" style="display: none; width: 100%; height: 100%;">
        <img src="img/banner2.png" alt="Акции и скидки 2" style="width: 100%; height: 100%; display: block; object-fit: cover; object-position: center;">
      </div>

      <button onclick="changeSlide(-1)" style="position: absolute; top: 50%; left: 15px; transform: translateY(-50%); background: rgba(0,0,0,0.4); color: #fff; border: none; font-size: 24px; padding: 5px 12px; cursor: pointer; border-radius: 50%; z-index: 10; user-select: none;">&#10094;</button>
      <button onclick="changeSlide(1)" style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%); background: rgba(0,0,0,0.4); color: #fff; border: none; font-size: 24px; padding: 5px 12px; cursor: pointer; border-radius: 50%; z-index: 10; user-select: none;">&#10095;</button>

    </div>
  </div>

  <main class="main-content container">


  <section class="weekly-products container">
    <h2 class="section-title">Товары недели</h2>
    
    <div class="products-list">

      <div class="product-item">
        <div class="product-image">
          <img src="img/flat-white.png" alt="Флэт Уайт">
        </div>
        <div class="product-info">
          <div class="info-header">
            <span class="grain-icon">☕</span>
            <h3>Флэт Уайт</h3>
            <span class="grain-icon">☕</span>
          </div>
          <p>Мы обновили наш подход к текстуре микропены, чтобы вы могли ощутить идеальный баланс между интенсивным эспрессо и бархатистым молоком.</p>
          <p>Наш Флэт Уайт этой недели — это квинтэссенция мастерства бариста. Мы используем двойную порцию эспрессо из нашего авторского бленда, который раскрывается глубокими нотами какао и обжаренного фундука. Благодаря особой технике взбивания молока, текстура напитка становится невероятно шелковистой, превращая каждый глоток в утонченное удовольствие. Попробуйте классику в ее безупречном исполнении.</p>
        </div>
      </div>


      <div class="product-item">
        <div class="product-image">
          <img src="img/croissant.png" alt="Круассан с шоколадом">
        </div>
        <div class="product-info">
          <div class="info-header">
            <span class="grain-icon">☕</span>
            <h3>Круассан с шоколадом</h3>
            <span class="grain-icon">☕</span>
          </div>
          <p>Мы перешли на использование отборного бельгийского шоколада и французского сливочного масла высокой жирности, что сделало выпечку еще более нежной.</p>
          <p>Только на этой неделе наш классический круассан стал еще соблазнительнее. Хрустящая, многослойная корочка, которая буквально тает во рту, скрывает внутри насыщенную начинку из темного бельгийского шоколада с легким оттенком ванили. Идеальный спутник к утреннему кофе, созданный для того, чтобы задать правильный тон вашему дню.</p>
        </div>
      </div>


      <div class="product-item">
        <div class="product-image">
          <img src="img/macarons.png" alt="Макаруны">
        </div>
        <div class="product-info">
          <div class="info-header">
            <span class="grain-icon">☕</span>
            <h3>Макаруны</h3>
            <span class="grain-icon">☕</span>
          </div>
          <p>Сет макарунов этой недели — это путешествие по спектру вкусовых ощущений.</p>
          <p><strong>Мандарин:</strong> дерзкий цитрусовый взрыв, дарящий ощущение свежести.</p>
          <p><strong>Орео:</strong> любимый десерт в изысканной форме, для тех, кто ценит классическое сочетание сливок и темного печенья.</p>
          <p><strong>Роза:</strong> воплощение нежности и элегантности, с тонким цветочным ароматом, оставляющим изысканное послевкусие.</p>
        </div>
      </div>
    </div>
  </section>

<?php
$cache_file = 'coffee_of_the_day.txt';
$current_date = date('Y-md'); 

$coffee_url = '';


if (file_exists($cache_file)) {
    $cache_data = json_decode(file_get_contents($cache_file), true);
    

    if (isset($cache_data['date']) && $cache_data['date'] === $current_date) {
        $coffee_url = $cache_data['url'];
    }
}


if (empty($coffee_url)) {

    $json_response = @file_get_contents('https://coffee.alexflipnote.dev/random.json');
    
    if ($json_response) {
        $api_data = json_decode($json_response, true);
        $coffee_url = $api_data['file'] ?? 'img/logo.png';
        

        $data_to_save = [
            'date' => $current_date,
            'url' => $coffee_url
        ];
        file_put_contents($cache_file, json_encode($data_to_save));
    } else {

        $coffee_url = 'https://coffee.alexflipnote.dev/random'; 
    }
}
?>

<section class="coffee-of-the-day container" style="margin-top: 40px; margin-bottom: 40px;">
    <div style="background-color: #e3d3be; border-radius: 12px; padding: 30px; display: flex; align-items: center; gap: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); flex-wrap: wrap;">
        
        <div style="flex: 1; min-width: 280px; max-width: 400px; height: 300px; border-radius: 8px; overflow: hidden; background-color: #fff; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <img src="<?= htmlspecialchars($coffee_url) ?>" alt="Кофе дня" style="width: 100%; height: 100%; object-fit: cover;">
        </div>

        <div style="flex: 1.5; min-width: 280px;">
            <span style="background-color: #bc9c74; color: #fff; padding: 5px 12px; border-radius: 20px; font-size: 14px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;">Рекомендация</span>
            <h2 style="font-size: 28px; color: #000; margin-top: 15px; margin-bottom: 10px; font-weight: bold;">Кофе сегодняшнего дня</h2>
            <p style="color: #444; font-size: 16px; line-height: 1.6; margin-bottom: 20px;">
                Каждое утро наша команда выбирает уникальный кофейный профиль, чтобы вдохновить вас. Сегодняшний выбор — это гармония эстетики и идеальной обжарки. Попробуйте во всех кофейнях Roaster's Hub или закажите зерна с собой!
            </p>
            <a href="menu.php" style="display: inline-block; text-decoration: none; text-align: center; background-color: #bc9c74; color: #fff; padding: 12px 30px; border-radius: 8px; font-weight: bold; transition: background 0.3s;" onmouseover="this.style.backgroundColor='#a4835c'" onmouseout="this.style.backgroundColor='#bc9c74'">
                Перейти в меню
            </a>
        </div>

    </div>
</section>


  <section class="latest-news container">
    <h2 class="section-title">Последние новости</h2>
    
    <div class="news-grid">

      <article class="news-card">
        <div class="news-image">
          <img src="img/news-ethiopia.png" alt="Обновление кофейной карты">
        </div>
        <div class="news-content">
          <h3>Обновление кофейной карты — зерна из Эфиопии</h3>
          <p>Коллекция моносортов пополнилась уникальным лотом из региона Иргачефф. Высокогорное произрастание и тщательная ручная обработка зерен обеспечили богатый дескрипторный профиль. Во вкусе отчетливо ощущаются ноты бергамота, жасмина и спелого персика, завершающиеся легкой цитрусовой кислинкой. В рамках программы «Знакомство с происхождением» доступна дегустация данного сорта в формате пуровер. Запуск продаж сопровождается мастер-классом по раскрытию потенциала ягодных нот в домашних условиях.</p>
        </div>
      </article>


      <article class="news-card">
        <div class="news-image">
          <img src="img/news-location.png" alt="Новая локация Roaster's Hub">
        </div>
        <div class="news-content">
          <h3>«Roaster's Hub» теперь ближе — новая локация</h3>
          <p>Ускорить получение заказов стало проще. Запущена работа новой точки выдачи по адресу: ул. Кофейная, д. 5. Оформление самовывоза доступно при заказе на сайте в разделе «Корзина». График работы: ежедневно с 08:00 до 22:00. В честь открытия первая покупка в новой локации сопровождается комплиментом в виде фирменного дрип-пакета.</p>
        </div>
      </article>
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
        <a href="https://instagram.com" target="_blank" class="footer-link icon-link">
          <span class="social-icon">📸</span> Instagram
        </a>
        <a href="https://vk.com" target="_blank" class="footer-link icon-link">
          <span class="social-icon">🔹</span> VKontakte
        </a>
      </div>
    </div>
  </footer>

  <script>
    let slideIndex = 0;
    const slides = document.querySelectorAll('.my-slide');
    let autoTimer;

    function showSlides(n) {
      if (slides.length === 0) return; 
      
      if (n >= slides.length) { slideIndex = 0; }
      if (n < 0) { slideIndex = slides.length - 1; }

      slides.forEach(slide => slide.style.display = "none");
      slides[slideIndex].style.display = "block";
      
      resetTimer();
    }

    function changeSlide(n) {
      showSlides(slideIndex += n);
    }

    function resetTimer() {
      clearInterval(autoTimer);
      autoTimer = setInterval(() => {
        slideIndex++;
        showSlides(slideIndex);
      }, 5000);
    }

    resetTimer();
  </script>

</body>
</html>