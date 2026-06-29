<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$user_id = $_SESSION['user_id'];
$success_message = "";
$error_message = "";

if (isset($_GET['success']) && $_GET['success'] === 'order_placed') {
    $success_message = "Заказ успешно оплачен и отправлен бариста!";
}
if (isset($_GET['error']) && $_GET['error'] === 'empty_cart') {
    $error_message = "Невозможно оплатить: ваша корзина пуста.";
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['checkout_action'])) {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $birthdate = $_POST['birthdate'] ?? null;

    if (empty($birthdate)) { $birthdate = null; }

    if (!empty($first_name) && !empty($last_name) && !empty($email)) {
        try {
            $stmt = $pdo->prepare("SELECT `avatar` FROM `users` WHERE `id` = ?");
            $stmt->execute([$user_id]);
            $current_user = $stmt->fetch();
            $avatar_path = $current_user['avatar'] ?? null;

            if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] === UPLOAD_ERR_OK) {
                $file_tmp = $_FILES['avatar_file']['tmp_name'];
                $file_name = $_FILES['avatar_file']['name'];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];

                if (in_array($file_ext, $allowed_extensions)) {
                    $upload_dir = 'uploads/avatars/';
                    if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }
                    $new_file_name = 'avatar_' . $user_id . '_' . time() . '.' . $file_ext;
                    $dest_path = $upload_dir . $new_file_name;

                    if (move_uploaded_file($file_tmp, $dest_path)) { $avatar_path = $dest_path; }
                } else {
                    $error_message = "Неверный формат изображения.";
                }
            }

            if (empty($error_message)) {
                $update_stmt = $pdo->prepare("UPDATE `users` SET `first_name` = ?, `last_name` = ?, `phone` = ?, `email` = ?, `birthdate` = ?, `avatar` = ? WHERE `id` = ?");
                $update_stmt->execute([$first_name, $last_name, $phone, $email, $birthdate, $avatar_path, $user_id]);
                $_SESSION['user_name'] = $first_name;
                $success_message = "Данные успешно сохранены!";
            }
        } catch (PDOException $e) {
            $error_message = "Ошибка при сохранении: " . $e->getMessage();
        }
    }
}


