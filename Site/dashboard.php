<?php 
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
include "db_conn.php";
$role = $_SESSION['user_role']; $login = $_SESSION['user_login']; $user_id = $_SESSION['user_id'];

$stat1 = 0; $stat2 = 0; $stat3 = 0; $stat_title1 = ''; $stat_title2 = ''; $stat_title3 = '';

if ($role === 'client') {
    $stmt = $conn->prepare("SELECT id FROM clients WHERE user_id = ?"); $stmt->execute([$user_id]); $c_id = $stmt->fetchColumn();
    $stat_title1 = 'Активные заказы'; $stat1 = $conn->query("SELECT COUNT(*) FROM orders WHERE client_id = $c_id AND status NOT IN ('done','cancelled')")->fetchColumn() ?: 0;
    $stat_title2 = 'Выполненные заказы'; $stat2 = $conn->query("SELECT COUNT(*) FROM orders WHERE client_id = $c_id AND status = 'done'")->fetchColumn() ?: 0;
    $stat_title3 = 'Потрачено всего'; $stat3 = $conn->query("SELECT SUM(total_sum) FROM orders WHERE client_id = $c_id AND status = 'done'")->fetchColumn() ?: 0;
} elseif ($role === 'confectioner') {
    $stmt = $conn->prepare("SELECT id, rating FROM confectioners WHERE user_id = ?"); $stmt->execute([$user_id]); $conf_data = $stmt->fetch(); $c_id = $conf_data['id'];
    $stat_title1 = 'Новые заказы'; $stat1 = $conn->query("SELECT COUNT(*) FROM orders WHERE confectioner_id = $c_id AND status = 'new'")->fetchColumn() ?: 0;
    $stat_title2 = 'Заработано'; $stat2 = $conn->query("SELECT SUM(total_sum) FROM orders WHERE confectioner_id = $c_id AND status = 'done'")->fetchColumn() ?: 0;
    $stat_title3 = 'Рейтинг'; $stat3 = number_format($conf_data['rating'], 2);
} elseif ($role === 'supplier') {
    $stmt = $conn->prepare("SELECT id FROM suppliers WHERE user_id = ?"); $stmt->execute([$user_id]); $s_id = $stmt->fetchColumn();
    $stat_title1 = 'Новые заявки'; $stat1 = $conn->query("SELECT COUNT(*) FROM supplier_requests WHERE supplier_id = $s_id AND status = 'new'")->fetchColumn() ?: 0;
    $stat_title2 = 'Выполненные заявки'; $stat2 = $conn->query("SELECT COUNT(*) FROM supplier_requests WHERE supplier_id = $s_id AND status = 'done'")->fetchColumn() ?: 0;
    $stat_title3 = 'Выручка'; $sql_sum = "SELECT SUM(sri.quantity * sri.price) FROM supplier_request_items sri JOIN supplier_requests sr ON sr.id = sri.request_id WHERE sr.supplier_id = $s_id AND sr.status = 'done'"; $stat3 = $conn->query($sql_sum)->fetchColumn() ?: 0;
} elseif ($role === 'admin') {
    $stat_title1 = 'Всего клиентов'; $stat1 = $conn->query("SELECT COUNT(*) FROM users WHERE role = 'client'")->fetchColumn() ?: 0;
    $stat_title2 = 'Всего заказов'; $stat2 = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn() ?: 0;
    $stat_title3 = 'Общая выручка'; $stat3 = $conn->query("SELECT SUM(total_sum) FROM orders WHERE status = 'done'")->fetchColumn() ?: 0;
}

include 'header.php';
?>

<div class="p-4 mb-4 bg-white rounded-3 shadow-sm border">
    <h1 class="display-6 fw-bold">Привет, <?=htmlspecialchars($login)?>!</h1>
    <p class="fs-5">Твоя роль: <b><?=$role?></b></p>
    <a href="profile.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-pencil"></i> Редактировать профиль</a>
</div>

<div class="row mb-4">
    <div class="col-md-4"><div class="card bg-primary text-white shadow-sm border-0 h-100"><div class="card-body"><h6 class="text-uppercase mb-2"><?=$stat_title1?></h6><h2 class="display-5 fw-bold mb-0"><?=$stat1?></h2></div></div></div>
    <div class="col-md-4"><div class="card bg-success text-white shadow-sm border-0 h-100"><div class="card-body"><h6 class="text-uppercase mb-2"><?=$stat_title2?></h6><h2 class="display-5 fw-bold mb-0"><?=$stat2?></h2></div></div></div>
    <div class="col-md-4"><div class="card bg-dark text-white shadow-sm border-0 h-100"><div class="card-body"><h6 class="text-uppercase mb-2"><?=$stat_title3?></h6><h2 class="display-5 fw-bold mb-0"><?=is_numeric($stat3) ? number_format($stat3, 0, '', ' ') : $stat3?> <?=in_array($role, ['client', 'confectioner', 'admin', 'supplier']) ? '₽' : ''?></h2></div></div></div>
