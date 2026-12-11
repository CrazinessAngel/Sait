<?php 
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
include "db_conn.php";

$my_id = $_SESSION['user_id'];

$sql = "SELECT u.id, u.login, u.role, u.avatar,
        (SELECT message FROM chat_messages WHERE (sender_id = u.id AND receiver_id = ?) OR (sender_id = ? AND receiver_id = u.id) ORDER BY id DESC LIMIT 1) as last_msg,
        (SELECT created_at FROM chat_messages WHERE (sender_id = u.id AND receiver_id = ?) OR (sender_id = ? AND receiver_id = u.id) ORDER BY id DESC LIMIT 1) as last_time,
        (SELECT COUNT(*) FROM chat_messages WHERE sender_id = u.id AND receiver_id = ? AND is_read = 0) as unread_count
        FROM users u
        WHERE u.id != ? 
        AND EXISTS (
            SELECT 1 FROM chat_messages c 
            WHERE (c.sender_id = u.id AND c.receiver_id = ?) 
               OR (c.receiver_id = u.id AND c.sender_id = ?)
        )
        ORDER BY last_time DESC";
$stmt = $conn->prepare($sql);
$stmt->execute([$my_id, $my_id, $my_id, $my_id, $my_id, $my_id, $my_id, $my_id]);
$chats = $stmt->fetchAll();

include 'header.php';
?>

