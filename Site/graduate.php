<?php  
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'confectioner') {
    header("Location: ../login.php?error=Доступ запрещен");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contract_id']) && isset($_POST['confectioner_id'])) {
    include "../db_conn.php";
    
    $contract_id = (int)$_POST['contract_id'];
    $conf_id = (int)$_POST['confectioner_id'];

    # 1. Меняем статус договора на 'completed' и ставим дату окончания
    $end_date = date('Y-m-d');
    $stmt1 = $conn->prepare("UPDATE promotion_contracts SET status = 'completed', end_date = ? WHERE id = ?");
    $stmt1->execute([$end_date, $contract_id]);

    # 2. Меняем статус кондитера на 'graduated'
    $stmt2 = $conn->prepare("UPDATE confectioners SET graduate_status = 'graduated' WHERE id = ?");
    $stmt2->execute([$conf_id]);

    # 3. Можно скрыть его товары с витрины (опционально, чтобы освободить место новичкам)
    # $stmt3 = $conn->prepare("UPDATE products SET is_published = 0 WHERE confectioner_id = ?");
    # $stmt3->execute([$conf_id]);

    header("Location: ../my-promotion.php?success=Поздравляем! Вы стали выпускником платформы!");
    exit;
} else {
    header("Location: ../dashboard.php");
    exit;
}