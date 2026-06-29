<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $delivery_type = $_POST['delivery_type'] ?? 'in_cafe';
    if (!in_array($delivery_type, ['in_cafe', 'takeaway'])) {
        $delivery_type = 'in_cafe';
    }

    try {
        $pdo->beginTransaction();


        $cart_stmt = $pdo->prepare("
            SELECT c.menu_id, c.quantity, 
                   COALESCE(m.price, p.price) AS price
            FROM cart c
            LEFT JOIN menu m ON c.menu_id = m.id
            LEFT JOIN products p ON c.menu_id = p.id
            WHERE c.user_id = ?
        ");
        $cart_stmt->execute([$user_id]);
        $cart_items = $cart_stmt->fetchAll();

        if (empty($cart_items)) {
            $pdo->rollBack();
            header("Location: profile.php?error=empty_cart");
            exit();
        }


        $total_price = 0;
        foreach ($cart_items as $item) {
            $total_price += $item['price'] * $item['quantity'];
        }


        $order_stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price, delivery_type, status) VALUES (?, ?, ?, 'new')");
        $order_stmt->execute([$user_id, $total_price, $delivery_type]);
        $order_id = $pdo->lastInsertId();


        $item_stmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($cart_items as $item) {
            $item_stmt->execute([$order_id, $item['menu_id'], $item['quantity'], $item['price']]);
        }


        $clear_stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $clear_stmt->execute([$user_id]);

        $pdo->commit();
        header("Location: profile.php?success=order_placed");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Ошибка при оформлении заказа: " . $e->getMessage());
    }
} else {
    header("Location: profile.php");
    exit();
}