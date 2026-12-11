<?php
// Получить список собеседников (у кого есть переписка)
function get_chat_list($con, $user_id) {
    $sql = "SELECT DISTINCT u.id, u.login, u.role, u.avatar,
            (SELECT message FROM chat_messages WHERE (sender_id = u.id AND receiver_id = ?) OR (sender_id = ? AND receiver_id = u.id) ORDER BY id DESC LIMIT 1) as last_msg,
            (SELECT created_at FROM chat_messages WHERE (sender_id = u.id AND receiver_id = ?) OR (sender_id = ? AND receiver_id = u.id) ORDER BY id DESC LIMIT 1) as last_time
            FROM users u
            JOIN chat_messages c ON (c.sender_id = u.id AND c.receiver_id = ?) OR (c.receiver_id = u.id AND c.sender_id = ?)
            WHERE u.id != ?
            ORDER BY last_time DESC";
    $stmt = $con->prepare($sql);
    $stmt->execute([$user_id, $user_id, $user_id, $user_id, $user_id, $user_id, $user_id]);
    return $stmt->rowCount() > 0 ? $stmt->fetchAll() : [];
}

// Получить историю переписки с конкретным юзером
function get_messages($con, $my_id, $other_id) {
    $sql = "SELECT * FROM chat_messages 
            WHERE (sender_id = ? AND receiver_id = ?) 
               OR (sender_id = ? AND receiver_id = ?) 
            ORDER BY id ASC";
    $stmt = $con->prepare($sql);
    $stmt->execute([$my_id, $other_id, $other_id, $my_id]);
    
    // Отмечаем сообщения как прочитанные
    $upd = $con->prepare("UPDATE chat_messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ?");
    $upd->execute([$other_id, $my_id]);

    return $stmt->rowCount() > 0 ? $stmt->fetchAll() : [];
}

// Получить всех пользователей (для поиска нового собеседника)
function get_all_users_for_chat($con, $my_id) {
    $sql = "SELECT id, login, role FROM users WHERE id != ? AND status = 'active'";
    $stmt = $con->prepare($sql);
    $stmt->execute([$my_id]);
    return $stmt->fetchAll();
}