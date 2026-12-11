<?php  
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') { header("Location: login.php?error=Доступ запрещен"); exit; }
include "db_conn.php";
$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_doc'])) {
    $title = trim($_POST['title']); $type = trim($_POST['type']); $link = trim($_POST['link']); $desc = trim($_POST['description']);
    if (empty($title)) { $error = "Название обязательно!"; } 
    else {
        $stmt = $conn->prepare("INSERT INTO regulations (title, type, link, description) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$title, $type, $link, $desc])) $success = "Документ добавлен!";
    }
}
if (isset($_GET['delete_id'])) { $id = (int)$_GET['delete_id']; $stmt = $conn->prepare("DELETE FROM regulations WHERE id=?"); $stmt->execute([$id]); header("Location: admin-regulations.php?success=Удален"); exit; }

$stmt = $conn->query("SELECT * FROM regulations ORDER BY id DESC"); $docs = $stmt->fetchAll();
include 'header.php';
?>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 border-top border-4 border-primary">
            <div class="card-body">
                <h4 class="card-title mb-3">Добавить документ</h4>
                <?php if ($error) { ?><div class="alert alert-danger p-2"><?=htmlspecialchars($error)?></div><?php } ?>
                <?php if (isset($_GET['success'])) { ?><div class="alert alert-success p-2"><?=htmlspecialchars($_GET['success'])?></div><?php } ?>
                <form method="POST">
                    <div class="mb-3"><label class="form-label">Название *</label><input type="text" name="title" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Тип</label><input type="text" name="type" class="form-control" placeholder="СанПиН, ГОСТ..."></div>
                    <div class="mb-3"><label class="form-label">Ссылка</label><input type="url" name="link" class="form-control"></div>
                    <div class="mb-3"><label class="form-label">Описание</label><textarea name="description" class="form-control" rows="3"></textarea></div>
                    <button type="submit" name="add_doc" class="btn btn-primary w-100">Добавить</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <h3 class="mb-3">Список документов</h3>
        <div class="table-responsive bg-white shadow-sm rounded p-3">
            <table class="table table-hover align-middle">
                <thead class="table-light"><tr><th>Название</th><th>Тип</th><th>Действие</th></tr></thead>
                <tbody>
                    <?php foreach ($docs as $d) { ?>
                    <tr>
                        <td><b><?=htmlspecialchars($d['title'])?></b></td>
                        <td><?=htmlspecialchars($d['type'])?></td>
                        <td><a href="admin-regulations.php?delete_id=<?=$d['id']?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить?')">Удалить</a></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>