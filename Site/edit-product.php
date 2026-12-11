<?php  
session_start();

# Проверка авторизации
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'confectioner') {
    header("Location: login.php?error=Доступ запрещен");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: my-products.php");
    exit;
}

$id = (int)$_GET['id'];

# Database Connection File
include "db_conn.php";
include "php/func-category.php";
include "php/func-confectioner.php";

$current_confectioner = get_confectioner_by_user($conn, $_SESSION['user_id']);
$categories = get_all_categories($conn);

# Получаем товар и проверяем, что он принадлежит этому кондитеру
$stmt = $conn->prepare("SELECT * FROM products WHERE id=? AND confectioner_id=?");
$stmt->execute([$id, $current_confectioner['id']]);
$product = $stmt->fetch();

if (!$product) {
    die("Товар не найден или у вас нет прав на его редактирование.");
}

$error = '';
$success = '';

# Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price       = (float)$_POST['price'];
    $weight      = (float)$_POST['weight'];
    $category_id = (int)$_POST['category_id'];
    
    if (empty($name) || $price <= 0 || $category_id == 0) {
        $error = "Заполните все обязательные поля!";
    } else {
        # Обработка нового фото (если загружено)
        $photo_name = $product['photo']; // По умолчанию оставляем старое
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                $new_photo = uniqid('product_') . '.' . $ext;
                if (move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/covers/' . $new_photo)) {
                    # Удаляем старое фото
                    if (!empty($product['photo']) && file_exists('uploads/covers/' . $product['photo'])) {
                        unlink('uploads/covers/' . $product['photo']);
                    }
                    $photo_name = $new_photo;
                }
            } else {
                $error = "Недопустимый формат фото.";
            }
        }

        if (empty($error)) {
            # Обновляем в БД (и сразу меняем статус на модерацию, если изменили текст/цену)
            $sql = "UPDATE products SET category_id=?, name=?, description=?, price=?, weight=?, photo=?, is_published=0 WHERE id=?";
            $stmt = $conn->prepare($sql);
            $res = $stmt->execute([$category_id, $name, $description, $price, $weight, $photo_name, $id]);

            if ($res) {
                $success = "Товар обновлен и отправлен на повторную модерацию.";
                # Обновляем локальные данные, чтобы показать в форме
                $product['name'] = $name;
                $product['description'] = $description;
                $product['price'] = $price;
                $product['weight'] = $weight;
                $product['category_id'] = $category_id;
                $product['photo'] = $photo_name;
            } else {
                $error = "Ошибка базы данных.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<title>Редактировать товар</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
	<div class="container mt-5 mb-5">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 rounded">
		  <div class="container-fluid">
		    <a class="navbar-brand" href="my-products.php">← Назад к товарам</a>
		  </div>
		</nav>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h2 class="mb-4">Редактирование: <?=htmlspecialchars($product['name'])?></h2>
                        
                        <?php if ($error) { ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php } ?>
                        <?php if ($success) { ?><div class="alert alert-success"><?=htmlspecialchars($success)?></div><?php } ?>

                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Название *</label>
                                <input type="text" class="form-control" name="name" value="<?=htmlspecialchars($product['name'])?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Цена (₽) *</label>
                                    <input type="number" step="0.01" class="form-control" name="price" value="<?=$product['price']?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Вес (г)</label>
                                    <input type="number" class="form-control" name="weight" value="<?=$product['weight']?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Категория *</label>
                                <select name="category_id" class="form-control" required>
                                    <?php foreach ($categories as $cat) { ?>
                                        <option value="<?=$cat['id']?>" <?=($product['category_id'] == $cat['id']) ? 'selected' : ''?>>
                                            <?=htmlspecialchars($cat['name'])?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Описание</label>
                                <textarea class="form-control" name="description" rows="4"><?=htmlspecialchars($product['description'])?></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Текущее фото:</label><br>
                                <?php if (!empty($product['photo'])) { ?>
                                    <img src="uploads/covers/<?=$product['photo']?>" width="150" class="rounded mb-2">
                                <?php } else { ?>
                                    <span class="text-muted">Нет фото</span>
                                <?php } ?>
                                <input type="file" class="form-control mt-2" name="photo" accept=".jpg, .jpeg, .png, .webp">
                                <small class="text-muted">Оставьте пустым, чтобы сохранить старое фото</small>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 fs-5">Сохранить изменения</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
	</div>
</body>
</html>