try {
    $stmt = $pdo->prepare("SELECT * FROM `users` WHERE `id` = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();


    $cart_stmt = $pdo->prepare("
        SELECT c.id AS cart_id, c.quantity, c.menu_id,
               COALESCE(m.title, p.title) AS title,
               COALESCE(m.price, p.price) AS price,
               COALESCE(m.image_path, p.image_path) AS image_path
        FROM cart c
        LEFT JOIN menu m ON c.menu_id = m.id
        LEFT JOIN products p ON c.menu_id = p.id
        WHERE c.user_id = ?
    ");
    $cart_stmt->execute([$user_id]);
    $cart_items = $cart_stmt->fetchAll();


    $history_stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $history_stmt->execute([$user_id]);
    $orders_history = $history_stmt->fetchAll();

} catch (PDOException $e) {
    die("Ошибка загрузки данных БД: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Roaster's Hub — Личный кабинет</title>
  <link rel="stylesheet" href="style.css">
  <style>

    .cart-item-row { display: flex; align-items: center; justify-content: space-between; background: #fff; padding: 15px; border-radius: 8px; margin-bottom: 12px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    .cart-item-img { width: 60px; height: 60px; object-fit: cover; border-radius: 6px; }
    .cart-item-details { flex: 1; margin-left: 15px; }
    .cart-item-title { font-weight: bold; color: #4a3424; font-size: 1.1rem; }
    .cart-item-price { color: #8a6d55; margin-top: 4px; }
    
    .profile-quantity-control { display: flex; align-items: center; background: #f2ede6; border-radius: 15px; overflow: hidden; }
    .profile-quantity-control button { background: none; border: none; padding: 5px 12px; font-weight: bold; cursor: pointer; color: #4a3424; }
    .profile-quantity-control button:hover { background: #dec5a1; }
    .profile-quantity-control .p-qty-num { padding: 0 8px; font-weight: bold; min-width: 15px; text-align: center; }

    .delivery-options-block { background: #fdfbf7; border: 1px solid #eaddce; padding: 15px; border-radius: 8px; margin-top: 20px; display: flex; align-items: center; gap: 20px; }
    .delivery-label { font-weight: bold; color: #4a3424; }
    .radio-group { display: flex; gap: 15px; }
    .radio-group label { cursor: pointer; display: flex; align-items: center; gap: 5px; color: #555; }

    .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 0.85rem; font-weight: bold; display: inline-block; }
    .status-new { background-color: #d1ecf1; color: #0c5460; }
    .status-cooking { background-color: #fff3cd; color: #856404; }
    .status-ready { background-color: #d4edda; color: #155724; animation: pulse 2s infinite; }
    .status-completed { background-color: #e2e3e5; color: #383d41; }
    
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.02); box-shadow: 0 0 10px rgba(40,167,69,0.3); }
      100% { transform: scale(1); }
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
        <a href="profile.php" class="user-greeting-link" style="color: #fff; margin-right: 15px; font-weight: bold; text-decoration: none;">👤 <?= htmlspecialchars($user['first_name']) ?></a>
        <a href="logout.php" class="btn-login" style="background-color: #d9534f;">Выйти</a>
      </nav>
    </div>
  </header>

  <main class="profile-container container">
    <h1 class="profile-main-title">Личный кабинет</h1>

    <?php if (!empty($success_message)): ?>
      <div style="max-width: 1000px; margin: 0 auto 20px; background-color: #d4edda; color: #155724; padding: 12px; text-align: center; border-radius: 6px; font-weight: bold;"><?= $success_message ?></div>
    <?php endif; ?>
    <?php if (!empty($error_message)): ?>
      <div style="max-width: 1000px; margin: 0 auto 20px; background-color: #f8d7da; color: #721c24; padding: 12px; text-align: center; border-radius: 6px; font-weight: bold;"><?= $error_message ?></div>
    <?php endif; ?>

    <div class="profile-layout">
      <aside class="profile-sidebar">
        <div class="sidebar-avatar-wrapper">
          <div class="avatar-placeholder" style="overflow: hidden; display: flex; align-items: center; justify-content: center; cursor: pointer;" onclick="document.getElementById('avatar_file').click();">
            <?php if (!empty($user['avatar']) && file_exists($user['avatar'])): ?>
              <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Аватар" style="width: 100%; height: 100%; object-fit: cover;">
            <?php else: ?>
              <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="45" fill="#E2E2E2"/><circle cx="50" cy="35" r="18" fill="#FFFFFF"/><path d="M16 80C16 63.4315 29.4315 50 46 50H54C70.5685 50 84 63.4315 84 80V85H16V80Z" fill="#FFFFFF"/></svg>
            <?php endif; ?>
          </div>
          <p class="sidebar-username"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></p>
        </div>
        <nav class="sidebar-menu">
          <button class="menu-btn active" id="btn-personal" onclick="switchTab('tab-personal')">Личные данные</button>
          <button class="menu-btn" id="btn-history" onclick="switchTab('tab-history')">История заказов</button>
          <button class="menu-btn" id="btn-cart" onclick="switchTab('tab-cart')">Корзина (<?= count($cart_items) ?>)</button>
          <a href="logout.php" class="menu-logout">Выйти из профиля</a>
        </nav>
      </aside>

      <section class="profile-content">
        <div id="tab-personal" class="tab-content active">
          <h2 class="tab-title">Личные данные</h2>
          <form class="personal-data-form" action="profile.php" method="POST" enctype="multipart/form-data">
            <div class="personal-form-grid">
              <div class="avatar-upload-block">
                <div class="large-avatar" style="overflow: hidden; display: flex; align-items: center; justify-content: center; position: relative; cursor: pointer;" onclick="document.getElementById('avatar_file').click();">
                  <?php if (!empty($user['avatar']) && file_exists($user['avatar'])): ?>
                    <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Аватар крупно" style="width: 100%; height: 100%; object-fit: cover;">
                  <?php else: ?>
                    <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="45" fill="#E2E2E2"/><circle cx="50" cy="35" r="18" fill="#FFFFFF"/><path d="M16 80C16 63.4315 29.4315 50 46 50H54C70.5685 50 84 63.4315 84 80V85H16V80Z" fill="#FFFFFF"/></svg>
                  <?php endif; ?>
                </div>
                <div style="margin-top: 10px; margin-bottom: 15px; text-align: center;">
                  <label for="avatar_file" style="cursor: pointer; color: #4a3424; text-decoration: underline; font-size: 0.9rem;">Изменить фото</label>
                  <input type="file" id="avatar_file" name="avatar_file" accept="image/*" style="display: none;" onchange="previewImage(this);">
                </div>
                <button type="submit" class="btn-save-changes">Сохранить изменения</button>
              </div>

              <div class="fields-block">
                <div class="profile-input-group"><label class="profile-label">Имя:</label><input type="text" name="first_name" class="underline-input" value="<?= htmlspecialchars($user['first_name']) ?>" required></div>
                <div class="profile-input-group"><label class="profile-label">Фамилия:</label><input type="text" name="last_name" class="underline-input" value="<?= htmlspecialchars($user['last_name']) ?>" required></div>
                <div class="profile-input-group"><label class="profile-label">Дата рождения:</label><input type="date" name="birthdate" class="underline-input" value="<?= htmlspecialchars($user['birthdate'] ?? '') ?>"></div>
                <div class="profile-input-group"><label class="profile-label">Email:</label><input type="email" name="email" class="underline-input" value="<?= htmlspecialchars($user['email']) ?>" required></div>
                <div class="profile-input-group"><label class="profile-label">Номер телефона:</label><input type="tel" name="phone" class="underline-input" value="<?= htmlspecialchars($user['phone'] ?? '') ?>"></div>
              </div>
            </div>
          </form>
        </div>

        <div id="tab-history" class="tab-content">
          <h2 class="tab-title">Мои заказы</h2>
          <div class="orders-list">
            <?php if (empty($orders_history)): ?>
              <p style="text-align: center; color: #666; padding: 20px;">Вы еще не совершали заказов.</p>
            <?php else: ?>
              <?php foreach ($orders_history as $order): 
                $status_text = ['new' => 'Новый', 'cooking' => 'Готовится', 'ready' => 'Готов к выдаче! 🎉', 'completed' => 'Выполнен'][$order['status']];
                $status_class = 'status-' . $order['status'];
                

                $items_stmt = $pdo->prepare("
                    SELECT oi.quantity, oi.price, COALESCE(m.title, p.title) as title 
                    FROM order_items oi
                    LEFT JOIN menu m ON oi.menu_id = m.id
                    LEFT JOIN products p ON oi.menu_id = p.id
                    WHERE oi.order_id = ?
                ");
                $items_stmt->execute([$order['id']]);
                $items = $items_stmt->fetchAll();
              ?>
                <div style="background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-left: 5px solid #dec5a1;">
                  <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <span style="font-weight: bold; color: #4a3424;">Заказ №<?= $order['id'] ?></span>
                    <span class="status-badge <?= $status_class ?>"><?= $status_text ?></span>
                  </div>
                  <div style="font-size: 0.9rem; color: #777; margin-bottom: 10px;">
                    Дата: <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?> | 
                    Тип: <?= $order['delivery_type'] === 'takeaway' ? 'На вынос' : 'В заведении' ?>
                  </div>
                  <div style="border-top: 1px dashed #eee; padding-top: 10px;">
                    <?php foreach ($items as $it): ?>
                      <div style="display: flex; justify-content: space-between; font-size: 0.95rem; margin-bottom: 4px;">
                        <span><?= htmlspecialchars($it['title']) ?> x<?= $it['quantity'] ?></span>
                        <span><?= number_format($it['price'] * $it['quantity'], 0, '.', '') ?> р.</span>
                      </div>
                    <?php endforeach; ?>
                  </div>
                  <div style="text-align: right; font-weight: bold; margin-top: 10px; color: #4a3424; border-top: 1px solid #eee; padding-top: 5px;">
                    Итого: <?= number_format($order['total_price'], 0, '.', '') ?> р.
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <div id="tab-cart" class="tab-content">
          <h2 class="tab-title">Корзина товаров</h2>
          <div class="cart-items-wrapper">
            <?php if (empty($cart_items)): ?>
              <p style="text-align: center; color: #666; padding: 40px;" id="empty-cart-msg">Ваша корзина пуста. Добавьте вкусняшек из меню!</p>
              <div class="cart-checkout-block" style="display: none;" id="checkout-block-ui">
            <?php else: ?>
              <div id="empty-cart-msg" style="display: none;"><p style="text-align: center; color: #666; padding: 40px;">Ваша корзина пуста.</p></div>
              
              <?php 
              $total_cart_sum = 0;
              foreach ($cart_items as $c_item): 
                $total_cart_sum += $c_item['price'] * $c_item['quantity'];
              ?>
                <div class="cart-item-row" data-id="<?= $c_item['menu_id'] ?>">
                  <img src="<?= htmlspecialchars($c_item['image_path'] ?? 'img/default.jpg') ?>" class="cart-item-img">
                  <div class="cart-item-details">
                    <div class="cart-item-title"><?= htmlspecialchars($c_item['title']) ?></div>
                    <div class="cart-item-price"><?= number_format($c_item['price'], 0, '.', '') ?> р.</div>
                  </div>
                  <div class="profile-quantity-control">
                    <button onclick="updateCartQty(<?= $c_item['menu_id'] ?>, 'remove')">−</button>
                    <span class="p-qty-num"><?= $c_item['quantity'] ?></span>
                    <button onclick="updateCartQty(<?= $c_item['menu_id'] ?>, 'add')">+</button>
                  </div>
                </div>
              <?php endforeach; ?>

              <div class="cart-checkout-block" id="checkout-block-ui">
            <?php endif; ?>

              <form action="checkout.php" method="POST">
                <div class="delivery-options-block">
                  <span class="delivery-label">Как заберете заказ?</span>
                  <div class="radio-group">
                    <label><input type="radio" name="delivery_type" value="in_cafe" checked> В заведении</label>
                    <label><input type="radio" name="delivery_type" value="takeaway"> На вынос</label>
                  </div>
                </div>
                <div style="text-align: right; margin-top: 15px; font-size: 1.2rem; font-weight: bold; color: #4a3424;" id="cart-total-banner">
                  Сумма к оплате: <?= isset($total_cart_sum) ? number_format($total_cart_sum, 0, '.', '') : 0 ?> р.
                </div>
                <button type="submit" class="btn-pay" style="margin-top: 15px; width: 100%;">Оплатить заказ</button>
              </form>
            </div>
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

  <script>
    function switchTab(tabId) {
      document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
      document.querySelectorAll('.menu-btn').forEach(btn => btn.classList.remove('active'));
      
      document.getElementById(tabId).classList.add('active');
      if(tabId === 'tab-personal') document.getElementById('btn-personal').classList.add('active');
      if(tabId === 'tab-history') document.getElementById('btn-history').classList.add('active');
      if(tabId === 'tab-cart') document.getElementById('btn-cart').classList.add('active');
    }


    <?php if (isset($_GET['success']) || isset($_GET['error'])): ?>
      switchTab('tab-cart');
    <?php endif; ?>

    function updateCartQty(menuId, action) {
        const formData = new FormData();
        formData.append('menu_id', menuId);
        formData.append('action', action);

        fetch('ajax_cart.php', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'success') {
                const row = document.querySelector(`.cart-item-row[data-id="${menuId}"]`);
                if (row) {
                    if (data.quantity > 0) {
                        row.querySelector('.p-qty-num').innerText = data.quantity;
                    } else {
                        row.remove(); 
                    }
                }
                recalculateTotal();
            }
        });
    }

    function recalculateTotal() {
        let total = 0;
        let count = 0;
        document.querySelectorAll('.cart-item-row').forEach(row => {
            const price = parseFloat(row.querySelector('.cart-item-price').innerText);
            const qty = parseInt(row.querySelector('.p-qty-num').innerText);
            total += price * qty;
            count++;
        });

        document.getElementById('cart-total-banner').innerText = `Сумма к оплате: ${total} р.`;
        document.getElementById('btn-cart').innerText = `Корзина (${count})`;

        if (count === 0) {
            document.getElementById('empty-cart-msg').style.display = 'block';
            document.getElementById('checkout-block-ui').style.display = 'none';
        }
    }

    function previewImage(input) {
      if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
          document.querySelectorAll('.avatar-placeholder, .large-avatar').forEach(function(div) {
            div.innerHTML = '<img src="' + e.target.result + '" style="width: 100%; height: 100%; object-fit: cover;">';
          });
        };
        reader.readAsDataURL(input.files[0]);
      }
    }
  </script>
</body>
</html>