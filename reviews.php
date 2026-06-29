<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start(); 
}
require_once 'db.php'; 


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $text = trim($_POST['text'] ?? '');
    
    if (!empty($text)) {

        if (isset($_SESSION['user_id'])) {
            $user_id = $_SESSION['user_id'];
            $guest_name = null;
        } else {
            $user_id = null;
            $guest_name = trim($_POST['guest_name'] ?? 'Гость');
        }

        try {

            $stmt = $pdo->prepare("INSERT INTO `reviews` (`user_id`, `guest_name`, `text`) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $guest_name, $text]);
            

            header("Location: reviews.php");
            exit();
        } catch (PDOException $e) {
            echo "<script>alert('Ошибка при сохранении отзыва: " . addslashes($e->getMessage()) . "');</script>";
        }
    }
}


try {
    $query = "
        SELECT r.*, u.first_name, u.avatar 
        FROM `reviews` r 
        LEFT JOIN `users` u ON r.user_id = u.id 
        ORDER BY r.created_at DESC
    ";
    $reviews = $pdo->query($query)->fetchAll();
} catch (PDOException $e) {
    die("Ошибка загрузки отзывов: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Roaster's Hub — Отзывы</title>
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
                  $profile_link = 'admin_panel.php'; 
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

  <main class="reviews-page container">
    <h1 class="reviews-title">Отзывы</h1>

    <div class="reviews-list" id="reviews-container">
      
      <?php if (empty($reviews)): ?>
        <p style="text-align: center; color: #776a5c; font-style: italic;">Отзывов пока нет. Будьте первым, кто оставит своё мнение!</p>
      <?php else: ?>
        <?php foreach ($reviews as $review): ?>
          <?php 

            $author_name = $review['user_id'] ? $review['first_name'] : $review['guest_name'];
            

            $avatar_path = (!empty($review['avatar'])) ? $review['avatar'] : 'img/avatar-placeholder.png';
          ?>
          <div class="review-card">
            <div class="review-avatar">
              <img src="<?= htmlspecialchars($avatar_path) ?>" alt="Аватар <?= htmlspecialchars($author_name) ?>">
            </div>
            <div class="review-content">
              <h3 class="review-author"><?= htmlspecialchars($author_name) ?></h3>
              <p style="font-size: 11px; color: #9c8c7c; margin-top: -5px; margin-bottom: 8px;">
                <?= date('d.m.Y H:i', strtotime($review['created_at'])) ?>
              </p>
              <p class="review-text"><?= nl2br(htmlspecialchars($review['text'])) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>

    </div>

    <section class="feedback-section">
      <form class="feedback-form" action="reviews.php" method="POST" id="review-form">
        
        <?php if (!isset($_SESSION['user_id'])): ?>
          <div class="form-group">
            <input type="text" name="guest_name" placeholder="Ваше имя" required class="form-input">
          </div>
        <?php else: ?>
          <p style="color: #3d2b1f; margin-bottom: 10px; font-size: 14px;">
            Вы оставляете отзыв как: <strong><?= htmlspecialchars($_SESSION['user_name']) ?></strong>
          </p>
        <?php endif; ?>

        <div class="form-group">
          <textarea name="text" placeholder="Написать отзыв..." required class="form-textarea"></textarea>
        </div>
        
        <button type="submit" name="submit_review" class="btn-submit-review">Оставить отзыв</button>
      </form>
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
        <a href="reviews.php" class="footer-link active">Отзывы</a>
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