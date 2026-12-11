<?php  
session_start();

# Проверка авторизации
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'confectioner') {
    header("Location: login.php?error=Только кондитеры могут добавлять товары");
    exit;
}

# Database Connection File
include "db_conn.php";
include "php/func-category.php";
include "php/func-confectioner.php";

# Получаем профиль текущего кондитера (чтобы знать его ID в таблице confectioners)
$current_confectioner = get_confectioner_by_user($conn, $_SESSION['user_id']);

if ($current_confectioner == 0) {
    die("Ошибка: Профиль кондитера не найден. Обратитесь к администратору.");
}

$categories = get_all_categories($conn);
$error = '';
$success = '';

# Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price       = (float)$_POST['price'];
    $weight      = (float)$_POST['weight'];
    $category_id = (int)$_POST['category_id'];
    
    # Валидация
    if (empty($name) || $price <= 0 || $category_id == 0) {
        $error = "Заполните все обязательные поля!";
    } else {
        # Обработка загрузки фото
        $photo_name = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['jpg', 'jpeg', 'png', 'webp'];
            $filename = $_FILES['photo']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (in_array($ext, $allowed)) {
                # Генерируем уникальное имя
                $photo_name = uniqid('product_') . '.' . $ext;
                $upload_path = 'uploads/covers/' . $photo_name;
                
                # Создаем папку если ее нет
                if (!is_dir('uploads/covers/')) {
                    mkdir('uploads/covers/', 0777, true);
                }
                
                if (!move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                    $error = "Ошибка при сохранении фото на сервер.";
                }
            } else {
                $error = "Недопустимый формат фото. Разрешены: jpg, jpeg, png, webp.";
            }
        }

        # Сохраняем в БД, если нет ошибок
        if (empty($error)) {
            $sql = "INSERT INTO products (confectioner_id, category_id, name, description, price, weight, photo, is_published) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, 0)"; 
            # is_published = 0 (по умолчанию, требует модерации админом)
            
            $stmt = $conn->prepare($sql);
            $res  = $stmt->execute([$current_confectioner['id'], $category_id, $name, $description, $price, $weight, $photo_name]);

            if ($res) {
                $success = "Товар успешно добавлен! Он появится в каталоге после проверки администратором.";
                # Очищаем поля формы
                $name = $description = ''; $price = $weight = 0; $category_id = 0;
            } else {
                $error = "Ошибка базы данных при добавлении товара.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Добавить товар - Кондитерский Портал</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
	<div class="container mt-5 mb-5">
        <!-- Навигация -->
		<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 rounded">
		  <div class="container-fluid">
		    <a class="navbar-brand" href="dashboard.php">← Назад в кабинет</a>
		    <div class="collapse navbar-collapse" id="navbarSupportedContent">
		      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
		        <li class="nav-item">
		          	<a class="nav-link text-danger" href="logout.php">Выйти</a>
		        </li>
		      </ul>
		    </div>
		  </div>
		</nav>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="card-title text-center mb-4">Добавление нового товара</h2>
                        
                        <?php if ($error) { ?>
                            <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
                        <?php } ?>
                        <?php if ($success) { ?>
                            <div class="alert alert-success"><?=htmlspecialchars($success)?></div>
                        <?php } ?>

                        <!-- enctype="multipart/form-data" ОБЯЗАТЕЛЕН для загрузки файлов -->
                        <form method="POST" action="add-product.php" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label">Название товара *</label>
                                <input type="text" class="form-control" name="name" value="<?=htmlspecialchars($name ?? '')?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Цена (₽) *</label>
                                    <input type="number" step="0.01" class="form-control" name="price" value="<?=htmlspecialchars($price ?? '')?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Вес (граммы)</label>
                                    <input type="number" step="1" class="form-control" name="weight" value="<?=htmlspecialchars($weight ?? '')?>">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Категория *</label>
                                <select name="category_id" class="form-control" required>
                                    <option value="0">Выберите категорию</option>
                                    <?php foreach ($categories as $cat) { ?>
                                        <option value="<?=$cat['id']?>" <?=($category_id == $cat['id']) ? 'selected' : ''?>>
                                            <?=htmlspecialchars($cat['name'])?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Описание товара</label>
                                <textarea class="form-control" name="description" rows="4"><?=htmlspecialchars($description ?? '')?></textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Фотография товара (jpg, png)</label>
                                <input type="file" class="form-control" name="photo" accept=".jpg, .jpeg, .png, .webp">
                            </div>

                            <button type="submit" class="btn btn-success w-100 fs-5">Добавить товар</button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
	</div>
</body>
</html>