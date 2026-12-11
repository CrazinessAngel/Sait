<?php  
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'client') { header("Location: login.php?error=Доступ запрещен"); exit; }
include "db_conn.php";

$stmt = $conn->prepare("SELECT id FROM clients WHERE user_id = ?"); $stmt->execute([$_SESSION['user_id']]); $client = $stmt->fetch();
if (!$client) die("Ошибка: Профиль клиента не найден.");
$client_id = $client['id'];
$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $order_id = (int)$_POST['order_id']; $rating = (int)$_POST['rating']; $comment = trim($_POST['comment']); $confectioner_id = (int)$_POST['confectioner_id'];
    if ($rating >= 1 && $rating <= 5) {
        try {
            $check = $conn->prepare("SELECT id FROM orders WHERE id=? AND client_id=? AND status='done'"); $check->execute([$order_id, $client_id]);
            if ($check->rowCount() > 0) {
                $stmt = $conn->prepare("INSERT INTO reviews (order_id, client_id, confectioner_id, rating, comment) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$order_id, $client_id, $confectioner_id, $rating, $comment]); $success = "Спасибо за отзыв!";
            } else { $error = "Ошибка: заказ не выполнен."; }
        } catch (PDOException $e) { $error = "Вы уже оставили отзыв."; }
    }
}

$sql = "SELECT o.*, cf.full_name AS confectioner_name, (SELECT id FROM reviews r WHERE r.order_id = o.id LIMIT 1) AS review_id FROM orders o JOIN confectioners cf ON cf.id = o.confectioner_id WHERE o.client_id = ? ORDER BY o.id DESC";
$stmt = $conn->prepare($sql); $stmt->execute([$client_id]); $orders = $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;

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

<h2 class="mb-4">Мои заказы</h2>
<?php if ($error) { ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php } ?>
<?php if ($success) { ?><div class="alert alert-success"><?=htmlspecialchars($success)?></div><?php } ?>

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
                        <p class="mb-3"><b>Кондитер:</b> <?=htmlspecialchars($order['confectioner_name'])?></p>
                        <?php $items = get_order_items($conn, $order['id']); foreach ($items as $item) { ?>
                            <div class="d-flex align-items-center mb-3">
                                <?php if (!empty($item['photo'])) { ?><img src="uploads/covers/<?=$item['photo']?>" width="50" height="50" class="rounded me-3" style="object-fit: cover;"><?php } else { ?><img src="img/empty.png" width="50" height="50" class="rounded me-3" style="object-fit: cover;"><?php } ?>
                                <div><b><?=htmlspecialchars($item['name'])?></b><br><?=$item['quantity']?> шт. × <?=$item['price']?> ₽</div>
                            </div>
                        <?php } ?>
                        <h5 class="mt-3">Итого: <span class="text-success"><?=$order['total_sum']?> ₽</span></h5>
                    </div>
                    <div class="col-md-5 ps-md-4 mt-3 mt-md-0">
                        <h6 class="text-muted mb-3">Отзыв:</h6>
                        <?php if ($order['status'] !== 'done'): ?>
                            <p class="text-muted">Отзыв можно оставить после выполнения.</p>
                        <?php elseif (!empty($order['review_id'])): ?>
                            <div class="alert alert-success py-2">Вы уже оставили отзыв.</div>
                        <?php else: ?>
                            <form method="POST">
                                <input type="hidden" name="order_id" value="<?=$order['id']?>">
                                <input type="hidden" name="confectioner_id" value="<?=$order['confectioner_id']?>">
                                <div class="mb-2"><select name="rating" class="form-select form-select-sm" required><option value="5">★★★★★ (Отлично)</option><option value="4">★★★★☆ (Хорошо)</option><option value="3">★★★☆☆ (Нормально)</option><option value="2">★★☆☆☆ (Плохо)</option><option value="1">★☆☆☆☆ (Ужасно)</option></select></div>
                                <div class="mb-2"><textarea name="comment" class="form-control form-control-sm" rows="2" placeholder="Комментарий..."></textarea></div>
                                <button type="submit" name="submit_review" class="btn btn-primary btn-sm w-100">Отправить</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } ?>

<?php include 'footer.php'; ?>