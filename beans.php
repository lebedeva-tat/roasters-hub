<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}

require_once 'db.php'; 


try {
    $stmt = $pdo->query("SELECT * FROM products WHERE category = 'beans' AND is_available = 1");
    $products = $stmt->fetchAll(); 
} catch (PDOException $e) {
    die("Ошибка запроса к базе данных: " . $e->getMessage());
}


$user_cart = [];
if (isset($_SESSION['user_id'])) {
    $cart_stmt = $pdo->prepare("SELECT menu_id, quantity FROM cart WHERE user_id = ?");
    $cart_stmt->execute([$_SESSION['user_id']]);
    $user_cart = $cart_stmt->fetchAll(PDO::FETCH_KEY_PAIR);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Roaster's Hub — Кофе в зернах</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .quantity-control {
        display: flex;
        align-items: center;
        background: #dec5a1;
        border-radius: 20px;
        overflow: hidden;
        margin-left: auto;
    }
    .quantity-control button {
        background: none;
        border: none;
        color: #4a3424;
        font-size: 1.2rem;
        font-weight: bold;
        padding: 5px 12px;
        cursor: pointer;
        transition: background 0.2s;
    }
    .quantity-control button:hover {
        background: rgba(0,0,0,0.1);
    }
    .quantity-control .qty-num {
        font-weight: bold;
        color: #4a3424;
        padding: 0 5px;
        min-width: 20px;
        text-align: center;
    }
    .btn-add {
        cursor: pointer;
    }
  </style>
</head>
<body>

  <header class="main-header">
    <div class="container header-container">
      <nav class="nav-left">
        <a href="index.php" class="nav-link">Главная</a>
        <a href="menu.php" class="nav-link">Меню</a>
        <a href="beans.php" class="nav-link active">Кофе в зернах</a>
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

  <main class="beans-page container">
    <h1 class="beans-title">Кофе в зернах</h1>
    <p class="beans-subtitle">Коллекция Specialty кофе: от плантации до вашей чашки</p>
    
    <p class="beans-description">
      Мы отбираем лучшие зерна по всему миру, чтобы вы могли насладиться уникальным профилем каждой страны. 
      Выберите свой идеальный вкус - от классической горчинки до ярких ягодных нот.
    </p>

    <div class="regions-filter">
        <button class="filter-btn active" data-filter="all">Все регионы</button>
        <button class="filter-btn" data-filter="ethiopia">Эфиопия</button>
        <button class="filter-btn" data-filter="brazil">Бразилия</button>
        <button class="filter-btn" data-filter="colombia">Колумбия</button>
        <button class="filter-btn" data-filter="kenya">Кения</button>
        <button class="filter-btn" data-filter="guatemala">Гватемала</button>
    </div>

    <div class="beans-grid">
      
      <?php if (empty($products)): ?>
        <p style="grid-column: 1/-1; text-align: center; color: #666;">В базе данных пока нет доступных товаров.</p>
      <?php else: ?>
        
        <?php foreach ($products as $product): 
          $productId = $product['id'];
          $inCart = isset($user_cart[$productId]);
          $qty = $inCart ? $user_cart[$productId] : 0;


          $cleanCountry = isset($product['country']) ? strtolower(trim($product['country'])) : 'all';
        ?>
          <div class="menu-card" data-country="<?= htmlspecialchars($cleanCountry) ?>" data-item-id="<?= $productId ?>">
            <div class="card-img">
              <img src="<?php echo htmlspecialchars($product['image_path']); ?>" alt="<?php echo htmlspecialchars($product['title']); ?>">
            </div>
            <div class="card-body">
              <h3><?php echo htmlspecialchars($product['title']); ?></h3>
              <div class="card-footer">
                <span class="price"><?php echo number_format($product['price'], 0, '.', ''); ?> р.</span>
                
                <div class="action-block">
                  <?php if ($qty > 0): ?>
                    <div class="quantity-control">
                      <button class="btn-minus" onclick="changeQuantity(<?= $productId ?>, 'remove')">−</button>
                      <span class="qty-num"><?= $qty ?></span>
                      <button class="btn-plus" onclick="changeQuantity(<?= $productId ?>, 'add')">+</button>
                    </div>
                  <?php else: ?>
                    <button class="btn-add" aria-label="Добавить в корзину" onclick="changeQuantity(<?= $productId ?>, 'add')">+</button>
                  <?php endif; ?>
                </div>

              </div>
            </div>
          </div>
        <?php endforeach; ?>
        
      <?php endif; ?>

    </div>
  </main>

<script>
document.addEventListener("DOMContentLoaded", function() {

    const filterButtons = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.menu-card');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {

            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');


            const filterValue = this.getAttribute('data-filter');


            cards.forEach(card => {
                const cardCountry = card.getAttribute('data-country');

                if (filterValue === 'all' || cardCountry === filterValue) {
                    card.style.display = 'flex'; 
                } else {
                    card.style.display = 'none';  
                }
            });
        });
    });
});
</script>

<script>
  function changeQuantity(productId, action) {
      <?php if (!isset($_SESSION['user_id'])): ?>
          alert('Пожалуйста, авторизуйтесь для добавления товаров в корзину.');
          window.location.href = 'login.php';
          return;
      <?php endif; ?>

      const formData = new FormData();
      formData.append('menu_id', productId);
      formData.append('action', action);

      fetch('ajax_cart.php', {
          method: 'POST',
          body: formData
      })
      .then(response => response.json())
      .then(data => {
          if (data.status === 'success') {
              updateCardInterface(productId, data.quantity);
          } else if (data.message === 'auth_required') {
              window.location.href = 'login.php';
          } else {
              alert(data.message);
          }
      })
      .catch(error => console.error('Ошибка:', error));
  }

  function updateCardInterface(productId, quantity) {
      const card = document.querySelector(`.menu-card[data-item-id="${productId}"]`);
      if (!card) return;

      const actionBlock = card.querySelector('.action-block');
      
      if (quantity > 0) {
          actionBlock.innerHTML = `
              <div class="quantity-control">
                  <button class="btn-minus" onclick="changeQuantity(${productId}, 'remove')">−</button>
                  <span class="qty-num">${quantity}</span>
                  <button class="btn-plus" onclick="changeQuantity(${productId}, 'add')">+</button>
              </div>
          `;
      } else {
          actionBlock.innerHTML = `
              <button class="btn-add" aria-label="Добавить в корзину" onclick="changeQuantity(${productId}, 'add')">+</button>
          `;
      }
  }
</script>

<footer class="main-footer">
    <div class="container footer-container">
      <div class="footer-col">
        <a href="index.php" class="footer-link">Главная</a>
        <a href="menu.php" class="footer-link">Меню</a>
        <a href="beans.php" class="footer-link active">Зерна кофе</a>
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

</body>
</html>