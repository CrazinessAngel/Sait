<?php
session_start();
include "../db_conn.php";
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Не авторизован']);
    exit;
}

$my_id = $_SESSION['user_id'];
$action = $_GET['action'] ?? '';

// ОТПРАВКА СООБЩЕНИЯ
if ($action === 'send' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $receiver_id = (int)$_POST['receiver_id'];
    $message = trim($_POST['message']);
    
    if ($message !== '' && $receiver_id > 0) {
        $stmt = $conn->prepare("INSERT INTO chat_messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->execute([$my_id, $receiver_id, $message]);
        echo json_encode(['status' => 'ok']);
    }
    exit;
}

// ПОЛУЧЕНИЕ СООБЩЕНИЙ
if ($action === 'get') {
    $other_id = (int)$_GET['user_id'];
    
    // Отмечаем сообщения от собеседника как прочитанные
    $upd = $conn->prepare("UPDATE chat_messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ?");
    $upd->execute([$other_id, $my_id]);

    $sql = "SELECT * FROM chat_messages 
            WHERE (sender_id = ? AND receiver_id = ?) 
               OR (sender_id = ? AND receiver_id = ?) 
            ORDER BY id ASC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$my_id, $other_id, $other_id, $my_id]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// ПОЛУЧЕНИЕ ВСЕХ ПОЛЬЗОВАТЕЛЕЙ
if ($action === 'get_all_users') {
    $sql = "SELECT id, login, role, avatar FROM users WHERE id != ? AND status = 'active' ORDER BY role, login";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$my_id]);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// ПОЛУЧЕНИЕ КОЛИЧЕСТВА НЕПРОЧИТАННЫХ СООБЩЕНИЙ
if ($action === 'get_unread_count') {
    $stmt = $conn->prepare("SELECT COUNT(*) FROM chat_messages WHERE receiver_id = ? AND is_read = 0");
    $stmt->execute([$my_id]);
    $count = $stmt->fetchColumn();
    echo json_encode(['count' => $count]);
    exit;
}