</div>

<div class="row">
    <h3 class="mb-3">Доступные действия:</h3>
    <?php if ($role === 'client') { ?>
        <div class="col-md-4 mb-3"><div class="card h-100 shadow-sm border-0"><div class="card-body text-center"><i class="bi bi-bag-check text-primary fs-1"></i><h5 class="card-title mt-3">Мои заказы</h5><a href="client-orders.php" class="btn btn-primary w-100">Смотреть заказы</a></div></div></div>
        <div class="col-md-4 mb-3"><div class="card h-100 shadow-sm border-0"><div class="card-body text-center"><i class="bi bi-people text-success fs-1"></i><h5 class="card-title mt-3">Каталог кондитеров</h5><a href="confectioners.php" class="btn btn-outline-success w-100">Перейти в каталог</a></div></div></div>
    <?php } ?>
    <?php if ($role === 'confectioner') { ?>
        <div class="col-md-4 mb-3"><div class="card h-100 shadow-sm border-0"><div class="card-body text-center"><i class="bi bi-shop text-success fs-1"></i><h5 class="card-title mt-3">Моя витрина</h5><a href="my-products.php" class="btn btn-success w-100">Управлять товарами</a></div></div></div>
        <div class="col-md-4 mb-3"><div class="card h-100 shadow-sm border-0"><div class="card-body text-center"><i class="bi bi-receipt text-primary fs-1"></i><h5 class="card-title mt-3">Мои заказы</h5><a href="my-orders.php" class="btn btn-primary w-100">Смотреть заказы</a></div></div></div>
        <div class="col-md-4 mb-3"><div class="card h-100 shadow-sm border-0"><div class="card-body text-center"><i class="bi bi-people-fill text-info fs-1"></i><h5 class="card-title mt-3">Клиентская база</h5><a href="my-clients.php" class="btn btn-outline-info w-100">Открыть базу</a></div></div></div>
        <div class="col-md-4 mb-3"><div class="card h-100 shadow-sm border-0"><div class="card-body text-center"><i class="bi bi-graph-up-arrow text-warning fs-1"></i><h5 class="card-title mt-3">Договор продвижения</h5><a href="my-promotion.php" class="btn btn-outline-secondary w-100">Мой статус</a></div></div></div>
    <?php } ?>
    <?php if ($role === 'supplier') { ?>
        <div class="col-md-4 mb-3"><div class="card h-100 shadow-sm border-0"><div class="card-body text-center"><i class="bi bi-box-seam text-warning fs-1"></i><h5 class="card-title mt-3">Мои товары</h5><a href="my-supplier-products.php" class="btn btn-warning w-100">Управлять товарами</a></div></div></div>
        <div class="col-md-4 mb-3"><div class="card h-100 shadow-sm border-0"><div class="card-body text-center"><i class="bi bi-cart-check text-primary fs-1"></i><h5 class="card-title mt-3">Заявки от клиентов</h5><a href="supplier-requests.php" class="btn btn-primary w-100">Смотреть заявки</a></div></div></div>
        <div class="col-md-4 mb-3"><div class="card h-100 shadow-sm border-0"><div class="card-body text-center"><i class="bi bi-pie-chart text-info fs-1"></i><h5 class="card-title mt-3">Статистика</h5><a href="supplier-analytics.php" class="btn btn-outline-info w-100">Смотреть графики</a></div></div></div>
    <?php } ?>
    <?php if ($role === 'admin') { ?>
        <div class="col-md-4 mb-3"><div class="card h-100 shadow-sm border-0"><div class="card-body text-center"><i class="bi bi-bar-chart-line text-dark fs-1"></i><h5 class="card-title mt-3">Аналитика</h5><a href="admin-analytics.php" class="btn btn-dark w-100">Смотреть графики</a></div></div></div>
        <div class="col-md-4 mb-3"><div class="card h-100 shadow-sm border-0"><div class="card-body text-center"><i class="bi bi-check2-square text-primary fs-1"></i><h5 class="card-title mt-3">Модерация товаров</h5><a href="admin-products.php" class="btn btn-primary w-100">Проверить товары</a></div></div></div>
        <div class="col-md-4 mb-3"><div class="card h-100 shadow-sm border-0"><div class="card-body text-center"><i class="bi bi-journal-text text-secondary fs-1"></i><h5 class="card-title mt-3">Нормативная база</h5><a href="admin-regulations.php" class="btn btn-outline-secondary w-100">Управлять документами</a></div></div></div>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>