<style>
    .messenger-container { height: 75vh; display: flex; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.1); background: #fff; }
    .chat-sidebar { width: 350px; background: #fff; border-right: 1px solid #e9ecef; display: flex; flex-direction: column; }
    .chat-list { overflow-y: auto; flex-grow: 1; }
    .chat-item { padding: 15px; border-bottom: 1px solid #f1f1f1; cursor: pointer; transition: 0.2s; text-decoration: none; color: #333; display: block; }
    .chat-item:hover, .chat-item.active { background: #f0f4ff; border-left: 4px solid #0d6efd; }
    .chat-area { flex-grow: 1; display: flex; flex-direction: column; background: #efeae2; }
    .chat-header { padding: 15px 20px; background: #fff; border-bottom: 1px solid #e9ecef; display: flex; align-items: center; }
    .chat-messages { flex-grow: 1; padding: 20px; overflow-y: auto; display: flex; flex-direction: column; }
    .msg-bubble { max-width: 70%; padding: 10px 15px; border-radius: 15px; margin-bottom: 10px; position: relative; box-shadow: 0 1px 2px rgba(0,0,0,0.1); font-size: 0.95rem; }
    .msg-mine { background: #dcf8c6; align-self: flex-end; border-bottom-right-radius: 2px; }
    .msg-their { background: #fff; align-self: flex-start; border-bottom-left-radius: 2px; }
    .msg-time { font-size: 0.65rem; color: #999; display: block; text-align: right; margin-top: 3px; }
    .chat-input-area { padding: 15px; background: #fff; border-top: 1px solid #e9ecef; }
    .user-list-item { cursor: pointer; }
    .user-list-item:hover { background: #f8f9fa; }
</style>

<div class="container mt-3">
    <div class="messenger-container">
        <div class="chat-sidebar">
            <div class="p-3 border-bottom bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Чаты</h5>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#newChatModal">+ Написать</button>
            </div>
            <div class="chat-list" id="chatList">
                <?php if (count($chats) == 0): ?>
                    <div class="p-4 text-center text-muted" id="emptyListMsg"><small>У вас пока нет сообщений.<br>Нажмите «Написать», чтобы начать диалог.</small></div>
                <?php else: ?>
                    <?php foreach ($chats as $chat): ?>
                        <div class="chat-item d-flex align-items-center" onclick="openChat(<?=$chat['id']?>, '<?=htmlspecialchars($chat['login'])?>', this)" data-id="<?=$chat['id']?>">
                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3 fs-5" style="width:50px;height:50px;"><?=mb_substr($chat['login'], 0, 1)?></div>
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 text-truncate"><?=htmlspecialchars($chat['login'])?></h6>
                                    <small class="text-muted" style="font-size:0.7rem;"><?=date('H:i', strtotime($chat['last_time']))?></small>
                                </div>
                                <small class="text-muted text-truncate d-block"><?=htmlspecialchars($chat['last_msg'] ?? '')?></small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
        <div class="chat-area">
            <div class="h-100 d-flex flex-column align-items-center justify-content-center text-muted" id="emptyChat">
                <i class="bi bi-chat-dots" style="font-size: 4rem;"></i><h4 class="mt-3">Выберите чат</h4>
            </div>
            <div class="h-100 flex-column d-none" id="activeChat">
                <div class="chat-header"><h5 class="mb-0 fw-bold" id="chatName">...</h5></div>
                <div class="chat-messages" id="messagesBox"></div>
                <div class="chat-input-area">
                    <form id="sendForm" class="d-flex m-0">
                        <input type="hidden" id="currentRecipient" value="0">
                        <input type="text" id="messageInput" class="form-control me-2" placeholder="Сообщение..." autocomplete="off" required>
                        <button type="submit" class="btn btn-primary">Отправить</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="newChatModal" tabindex="-1">
  <div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Кому написать?</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body" id="allUsersList">Загрузка...</div></div></div>
</div>

<script>
let currentId = 0; let chatInterval = null;
function openChat(id, name, element = null) {
    document.querySelectorAll('.chat-item').forEach(el => el.classList.remove('active'));
    if (element) element.classList.add('active');
    currentId = id;
    document.getElementById('emptyChat').classList.add('d-none');
    const activeChat = document.getElementById('activeChat');
    activeChat.classList.remove('d-none'); activeChat.classList.add('d-flex');
    document.getElementById('chatName').innerText = name;
    document.getElementById('currentRecipient').value = currentId;
    loadMessages();
    if (chatInterval) clearInterval(chatInterval);
    chatInterval = setInterval(loadMessages, 3000);
}
function loadMessages() {
    if (currentId === 0) return;
    const box = document.getElementById('messagesBox');
    fetch('php/chat-api.php?action=get&user_id=' + currentId).then(r => r.json()).then(data => {
        const isScrolledToBottom = box.scrollHeight - box.clientHeight <= box.scrollTop + 100;
        box.innerHTML = '';
        if (data.length === 0) { box.innerHTML = '<div class="text-center text-muted mt-5">Нет сообщений</div>'; } 
        else {
            data.forEach(msg => {
                const isMine = msg.sender_id == <?=$my_id?>;
                const div = document.createElement('div');
                div.className = 'msg-bubble ' + (isMine ? 'msg-mine' : 'msg-their');
                div.innerText = msg.message; box.appendChild(div);
            });
        }
        if (isScrolledToBottom) box.scrollTop = box.scrollHeight;
    });
}
document.getElementById('sendForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const input = document.getElementById('messageInput');
    const msg = input.value.trim();
    if (msg === '' || currentId === 0) return;
    const fd = new FormData(); fd.append('message', msg); fd.append('receiver_id', currentId);
    fetch('php/chat-api.php?action=send', { method: 'POST', body: fd }).then(() => {
        input.value = ''; loadMessages(); document.getElementById('messagesBox').scrollTop = 99999;
    });
});
function startChat(id, name) {
    const list = document.getElementById('chatList');
    const emptyMsg = document.getElementById('emptyListMsg');
    if (emptyMsg) emptyMsg.remove();
    let existing = document.querySelector(`.chat-item[data-id="${id}"]`);
    if (!existing) {
        const newHtml = `<div class="chat-item d-flex align-items-center" data-id="${id}" onclick="openChat(${id}, '${name}', this)"><div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 fs-5" style="width:50px;height:50px;">${name.charAt(0).toUpperCase()}</div><div class="flex-grow-1 overflow-hidden"><h6 class="mb-0 text-truncate">${name}</h6><small class="text-muted">Новый диалог</small></div></div>`;
        list.insertAdjacentHTML('afterbegin', newHtml);
        existing = list.querySelector(`.chat-item[data-id="${id}"]`);
    }
    openChat(id, name, existing);
}
document.getElementById('newChatModal').addEventListener('show.bs.modal', function () {
    fetch('php/chat-api.php?action=get_all_users').then(r => r.json()).then(data => {
        let html = '';
        data.forEach(u => {
            html += `<div class="d-flex align-items-center p-2 rounded user-list-item" onclick="startChat(${u.id}, '${u.login}')" data-bs-dismiss="modal"><div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:40px;height:40px;">${u.login.charAt(0).toUpperCase()}</div><div><h6 class="mb-0">${u.login}</h6><small class="text-muted">${u.role}</small></div></div>`;
        });
        document.getElementById('allUsersList').innerHTML = html || 'Нет пользователей';
    });
});
</script>

<?php include 'footer.php'; ?>