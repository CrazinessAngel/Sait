<?php 
session_start();
include "db_conn.php";

$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_event'])) {
    if (isset($_SESSION['user_id'])) {
        $event_id = (int)$_POST['event_id'];
        $stmt = $conn->prepare("DELETE FROM event_participants WHERE event_id=? AND user_id=?");
        $stmt->execute([$event_id, $_SESSION['user_id']]);
        $success = "Вы отменили запись на мероприятие.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['join_event'])) {
    if (!isset($_SESSION['user_id'])) { $error = "Пожалуйста, войдите в систему."; } 
    else {
        $event_id = (int)$_POST['event_id'];
        $check = $conn->prepare("SELECT id FROM event_participants WHERE event_id=? AND user_id=?");
        $check->execute([$event_id, $_SESSION['user_id']]);
        if ($check->rowCount() > 0) { $error = "Вы уже записаны на это мероприятие."; } 
        else {
            $stmt = $conn->prepare("INSERT INTO event_participants (event_id, user_id, role) VALUES (?, ?, 'participant')");
            $stmt->execute([$event_id, $_SESSION['user_id']]);
            $success = "Вы успешно записались!";
        }
    }
}

$stmt = $conn->prepare("SELECT e.*, u.login AS creator_name FROM events e LEFT JOIN users u ON u.id = e.created_by ORDER BY e.event_date DESC");
$stmt->execute(); $events = $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;

$my_events = [];
if (isset($_SESSION['user_id'])) {
    $stmt_my = $conn->prepare("SELECT event_id FROM event_participants WHERE user_id=?");
    $stmt_my->execute([$_SESSION['user_id']]); $my_events = $stmt_my->fetchAll(PDO::FETCH_COLUMN);
}

include 'header.php';
?>

<h2 class="mb-4">Мастер-классы и конкурсы</h2>
<?php if ($error) { ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php } ?>
<?php if ($success) { ?><div class="alert alert-success"><?=htmlspecialchars($success)?></div><?php } ?>

<?php if ($events == 0) { ?>
    <div class="alert alert-info text-center p-5"><h4>В базе пока нет мероприятий</h4></div>
<?php } else { ?>
    <div class="row">
        <?php foreach ($events as $event) { ?>
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm h-100 border-0 border-start border-4 border-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 class="card-title mb-0"><?=htmlspecialchars($event['name'])?></h4>
                            <span class="badge bg-primary"><?=$event['type'] == 'master_class' ? 'Мастер-класс' : 'Конкурс'?></span>
                        </div>
                        <h6 class="text-muted mb-3">📅 <?=date('d.m.Y', strtotime($event['event_date']))?></h6>
                        <p class="card-text"><?=nl2br(htmlspecialchars($event['description']))?></p>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Организатор: <?=htmlspecialchars($event['creator_name'] ?? 'Администрация')?></small>
                            <?php if (isset($_SESSION['user_id'])) { ?>
                                <?php if (in_array($event['id'], $my_events)) { ?>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-success">Вы записаны</span>
                                        <form method="POST" class="m-0"><input type="hidden" name="event_id" value="<?=$event['id']?>"><button type="submit" name="cancel_event" class="btn btn-outline-danger btn-sm">Отменить</button></form>
                                    </div>
                                <?php } else { ?>
                                    <form method="POST" class="m-0"><input type="hidden" name="event_id" value="<?=$event['id']?>"><button type="submit" name="join_event" class="btn btn-primary btn-sm">Записаться</button></form>
                                <?php } ?>
                            <?php } else { ?>
                                <a href="login.php" class="btn btn-outline-secondary btn-sm">Войдите</a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<?php include 'footer.php'; ?>