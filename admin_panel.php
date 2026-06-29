<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

require_once 'db.php';


$base_tables = ['users', 'products', 'menu', 'orders', 'order_items', 'cart', 'reviews'];
$views = ['view_products_by_country', 'view_today_orders', 'view_takeaway_orders', 'view_monthly_birthdays', 'view_coffee_menu'];

// Текущая выбранная таблица
$current_target = $_GET['table'] ?? 'users';
$is_view = in_array($current_target, $views);

$message = '';
$error = '';


if (isset($_GET['action']) && $_GET['action'] === 'delete' && !$is_view) {
    $id = intval($_GET['id']);
    try {
        $stmt = $pdo->prepare("DELETE FROM `$current_target` WHERE `id` = ?");
        $stmt->execute([$id]);
        $message = "Запись успешно удалена!";
    } catch (PDOException $e) {
        $error = "Ошибка удаления: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$is_view) {
    $action_type = $_POST['action_type'];
    unset($_POST['action_type']);
    
    if ($current_target === 'users' && !empty($_POST['password_hash'])) {
        $_POST['password_hash'] = password_hash($_POST['password_hash'], PASSWORD_DEFAULT);
    }

    if ($action_type === 'add') {
        $columns = array_keys($_POST);
        $placeholders = implode(',', array_fill(0, count($columns), '?'));
        $sql = "INSERT INTO `$current_target` (`" . implode("`,`", $columns) . "`) VALUES ($placeholders)";
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute(array_values($_POST));
            $message = "Запись успешно добавлена!";
        } catch (PDOException $e) {
            $error = "Ошибка добавления: " . $e->getMessage();
        }
    } elseif ($action_type === 'edit') {
        $id = intval($_POST['id']);
        unset($_POST['id']);
        
        $sets = [];
        foreach ($_POST as $col => $val) {
            $sets[] = "`$col` = ?";
        }
        $sql = "UPDATE `$current_target` SET " . implode(', ', $sets) . " WHERE `id` = ?";
        try {
            $params = array_values($_POST);
            $params[] = $id;
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $message = "Запись успешно обновлена!";
        } catch (PDOException $e) {
            $error = "Ошибка обновления: " . $e->getMessage();
        }
    }
}


try {
    $q = $pdo->query("DESCRIBE `$current_target`");
    $columns = $q->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $q = $pdo->query("SELECT * FROM `$current_target` LIMIT 0");
    $columns = array_keys($q->fetch(PDO::FETCH_ASSOC) ?: []);
    if (empty($columns)) { $columns = ['id']; }
}

