<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../db.php';

$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$birthdate = $_POST['birthdate'] ?? ''; 
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

if (empty($birthdate)) {
    $birthdate = null;
}


if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
    die("Пожалуйста, заполните все обязательные поля (Имя, Фамилия, Email, Пароль).");
}


if ($password !== $password_confirm) {
    die("Пароли не совпадают!");
}


$clean_phone = preg_replace('/[^\d+]/', '', $phone);


if (!preg_match('/^(?:\+7|8)?\d{10}$/', $clean_phone)) {
    die("Ошибка: Задан некорректный формат телефона. Принимаются только действительные 11-значные номера без букв (например, +79XXXXXXXXX или 89XXXXXXXXX).");
}

try {

    $check_user = $pdo->prepare("SELECT * FROM `users` WHERE `email` = ? OR `phone` = ?");
    $check_user->execute([$email, $clean_phone]);
    
    if ($check_user->fetch()) {
        die("Пользователь с таким Email или Номером телефона уже зарегистрирован.");
    }


    $hashed_password = password_hash($password, PASSWORD_DEFAULT);


    $query = "INSERT INTO `users` (`first_name`, `last_name`, `phone`, `birthdate`, `email`, `password_hash`) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$first_name, $last_name, $clean_phone, $birthdate, $email, $hashed_password]);


    header('Location: ../login.php');
    exit();

} catch (PDOException $e) {
    die("Ошибка при регистрации: " . $e->getMessage());
}
?>