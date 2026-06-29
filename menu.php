<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}

require_once 'db.php'; 


$stmt = $pdo->query("SELECT * FROM `menu`");
$items = $stmt->fetchAll();


$user_cart = [];
if (isset($_SESSION['user_id'])) {
    $cart_stmt = $pdo->prepare("SELECT menu_id, quantity FROM cart WHERE user_id = ?");
    $cart_stmt->execute([$_SESSION['user_id']]);
    $user_cart = $cart_stmt->fetchAll(PDO::FETCH_KEY_PAIR); 
}

$classic_drinks = [];
$author_drinks = [];
$desserts = [];
$toppings = [];

$author_titles = [
    'Лесной орех и пралине',
    'Пряный апельсин',
    'Карамельный дым',
    'Лавандовый раф',
    'Холодный брю'
];

foreach ($items as $item) {
    if ($item['category'] == 'drink') {
        if (in_array($item['title'], $author_titles)) {
            $author_drinks[] = $item;
        } else {
            $classic_drinks[] = $item;
        }
    } elseif ($item['category'] == 'dessert') {
        $desserts[] = $item;
    } elseif ($item['category'] == 'topping') {
        $toppings[] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Roaster's Hub — Меню</title>
  <link rel="stylesheet" href="style.css">
  <style>

    .quantity-control {
        display: flex;
        align-items: center;
        background: #dec5a1;
        border-radius: 20px;
        overflow: hidden;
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
        <a href="menu.php" class="nav-link active">Меню</a>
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

  <main class="menu-page container">
    <h1 class="menu-main-title">Меню. Философия вкуса</h1>

    <?php function renderMenuGrid($itemsArray, $userCart) { ?>
      <div class="menu-grid">
        <?php foreach ($itemsArray as $item): 
          $itemId = $item['id'];
          $inCart = isset($userCart[$itemId]);
          $qty = $inCart ? $userCart[$itemId] : 0;
        ?>
        <div class="menu-card" data-item-id="<?= $itemId ?>">
          <div class="card-img">
            <img src="<?= htmlspecialchars($item['image_path']) ?>" alt="<?= htmlspecialchars($item['title']) ?>">
          </div>
          <div class="card-body">
            <h3><?= htmlspecialchars($item['title']) ?></h3>
            <div class="card-footer">
              <span class="price"><?= number_format($item['price'], 0, '.', '') ?> р.</span>
              
              <div class="action-block">
                <?php if ($qty > 0): ?>
                  <div class="quantity-control">
                    <button class="btn-minus" onclick="changeQuantity(<?= $itemId ?>, 'remove')">−</button>
                    <span class="qty-num"><?= $qty ?></span>
                    <button class="btn-plus" onclick="changeQuantity(<?= $itemId ?>, 'add')">+</button>
                  </div>
                <?php else: ?>
                  <button class="btn-add" aria-label="Добавить в корзину" onclick="changeQuantity(<?= $itemId ?>, 'add')">+</button>
                <?php endif; ?>
              </div>

            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    <?php } ?>

    <section class="menu-section">
      <h2 class="category-title">Классический кофе</h2>
      <?php renderMenuGrid($classic_drinks, $user_cart); ?>
    </section>

    <section class="menu-section">
      <h2 class="category-title">Авторские напитки</h2>
      <?php renderMenuGrid($author_drinks, $user_cart); ?>
    </section>

    <section class="menu-section">
      <h2 class="category-title">Выпечка и десерты</h2>
      <?php renderMenuGrid($desserts, $user_cart); ?>
    </section>

    <section class="menu-section">
      <h2 class="category-title">Сиропы, топинги и добавки</h2>
      <?php renderMenuGrid($toppings, $user_cart); ?>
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
        <a href="https://instagram.com" target="_blank" class="footer-link icon-link">📸 Instagram</a>
        <a href="https://vk.com" target="_blank" class="footer-link icon-link">🔹 VKontakte</a>
      </div>
    </div>
  </footer>

  <script>
    function changeQuantity(menuId, action) {

        <?php if (!isset($_SESSION['user_id'])): ?>
            alert('Пожалуйста, авторизуйтесь для добавления товаров в корзину.');
            window.location.href = 'login.php';
            return;
        <?php endif; ?>

        const formData = new FormData();
        formData.append('menu_id', menuId);
        formData.append('action', action);

        fetch('ajax_cart.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                updateCardInterface(menuId, data.quantity);
            } else if (data.message === 'auth_required') {
                window.location.href = 'login.php';
            } else {
                alert(data.message);
            }
        })
        .catch(error => console.error('Ошибка:', error));
    }

    function updateCardInterface(menuId, quantity) {
        const card = document.querySelector(`.menu-card[data-item-id="${menuId}"]`);
        if (!card) return;

        const actionBlock = card.querySelector('.action-block');
        
        if (quantity > 0) {
            actionBlock.innerHTML = `
                <div class="quantity-control">
                    <button class="btn-minus" onclick="changeQuantity(${menuId}, 'remove')">−</button>
                    <span class="qty-num">${quantity}</span>
                    <button class="btn-plus" onclick="changeQuantity(${menuId}, 'add')">+</button>
                </div>
            `;
        } else {
            actionBlock.innerHTML = `
                <button class="btn-add" aria-label="Добавить в корзину" onclick="changeQuantity(${menuId}, 'add')">+</button>
            `;
        }
    }
  </script>
</body>
</html>