$stmt = $pdo->query("SELECT * FROM `$current_target` ORDER BY 1 DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$edit_row = null;
if (isset($_GET['action']) && $_GET['action'] === 'edit' && isset($_GET['id']) && !$is_view) {
    $edit_id = intval($_GET['id']);
    $stmt = $pdo->prepare("SELECT * FROM `$current_target` WHERE `id` = ?");
    $stmt->execute([$edit_id]);
    $edit_row = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Roaster's Hub — Панель Управления</title>
    <link rel="stylesheet" href="style.css">
<style>
    body { background-color: #f4ede2; font-family: Arial, sans-serif; margin: 0; padding: 0; }
    .admin-header { background: #3d2b1f; color: #fff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .admin-logo { font-size: 24px; font-weight: bold; color: #fff; text-transform: uppercase; letter-spacing: 1px; }
    .admin-container { display: flex; gap: 30px; padding: 30px; max-width: 1400px; margin: 0 auto; }
    .admin-sidebar { flex: 1; background: #e3d3be; padding: 20px; border-radius: 12px; height: fit-content; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    .admin-main { flex: 3.5; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); overflow-x: auto; }
    .sidebar-menu { list-style: none; padding: 0; margin: 0; }
    .sidebar-menu li { margin-bottom: 8px; }
    .sidebar-menu a { display: block; padding: 12px 15px; border-radius: 8px; color: #3d2b1f; text-decoration: none; font-weight: bold; transition: 0.3s; }
    .sidebar-menu a:hover, .sidebar-menu a.active { background: #bc9c74; color: #fff; }
    .sidebar-title { font-size: 12px; text-transform: uppercase; color: #776a5c; margin: 20px 0 8px 10px; font-weight: bold; letter-spacing: 1px; }
    

    .admin-table { width: 100%; border-collapse: collapse; margin-top: 15px; border-radius: 8px; overflow: hidden; }
    .admin-table th, .admin-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #e3d3be; font-size: 14px; }
    .admin-table th { background: #bc9c74; color: #fff; }
    
    .btn-panel { display: inline-block; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-weight: bold; font-size: 13px; cursor: pointer; border: none; box-sizing: border-box; vertical-align: middle; }
    .btn-add { background: #bc9c74; color: #fff; margin-bottom: 20px; display: inline-block; width: auto; height: auto; padding: 12px 24px; font-size: 14px; }
    .btn-edit { background: #5bc0de; color: #fff; }
    .btn-delete { background: #d9534f; color: #fff; }
    .btn-logout { background: #d9534f; color: #fff; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold; font-size: 14px; }
    
    .form-crud { background: #e3d3be; padding: 25px; border-radius: 12px; margin-bottom: 30px; }
    .form-group { margin-bottom: 15px; display: flex; flex-direction: column; }
    .form-group label { font-weight: bold; margin-bottom: 6px; font-size: 14px; color: #3d2b1f; }
    .form-group input, .form-group select, .form-group textarea { padding: 10px; border-radius: 6px; border: 1px solid #bc9c74; font-size: 14px; box-sizing: border-box; width: 100%; }
    .alert { padding: 12px; border-radius: 6px; margin-bottom: 20px; font-weight: bold; text-align: center; }
    .alert-success { background: #d4edda; color: #155724; }
    .alert-danger { background: #f8d7da; color: #721c24; }
</style>
</head>
<body>

  <header class="admin-header">
      <div class="admin-logo">Roaster's Hub — Консоль управления</div>
      <div>
          <span style="margin-right: 20px; font-weight: bold;">👋 Добро пожаловать, администратор!</span>
          <a href="logout.php" class="btn-logout">Выйти из системы</a>
      </div>
  </header>

  <div class="admin-container">
        
        <aside class="admin-sidebar">
            <div class="sidebar-title">Управление данными (CRUD)</div>
            <ul class="sidebar-menu">
                <?php foreach($base_tables as $tbl): ?>
                    <li><a href="admin_panel.php?table=<?= $tbl ?>" class="<?= $current_target === $tbl ? 'active' : '' ?>"><?= $tbl ?></a></li>
                <?php endforeach; ?>
            </ul>

            <div class="sidebar-title">Аналитика / Представления</div>
            <ul class="sidebar-menu">
                <?php foreach($views as $vw): ?>
                    <li><a href="admin_panel.php?table=<?= $vw ?>" class="<?= $current_target === $vw ? 'active' : '' ?>">📊 <?= $vw ?></a></li>
                <?php endforeach; ?>
            </ul>
        </aside>

        <main class="admin-main">
            <?php if(!empty($message)): ?> <div class="alert alert-success"><?= $message ?></div> <?php endif; ?>
            <?php if(!empty($error)): ?> <div class="alert alert-danger"><?= $error ?></div> <?php endif; ?>

            <h2 style="margin-top: 0; color: #3d2b1f; text-transform: uppercase; font-size: 20px; letter-spacing: 0.5px;">
                Таблица: <?= htmlspecialchars($current_target) ?> <?= $is_view ? '<span style="font-size:12px; color:#776a5c; lowercase;">(только просмотр)</span>' : '' ?>
            </h2>

            <?php if (!$is_view): ?>
                <?php if ($edit_row || isset($_GET['action']) && $_GET['action'] === 'new'): ?>
                    <form action="admin_panel.php?table=<?= $current_target ?>" method="POST" class="form-crud">
                        <input type="hidden" name="action_type" value="<?= $edit_row ? 'edit' : 'add' ?>">
                        <?php if ($edit_row): ?>
                            <input type="hidden" name="id" value="<?= $edit_row['id'] ?>">
                        <?php endif; ?>

                        <h3 style="margin-top:0;"><?= $edit_row ? 'Редактирование записи #' . $edit_row['id'] : 'Создание новой записи' ?></h3>
                        
                        <?php foreach($columns as $col): 
                            // Исключаем id, дату создания, а также поле аватара, чтобы не заполнять его вручную
                            if ($col === 'id' || $col === 'created_at' || $col === 'avatar') continue; 
                        ?>
                            <div class="form-group">
                                <label><?= htmlspecialchars($col) ?></label>
                                <?php if ($current_target === 'users' && $col === 'role'): ?>
                                    <select name="role">
                                        <option value="client" <?= isset($edit_row) && $edit_row['role'] === 'client' ? 'selected' : '' ?>>client</option>
                                        <option value="barista" <?= isset($edit_row) && $edit_row['role'] === 'barista' ? 'selected' : '' ?>>barista</option>
                                        <option value="admin"  <?= isset($edit_row) && $edit_row['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                                    </select>
                                <?php elseif ($col === 'description' || $col === 'text'): ?>
                                    <textarea name="<?= $col ?>" rows="3"><?= $edit_row ? htmlspecialchars($edit_row[$col]) : '' ?></textarea>
                                <?php else: ?>
                                    <input type="<?= $col === 'password_hash' ? 'password' : 'text' ?>" 
                                           name="<?= $col ?>" 
                                           value="<?= $edit_row && $col !== 'password_hash' ? htmlspecialchars($edit_row[$col]) : '' ?>" required>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>

                        <button type="submit" class="btn-panel btn-add" style="margin-bottom:0;">Сохранить изменения</button>
                        <a href="admin_panel.php?table=<?= $current_target ?>" class="btn-panel btn-delete" style="padding: 10px 20px;">Отмена</a>
                    </form>
                <?php else: ?>
                    <a href="admin_panel.php?table=<?= $current_target ?>&action=new" class="btn-panel btn-add">+ Добавить новую строку</a>
                <?php endif; ?>
            <?php endif; ?>

            <table class="admin-table">
                <thead>
                    <tr>
                        <?php foreach($columns as $col): ?>
                            <th><?= htmlspecialchars($col) ?></th>
                        <?php endforeach; ?>
                        <?php if(!$is_view): ?> <th>Действия</th> <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($rows)): ?>
                        <tr><td colspan="<?= count($columns) + 1 ?>" style="text-align:center; color:#776a5c;">Записи отсутствуют</td></tr>
                    <?php else: ?>
                        <?php foreach($rows as $row): ?>
                            <tr>
                                <?php foreach($columns as $col): ?>
                                    <td>
                                        <?php 
                                            $val = $row[$col] ?? '';
                                            echo (mb_strlen($val) > 35) ? mb_substr(htmlspecialchars($val), 0, 32) . '...' : htmlspecialchars($val); 
                                        ?>
                                    </td>
                                <?php endforeach; ?>
                                
                                <?php if(!$is_view): ?>
                                    <td style="white-space: nowrap;">
                                        <a href="admin_panel.php?table=<?= $current_target ?>&action=edit&id=<?= $row['id'] ?? $row[array_keys($row)[0]] ?>" class="btn-panel btn-edit">Изм.</a>
                                        <a href="admin_panel.php?table=<?= $current_target ?>&action=delete&id=<?= $row['id'] ?? $row[array_keys($row)[0]] ?>" class="btn-panel btn-delete" onclick="return confirm('Удалить эту запись безвозвратно?')">Удл.</a>
                                    </td>
                                <?php endif; ?>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </main>
    </div>

</body>
</html>