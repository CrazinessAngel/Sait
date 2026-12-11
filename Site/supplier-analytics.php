<?php  
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'supplier') { header("Location: login.php?error=Доступ запрещен"); exit; }
include "db_conn.php";

$stmt = $conn->prepare("SELECT * FROM suppliers WHERE user_id = ?"); $stmt->execute([$_SESSION['user_id']]); $supplier = $stmt->fetch();
if (!$supplier) die("Ошибка: Профиль не найден.");
$sup_id = $supplier['id'];

$total_requests = $conn->query("SELECT COUNT(*) FROM supplier_requests WHERE supplier_id = $sup_id")->fetchColumn();
$new_requests = $conn->query("SELECT COUNT(*) FROM supplier_requests WHERE supplier_id = $sup_id AND status = 'new'")->fetchColumn();
$done_requests = $conn->query("SELECT COUNT(*) FROM supplier_requests WHERE supplier_id = $sup_id AND status = 'done'")->fetchColumn();
$sql_revenue = "SELECT SUM(sri.quantity * sri.price) FROM supplier_request_items sri JOIN supplier_requests sr ON sr.id = sri.request_id WHERE sr.supplier_id = $sup_id AND sr.status = 'done'";
$total_revenue = $conn->query($sql_revenue)->fetchColumn() ?: 0;

$sql_top_products = "SELECT sp.name, SUM(sri.quantity) as total_qty FROM supplier_request_items sri JOIN supplier_products sp ON sp.id = sri.supplier_product_id JOIN supplier_requests sr ON sr.id = sri.request_id WHERE sr.supplier_id = $sup_id GROUP BY sp.id ORDER BY total_qty DESC LIMIT 5";
$top_products = $conn->query($sql_top_products)->fetchAll();

include 'header.php';
?>

<h2 class="mb-4">📈 Статистика вашего бизнеса</h2>

<div class="row mb-4">
    <div class="col-md-3"><div class="card text-white bg-primary shadow-sm border-0 h-100"><div class="card-body"><h6 class="text-uppercase">Всего заявок</h6><h2 class="display-6 fw-bold"><?=$total_requests?></h2></div></div></div>
    <div class="col-md-3"><div class="card text-dark bg-warning shadow-sm border-0 h-100"><div class="card-body"><h6 class="text-uppercase">Новые (ждут)</h6><h2 class="display-6 fw-bold"><?=$new_requests?></h2></div></div></div>
    <div class="col-md-3"><div class="card text-white bg-success shadow-sm border-0 h-100"><div class="card-body"><h6 class="text-uppercase">Выполнено</h6><h2 class="display-6 fw-bold"><?=$done_requests?></h2></div></div></div>
    <div class="col-md-3"><div class="card text-white bg-dark shadow-sm border-0 h-100"><div class="card-body"><h6 class="text-uppercase">Выручка</h6><h2 class="display-6 fw-bold"><?=number_format($total_revenue, 0, '', ' ')?> ₽</h2></div></div></div>
</div>

<div class="row">
    <div class="col-md-8 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white pb-0"><h5 class="mb-0">Топ-5 самых заказываемых товаров</h5></div>
            <div class="card-body">
                <?php if (count($top_products) == 0) { ?>
                    <p class="text-muted">Пока нет данных для отображения.</p>
                <?php } else { ?>
                    <?php $max_qty = $top_products[0]['total_qty']; foreach ($top_products as $tp) { $width = ($tp['total_qty'] / $max_qty) * 100; ?>
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1"><span><b><?=htmlspecialchars($tp['name'])?></b></span><span><?=$tp['total_qty']?> шт.</span></div>
                            <div class="progress" style="height: 10px;"><div class="progress-bar bg-info" role="progressbar" style="width: <?=$width?>%;"></div></div>
                        </div>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white pb-0"><h5 class="mb-0">Быстрые действия</h5></div>
            <div class="card-body">
                <a href="supplier-requests.php" class="btn btn-primary w-100 mb-2">Обработать новые заявки</a>
                <a href="my-supplier-products.php" class="btn btn-outline-warning w-100 mb-2">Обновить каталог товаров</a>
                <a href="dashboard.php" class="btn btn-outline-secondary w-100">Вернуться в кабинет</a>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>