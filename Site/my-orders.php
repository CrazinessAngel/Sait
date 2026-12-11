<?php  
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'confectioner') { header("Location: login.php?error=Доступ запрещен"); exit; }
include "db_conn.php";
include "php/func-confectioner.php";

$current_confectioner = get_confectioner_by_user($conn, $_SESSION['user_id']);
if ($current_confectioner == 0) die("Ошибка: Профиль не найден.");

if (isset($_GET['status']) && isset($_GET['order_id'])) {
    $order_id = (int)$_GET['order_id']; $new_status = $_GET['status'];
    if (in_array($new_status, ['accepted', 'in_progress', 'done', 'cancelled'])) {
        $check = $conn->prepare("SELECT id FROM orders WHERE id=? AND confectioner_id=?"); $check->execute([$order_id, $current_confectioner['id']]);
        if ($check->rowCount() > 0) { $stmt = $conn->prepare("UPDATE orders SET status=? WHERE id=?"); $stmt->execute([$new_status, $order_id]); header("Location: my-orders.php?success=Статус обновлен"); exit; }
    }
}

$sql = "SELECT o.*, cl.full_name AS client_name, cl.address AS client_address, u.phone AS client_phone FROM orders o JOIN clients cl ON cl.id = o.client_id JOIN users u ON u.id = cl.user_id WHERE o.confectioner_id = ? ORDER BY o.id DESC";
$stmt = $conn->prepare($sql); $stmt->execute([$current_confectioner['id']]); $orders = $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;

function get_order_items($conn, $order_id) {
    $sql = "SELECT oi.*, p.name, p.photo FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = ?";
    $stmt = $conn->prepare($sql); $stmt->execute([$order_id]); return $stmt->fetchAll();
}
function status_ru($status) {
    $map = ['new' => '<span class="badge bg-danger">Новый</span>', 'accepted' => '<span class="badge bg-primary">Принят</span>', 'in_progress' => '<span class="badge bg-warning text-dark">В работе</span>', 'done' => '<span class="badge bg-success">Выполнен</span>', 'cancelled' => '<span class="badge bg-secondary">Отменен</span>'];
    return $map[$status] ?? $status;
}
include 'header.php';
?>

<h2 class="mb-4">Входящие заказы</h2>
<?php if (isset($_GET['success'])) { ?><div class="alert alert-success"><?=htmlspecialchars($_GET['success'])?></div><?php } ?>

<?php if ($orders == 0) { ?>
    <div class="alert alert-info text-center p-5"><h4>У вас пока нет заказов</h4></div>
<?php } else { ?>
    <?php foreach ($orders as $order) { ?>
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0">Заказ #<?=$order['id']?> от <?=date('d.m.Y', strtotime($order['order_date']))?></h5>
                <div><?=status_ru($order['status'])?></div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-7 border-end">
                        <h6 class="text-muted mb-3">Состав заказа:</h6>
                        <?php $items = get_order_items($conn, $order['id']); foreach ($items as $item) { ?>
                            <div class="d-flex align-items-center mb-3">
                                <?php if (!empty($item['photo'])) { ?><img src="uploads/covers/<?=$item['photo']?>" width="50" height="50" class="rounded me-3" style="object-fit: cover;"><?php } else { ?><img src="img/empty.png" width="50" height="50" class="rounded me-3" style="object-fit: cover;"><?php } ?>
                                <div><b><?=htmlspecialchars($item['name'])?></b><br><?=$item['quantity']?> шт. × <?=$item['price']?> ₽</div>
                            </div>
                        <?php } ?>
                        <h5 class="mt-3">Итого: <span class="text-success"><?=$order['total_sum']?> ₽</span></h5>
                    </div>
                    <div class="col-md-5 ps-md-4 mt-3 mt-md-0">
                        <h6 class="text-muted mb-3">Данные клиента:</h6>
                        <p class="mb-1"><b>Имя:</b> <?=htmlspecialchars($order['client_name'])?></p>
                        <p class="mb-1"><b>Телефон:</b> <?=htmlspecialchars($order['client_phone'] ?? 'Не указан')?></p>
                        <p class="mb-3"><b>Адрес:</b> <?=htmlspecialchars($order['client_address'] ?? 'Не указан')?></p>
                        <hr>
                        <div class="d-flex flex-wrap gap-2">
                            <?php if ($order['status'] === 'new') { ?><a href="my-orders.php?order_id=<?=$order['id']?>&status=accepted" class="btn btn-primary btn-sm">Принять</a><a href="my-orders.php?order_id=<?=$order['id']?>&status=cancelled" class="btn btn-outline-danger btn-sm">Отклонить</a><?php } ?>
                            <?php if ($order['status'] === 'accepted') { ?><a href="my-orders.php?order_id=<?=$order['id']?>&status=in_progress" class="btn btn-warning btn-sm">В работу</a><?php } ?>
                            <?php if ($order['status'] === 'in_progress') { ?><a href="my-orders.php?order_id=<?=$order['id']?>&status=done" class="btn btn-success btn-sm">Готово</a><?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } ?>

<?php include 'footer.php'; ?>