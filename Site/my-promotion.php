<?php  
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'confectioner') { header("Location: login.php?error=Доступ запрещен"); exit; }
include "db_conn.php"; include "php/func-confectioner.php";

$conf = get_confectioner_by_user($conn, $_SESSION['user_id']);
if (!$conf) die("Ошибка: Профиль не найден.");

$stmt = $conn->prepare("SELECT * FROM promotion_contracts WHERE confectioner_id = ? AND status = 'active' LIMIT 1");
$stmt->execute([$conf['id']]); $contract = $stmt->fetch();

if (!$contract) {
    $start_date = date('Y-m-d');
    $sql = "INSERT INTO promotion_contracts (confectioner_id, start_date, status) VALUES (?, ?, 'active')";
    $stmt = $conn->prepare($sql); $stmt->execute([$conf['id'], $start_date]);
    $stmt = $conn->prepare("SELECT * FROM promotion_contracts WHERE confectioner_id = ? AND status = 'active' LIMIT 1");
    $stmt->execute([$conf['id']]); $contract = $stmt->fetch();
}

$clients_count = $conf['clients_count']; $orders_count = $conf['orders_count']; $rating = $conf['rating'];
$is_ready_for_graduation = ($clients_count >= 100 && $orders_count >= 300 && $rating >= 4.8);

$upd = $conn->prepare("UPDATE promotion_contracts SET clients_count=?, orders_count=?, rating=? WHERE id=?");
$upd->execute([$clients_count, $orders_count, $rating, $contract['id']]);

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-sm border-0">
            <div class="card-body p-5">
                <h2 class="mb-4 text-center">Договор продвижения</h2>
                <p class="text-muted text-center mb-5">Ваш статус на платформе и прогресс развития.</p>

                <?php if ($conf['graduate_status'] === 'graduated') { ?>
                    <div class="alert alert-success text-center p-4">
                        <h3 class="alert-heading">🎓 Вы выпускник!</h3>
                        <p class="mb-0">Вы достигли высоких результатов и готовы к самостоятельному плаванию.</p>
                    </div>
                <?php } else { ?>
                    <h4>Ваш прогресс</h4>
                    <p class="mb-4">Для завершения договора продвижения и получения статуса «Выпускник», вам нужно достичь следующих показателей:</p>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1"><span><b>Постоянные клиенты</b> (Цель: 100)</span><span><?=$clients_count?> / 100</span></div>
                        <div class="progress" style="height: 15px;"><?php $perc = min(100, ($clients_count / 100) * 100); ?><div class="progress-bar bg-info" role="progressbar" style="width: <?=$perc?>%;"></div></div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1"><span><b>Выполненные заказы</b> (Цель: 300)</span><span><?=$orders_count?> / 300</span></div>
                        <div class="progress" style="height: 15px;"><?php $perc = min(100, ($orders_count / 300) * 100); ?><div class="progress-bar bg-warning" role="progressbar" style="width: <?=$perc?>%;"></div></div>
                    </div>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-1"><span><b>Средний рейтинг</b> (Цель: 4.8)</span><span><?=$rating?> / 4.8</span></div>
                        <div class="progress" style="height: 15px;"><?php $perc = min(100, ($rating / 4.8) * 100); ?><div class="progress-bar bg-success" role="progressbar" style="width: <?=$perc?>%;"></div></div>
                    </div>

                    <?php if ($is_ready_for_graduation) { ?>
                        <div class="alert alert-success mt-4 text-center">
                            <h5 class="alert-heading">Вы выполнили все критерии!</h5>
                            <p>Нажмите кнопку ниже, чтобы завершить договор и получить статус выпускника.</p>
                            <form method="POST" action="php/graduate.php">
                                <input type="hidden" name="contract_id" value="<?=$contract['id']?>">
                                <input type="hidden" name="confectioner_id" value="<?=$conf['id']?>">
                                <button type="submit" class="btn btn-success btn-lg">Стать выпускником</button>
                            </form>
                        </div>
                    <?php } else { ?>
                        <div class="alert alert-info mt-4 text-center">Продолжайте работать, чтобы достичь всех целей и стать выпускником!</div>
                    <?php } ?>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>