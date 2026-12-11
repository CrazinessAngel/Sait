<?php  
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'supplier') { header("Location: login.php?error=Доступ запрещен"); exit; }
include "db_conn.php"; include "php/func-category.php";

$stmt = $conn->prepare("SELECT * FROM suppliers WHERE user_id = ?"); $stmt->execute([$_SESSION['user_id']]); $current_supplier = $stmt->fetch();
if (!$current_supplier) die("Ошибка профиля.");

$categories = get_all_categories($conn); $error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = trim($_POST['name']); $description = trim($_POST['description']); $price = (float)$_POST['price']; $category_id = (int)$_POST['category_id'];
    if (empty($name) || $price <= 0) { $error = "Заполните поля."; } else {
        $photo_name = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) { $photo_name = uniqid('supplier_') . '.' . $ext; move_uploaded_file($_FILES['photo']['tmp_name'], 'uploads/covers/' . $photo_name); }
        }
        $stmt = $conn->prepare("INSERT INTO supplier_products (supplier_id, category_id, name, description, price, photo) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$current_supplier['id'], $category_id ?: null, $name, $description, $price, $photo_name])) $success = "Товар добавлен!";
    }
}
if (isset($_GET['delete_id'])) {
    $del_id = (int)$_GET['delete_id'];
    $p_stmt = $conn->prepare("SELECT photo FROM supplier_products WHERE id=? AND supplier_id=?"); $p_stmt->execute([$del_id, $current_supplier['id']]); $old = $p_stmt->fetchColumn();
    if (!empty($old) && file_exists("uploads/covers/" . $old)) unlink("uploads/covers/" . $old);
    $stmt = $conn->prepare("DELETE FROM supplier_products WHERE id=? AND supplier_id=?"); $stmt->execute([$del_id, $current_supplier['id']]);
    header("Location: my-supplier-products.php?success=Удалено"); exit;
}
$stmt = $conn->prepare("SELECT sp.*, c.name AS category_name FROM supplier_products sp LEFT JOIN categories c ON c.id = sp.category_id WHERE sp.supplier_id = ? ORDER BY sp.id DESC"); $stmt->execute([$current_supplier['id']]); $products = $stmt->fetchAll();
include 'header.php';
?>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-warning text-dark"><h5 class="mb-0">Добавить товар</h5></div>
            <div class="card-body">
                <?php if ($error) { ?><div class="alert alert-danger p-2"><?=htmlspecialchars($error)?></div><?php } ?>
                <?php if (isset($_GET['success'])) { ?><div class="alert alert-success p-2"><?=htmlspecialchars($_GET['success'])?></div><?php } ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3"><label class="form-label">Название *</label><input type="text" class="form-control" name="name" required></div>
                    <div class="mb-3"><label class="form-label">Цена (₽) *</label><input type="number" step="0.01" class="form-control" name="price" required></div>
                    <div class="mb-3"><label class="form-label">Категория</label><select name="category_id" class="form-control"><option value="0">Без категории</option><?php foreach ($categories as $cat) { ?><option value="<?=$cat['id']?>"><?=htmlspecialchars($cat['name'])?></option><?php } ?></select></div>
                    <div class="mb-3"><label class="form-label">Фото</label><input type="file" class="form-control" name="photo" accept=".jpg, .png, .webp"></div>
                    <div class="mb-3"><label class="form-label">Описание</label><textarea class="form-control" name="description" rows="2"></textarea></div>
                    <button type="submit" name="add_product" class="btn btn-warning w-100">Добавить</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <h3 class="mb-3">Мой каталог</h3>
        <?php if (count($products) == 0) { ?><div class="alert alert-info text-center p-4">Вы пока не добавили товары.</div><?php } else { ?>
            <div class="table-responsive bg-white shadow-sm rounded p-3">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light"><tr><th>Фото</th><th>Название</th><th>Цена</th><th>Действие</th></tr></thead>
                    <tbody>
                        <?php foreach ($products as $prod) { ?>
                        <tr>
                            <td><?php if (!empty($prod['photo'])) { ?><img src="uploads/covers/<?=$prod['photo']?>" width="50" height="50" style="object-fit: cover; border-radius: 5px;"><?php } else { ?><img src="img/empty.png" width="50" height="50" style="object-fit: cover; border-radius: 5px;"><?php } ?></td>
                            <td><b><?=htmlspecialchars($prod['name'])?></b></td>
                            <td><?=$prod['price']?> ₽</td>
                            <td>
                                <a href="edit-supplier-product.php?id=<?=$prod['id']?>" class="btn btn-sm btn-outline-primary">Ред.</a>
                                <a href="my-supplier-products.php?delete_id=<?=$prod['id']?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Удалить?');">Удал.</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>

<?php include 'footer.php'; ?>