<?php  
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'supplier') {
    header("Location: login.php?error=Доступ запрещен");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: my-supplier-products.php");
    exit;
}

$id = (int)$_GET['id'];

include "db_conn.php";
include "php/func-category.php";

$stmt = $conn->prepare("SELECT * FROM suppliers WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$current_supplier = $stmt->fetch();

$categories = get_all_categories($conn);

$stmt = $conn->prepare("SELECT * FROM supplier_products WHERE id=? AND supplier_id=?");
$stmt->execute([$id, $current_supplier['id']]);
$product = $stmt->fetch();

if (!$product) {
    die("Товар не найден.");
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price       = (float)$_POST['price'];
    $category_id = (int)$_POST['category_id'];
    
    if (empty($name) || $price <= 0) {
        $error = "Заполните название и цену!";
    } else {
        $photo_name = $product['photo'];
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $new_photo = uniqid('supplier_') . '.' . $ext;
                if (move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/covers/' . $new_photo)) {
                    if (!empty($product['photo']) && file_exists('uploads/covers/' . $product['photo'])) {
                        unlink('uploads/covers/' . $product['photo']);
                    }
                    $photo_name = $new_photo;
                }
            }
        }

        $sql = "UPDATE supplier_products SET category_id=?, name=?, description=?, price=?, photo=? WHERE id=?";
        $stmt = $conn->prepare($sql);
        $res = $stmt->execute([$category_id ?: null, $name, $description, $price, $photo_name, $id]);

        if ($res) {
            $success = "Товар успешно обновлен!";
            $product['name'] = $name; $product['price'] = $price; $product['photo'] = $photo_name;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<title>Редактировать ингредиент</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
	<div class="container mt-5 mb-5">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 rounded">
		  <div class="container-fluid">
		    <a class="navbar-brand" href="my-supplier-products.php">← Назад к товарам</a>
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
                            <div class="mb-3">
                                <label class="form-label">Цена (₽) *</label>
                                <input type="number" step="0.01" class="form-control" name="price" value="<?=$product['price']?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Категория</label>
                                <select name="category_id" class="form-control">
                                    <option value="0">Без категории</option>
                                    <?php foreach ($categories as $cat) { ?>
                                        <option value="<?=$cat['id']?>" <?=($product['category_id'] == $cat['id']) ? 'selected' : ''?>>
                                            <?=htmlspecialchars($cat['name'])?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Описание</label>
                                <textarea class="form-control" name="description" rows="3"><?=htmlspecialchars($product['description'])?></textarea>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Текущее фото:</label><br>
                                <?php if (!empty($product['photo'])) { ?>
                                    <img src="uploads/covers/<?=$product['photo']?>" width="150" class="rounded mb-2">
                                <?php } else { ?>
                                    <span class="text-muted">Нет фото</span>
                                <?php } ?>
                                <input type="file" class="form-control mt-2" name="photo" accept=".jpg, .jpeg, .png, .webp">
                            </div>
                            <button type="submit" class="btn btn-warning w-100 fs-5">Сохранить изменения</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
	</div>
</body>
</html>