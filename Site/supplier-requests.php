<?php  
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'supplier') { header("Location: login.php?error=Доступ запрещен"); exit; }
include "db_conn.php";

$stmt = $conn->prepare("SELECT * FROM suppliers WHERE user_id = ?"); 
$stmt->execute([$_SESSION['user_id']]); 
$current_supplier = $stmt->fetch();
if (!$current_supplier) die("Ошибка профиля.");

if (isset($_GET['status']) && isset($_GET['request_id'])) {
    $req_id = (int)$_GET['request_id']; $new_status = $_GET['status'];
    if (in_array($new_status, ['processing', 'done', 'cancelled'])) {
        $check = $conn->prepare("SELECT id FROM supplier_requests WHERE id=? AND supplier_id=?"); 
        $check->execute([$req_id, $current_supplier['id']]);
        if ($check->rowCount() > 0) { 
            $stmt = $conn->prepare("UPDATE supplier_requests SET status=? WHERE id=?"); 
            $stmt->execute([$new_status, $req_id]); 
            header("Location: supplier-requests.php?success=Статус обновлен"); exit; 
        }
    }
}

$sql = "SELECT sr.*, cf.full_name AS confectioner_name, u.phone AS confectioner_phone FROM supplier_requests sr LEFT JOIN confectioners cf ON cf.id = sr.confectioner_id LEFT JOIN users u ON u.id = cf.user_id WHERE sr.supplier_id = ? ORDER BY sr.id DESC";
$stmt = $conn->prepare($sql); $stmt->execute([$current_supplier['id']]); $requests = $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;

function get_request_items($conn, $request_id) {
    $sql = "SELECT sri.*, sp.name, sp.photo FROM supplier_request_items sri JOIN supplier_products sp ON sp.id = sri.supplier_product_id WHERE sri.request_id = ?";
    $stmt = $conn->prepare($sql); $stmt->execute([$request_id]); return $stmt->fetchAll();
}
function status_ru($status) {
    $map = ['new' => '<span class="badge bg-danger">Новая</span>', 'processing' => '<span class="badge bg-warning text-dark">В обработке</span>', 'done' => '<span class="badge bg-success">Выполнена</span>', 'cancelled' => '<span class="badge bg-secondary">Отменена</span>'];
    return $map[$status] ?? $status;
}
include 'header.php';
?>

<h2 class="mb-4">Входящие заявки на поставку</h2>
<?php if (isset($_GET['success'])) { ?><div class="alert alert-success"><?=htmlspecialchars($_GET['success'])?></div><?php } ?>

<?php if ($requests == 0) { ?>
    <div class="alert alert-info text-center p-5"><h4>У вас пока нет заявок</h4></div>
<?php } else { ?>
    <?php foreach ($requests as $req) { ?>
        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0">Заявка #<?=$req['id']?> от <?=date('d.m.Y', strtotime($req['request_date']))?></h5>
                <div><?=status_ru($req['status'])?></div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-7 border-end">
                        <h6 class="text-muted mb-3">Запрошенные товары:</h6>
                        <?php $items = get_request_items($conn, $req['id']); foreach ($items as $item) { ?>
                            <div class="d-flex align-items-center mb-3">
                                <?php if (!empty($item['photo'])) { ?><img src="uploads/covers/<?=$item['photo']?>" width="50" height="50" class="rounded me-3" style="object-fit: cover;"><?php } else { ?><img src="img/empty.png" width="50" height="50" class="rounded me-3" style="object-fit: cover;"><?php } ?>
                                <div><b><?=htmlspecialchars($item['name'])?></b><br><?=$item['quantity']?> шт. × <?=$item['price']?> ₽</div>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="col-md-5 ps-md-4 mt-3 mt-md-0">
                        <h6 class="text-muted mb-3">Заказчик:</h6>
                        <?php if ($req['confectioner_id'] > 0) { ?>
                            <p class="mb-1"><b>Кондитер:</b> <?=htmlspecialchars($req['confectioner_name'])?></p>
                            <p class="mb-3"><b>Телефон:</b> <?=htmlspecialchars($req['confectioner_phone'] ?? 'Не указан')?></p>
                        <?php } else { ?>
                            <p class="mb-3"><b>Розничный клиент</b></p>
                        <?php } ?>
                        <hr>
                        <div class="d-flex flex-wrap gap-2">
                            <?php if ($req['status'] === 'new') { ?><a href="supplier-requests.php?request_id=<?=$req['id']?>&status=processing" class="btn btn-warning btn-sm">В работу</a><a href="supplier-requests.php?request_id=<?=$req['id']?>&status=cancelled" class="btn btn-outline-danger btn-sm">Отклонить</a><?php } ?>
                            <?php if ($req['status'] === 'processing') { ?><a href="supplier-requests.php?request_id=<?=$req['id']?>&status=done" class="btn btn-success btn-sm">Выполнено</a><?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php } ?>
<?php } ?>

<?php include 'footer.php'; ?>