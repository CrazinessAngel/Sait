<?php  
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
include "db_conn.php";

$user_id = $_SESSION['user_id']; $role = $_SESSION['user_role']; $error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $phone = trim($_POST['phone']);
        $avatar_name = $_POST['current_avatar'] ?? null;
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $new_avatar = uniqid('avatar_') . '.' . $ext;
                if (move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/covers/' . $new_avatar)) {
                    if (!empty($avatar_name) && file_exists('uploads/covers/' . $avatar_name)) unlink('uploads/covers/' . $avatar_name);
                    $avatar_name = $new_avatar;
                }
            }
        }
        $stmt = $conn->prepare("UPDATE users SET phone = ?, avatar = ? WHERE id = ?"); $stmt->execute([$phone, $avatar_name, $user_id]);

        if ($role === 'client') {
            $stmt = $conn->prepare("UPDATE clients SET full_name=?, address=?, gender=? WHERE user_id=?");
            $stmt->execute([trim($_POST['full_name']), trim($_POST['address']), $_POST['gender'] ?: null, $user_id]);
        } elseif ($role === 'confectioner') {
            $stmt = $conn->prepare("UPDATE confectioners SET full_name=?, description=?, region=?, gender=?, instagram=? WHERE user_id=?");
            $stmt->execute([trim($_POST['full_name']), trim($_POST['description']), trim($_POST['region']), $_POST['gender'] ?: null, trim($_POST['instagram']), $user_id]);
        } elseif ($role === 'supplier') {
            $stmt = $conn->prepare("UPDATE suppliers SET company_name=?, inn=?, address=?, region=?, website=? WHERE user_id=?");
            $stmt->execute([trim($_POST['company_name']), trim($_POST['inn']), trim($_POST['address']), trim($_POST['region']), trim($_POST['website']), $user_id]);
        }
        $success = "Профиль обновлен!";
    } catch (PDOException $e) { $error = "Ошибка: " . $e->getMessage(); }
}

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?"); $stmt->execute([$user_id]); $user = $stmt->fetch();
$avatar = $user['avatar']; $profile = [];

if ($role === 'client') { $stmt = $conn->prepare("SELECT * FROM clients WHERE user_id = ?"); $stmt->execute([$user_id]); $profile = $stmt->fetch(); } 
elseif ($role === 'confectioner') { $stmt = $conn->prepare("SELECT * FROM confectioners WHERE user_id = ?"); $stmt->execute([$user_id]); $profile = $stmt->fetch(); } 
elseif ($role === 'supplier') { $stmt = $conn->prepare("SELECT * FROM suppliers WHERE user_id = ?"); $stmt->execute([$user_id]); $profile = $stmt->fetch(); }

include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2 class="mb-4">Настройки профиля</h2>
                <?php if ($error) { ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php } ?>
                <?php if ($success) { ?><div class="alert alert-success"><?=htmlspecialchars($success)?></div><?php } ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="d-flex align-items-center mb-4">
                        <div class="me-4">
                            <?php if (!empty($avatar)) { ?><img src="uploads/covers/<?=$avatar?>" class="rounded-circle shadow-sm" style="width: 100px; height: 100px; object-fit: cover;"><?php } else { ?><div class="bg-secondary rounded-circle d-flex align-items-center justify-content-center text-white shadow-sm" style="width: 100px; height: 100px; font-size: 40px;">👤</div><?php } ?>
                        </div>
                        <div class="flex-grow-1">
                            <label class="form-label fw-bold">Фото профиля</label>
                            <input type="file" class="form-control" name="avatar" accept=".jpg, .jpeg, .png, .webp">
                            <input type="hidden" name="current_avatar" value="<?=htmlspecialchars($avatar ?? '')?>">
                        </div>
                    </div>
                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-6"><label class="form-label">Логин (нельзя изменить)</label><input type="text" class="form-control bg-light" value="<?=htmlspecialchars($user['login'])?>" disabled></div>
                        <div class="col-md-6"><label class="form-label">Email (нельзя изменить)</label><input type="email" class="form-control bg-light" value="<?=htmlspecialchars($user['email'])?>" disabled></div>
                    </div>
                    <div class="mb-3"><label class="form-label">Контактный телефон</label><input type="text" class="form-control" name="phone" value="<?=htmlspecialchars($user['phone'] ?? '')?>"></div>
                    <hr>
                    <h5 class="mb-3 text-primary">Данные профиля (<?=$role?>)</h5>

                    <?php if ($role === 'client') { ?>
                        <div class="mb-3"><label class="form-label">ФИО</label><input type="text" class="form-control" name="full_name" value="<?=htmlspecialchars($profile['full_name'] ?? '')?>" required></div>
                        <div class="row mb-3">
                            <div class="col-md-6"><label class="form-label">Пол</label><select name="gender" class="form-select"><option value="">Не указан</option><option value="m" <?=($profile['gender'] ?? '') === 'm' ? 'selected' : ''?>>Мужской</option><option value="f" <?=($profile['gender'] ?? '') === 'f' ? 'selected' : ''?>>Женский</option></select></div>
                            <div class="col-md-6"><label class="form-label">Адрес</label><input type="text" class="form-control" name="address" value="<?=htmlspecialchars($profile['address'] ?? '')?>"></div>
                        </div>
                    <?php } ?>

                    <?php if ($role === 'confectioner') { ?>
                        <div class="row mb-3">
                            <div class="col-md-6"><label class="form-label">Имя или Название</label><input type="text" class="form-control" name="full_name" value="<?=htmlspecialchars($profile['full_name'] ?? '')?>" required></div>
                            <div class="col-md-6"><label class="form-label">Пол</label><select name="gender" class="form-select"><option value="">Не указан</option><option value="m" <?=($profile['gender'] ?? '') === 'm' ? 'selected' : ''?>>Мужской</option><option value="f" <?=($profile['gender'] ?? '') === 'f' ? 'selected' : ''?>>Женский</option></select></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6"><label class="form-label">Регион</label><input type="text" class="form-control" name="region" value="<?=htmlspecialchars($profile['region'] ?? '')?>"></div>
                            <div class="col-md-6"><label class="form-label">Instagram</label><input type="text" class="form-control" name="instagram" value="<?=htmlspecialchars($profile['instagram'] ?? '')?>"></div>
                        </div>
                        <div class="mb-3"><label class="form-label">О себе</label><textarea class="form-control" name="description" rows="4"><?=htmlspecialchars($profile['description'] ?? '')?></textarea></div>
                    <?php } ?>

                    <?php if ($role === 'supplier') { ?>
                        <div class="mb-3"><label class="form-label">Название компании</label><input type="text" class="form-control" name="company_name" value="<?=htmlspecialchars($profile['company_name'] ?? '')?>" required></div>
                        <div class="row mb-3">
                            <div class="col-md-6"><label class="form-label">ИНН</label><input type="text" class="form-control" name="inn" value="<?=htmlspecialchars($profile['inn'] ?? '')?>"></div>
                            <div class="col-md-6"><label class="form-label">Сайт</label><input type="url" class="form-control" name="website" value="<?=htmlspecialchars($profile['website'] ?? '')?>"></div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6"><label class="form-label">Регион</label><input type="text" class="form-control" name="region" value="<?=htmlspecialchars($profile['region'] ?? '')?>"></div>
                            <div class="col-md-6"><label class="form-label">Адрес</label><input type="text" class="form-control" name="address" value="<?=htmlspecialchars($profile['address'] ?? '')?>"></div>
                        </div>
                    <?php } ?>
                    <button type="submit" class="btn btn-primary w-100 fs-5 mt-4">Сохранить изменения</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>