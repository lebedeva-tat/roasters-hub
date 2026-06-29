<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'auth_required']);
    exit();
}

$user_id = $_SESSION['user_id'];
$action = $_POST['action'] ?? '';
$menu_id = intval($_POST['menu_id'] ?? 0);
$product_id = intval($_POST['product_id'] ?? 0);

if ($menu_id === 0 && $product_id === 0) {
    echo json_encode(['status' => 'error', 'message' => 'Неверный ID товара']);
    exit();
}

if ($action === 'add') {
    $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND menu_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $menu_id, $product_id]);
    $item = $stmt->fetch();

    if ($item) {
        $new_qty = $item['quantity'] + 1;
        $update = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $update->execute([$new_qty, $item['id']]);
    } else {
        $insert = $pdo->prepare("INSERT INTO cart (user_id, menu_id, product_id, quantity) VALUES (?, ?, ?, 1)");
        $insert->execute([$user_id, $menu_id, $product_id]);
        $new_qty = 1;
    }
    echo json_encode(['status' => 'success', 'quantity' => $new_qty]);
    exit();
}

if ($action === 'remove') {
    $stmt = $pdo->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND menu_id = ? AND product_id = ?");
    $stmt->execute([$user_id, $menu_id, $product_id]);
    $item = $stmt->fetch();

    if ($item) {
        if ($item['quantity'] > 1) {
            $new_qty = $item['quantity'] - 1;
            $update = $pdo->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $update->execute([$new_qty, $item['id']]);
            echo json_encode(['status' => 'success', 'quantity' => $new_qty]);
        } else {
            $delete = $pdo->prepare("DELETE FROM cart WHERE id = ?");
            $delete->execute([$item['id']]);
            echo json_encode(['status' => 'success', 'quantity' => 0]);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Товар не найден в корзине']);
    }
    exit();
}
?>