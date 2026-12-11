<?php  
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'confectioner') { header("Location: login.php?error=Доступ запрещен"); exit; }
include "db_conn.php";
include "php/func-confectioner.php";

$conf = get_confectioner_by_user($conn, $_SESSION['user_id']);

$sql = "SELECT * FROM v_client_base WHERE confectioner_id = ? ORDER BY last_order_date DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([$conf['id']]);
$clients = $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;

include 'header.php';
?>

<h2 class="mb-4">Моя клиентская база</h2>
<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <?php if ($clients == 0) { ?>
            <div class="p-5 text-center text-muted">У вас пока нет клиентов. Как только они закажут ваши товары, они появятся здесь.</div>
        <?php } else { ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Имя клиента</th>
                            <th>Заказов</th>
                            <th>Последний заказ</th>
                            <th>Выручка (Выполнено)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients as $c) { ?>
                        <tr>
                            <td><b><?=htmlspecialchars($c['client_name'])?></b></td>
                            <td><span class="badge bg-primary"><?=$c['orders_count']?></span></td>
                            <td><?= $c['last_order_date'] ? date('d.m.Y', strtotime($c['last_order_date'])) : '—' ?></td>
                            <td class="text-success fw-bold"><?=number_format($c['total_revenue'], 0, '', ' ')?> ₽</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>

<?php include 'footer.php'; ?>