<?php  
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') { header("Location: login.php?error=Доступ запрещен"); exit; }
include "db_conn.php";

if (isset($_GET['publish_id'])) { $id = (int)$_GET['publish_id']; $stmt = $conn->prepare("UPDATE products SET is_published = 1 WHERE id = ?"); $stmt->execute([$id]); header("Location: admin-products.php?success=Опубликован"); exit; }
if (isset($_GET['unpublish_id'])) { $id = (int)$_GET['unpublish_id']; $stmt = $conn->prepare("UPDATE products SET is_published = 0 WHERE id = ?"); $stmt->execute([$id]); header("Location: admin-products.php?success=Снят"); exit; }

$sql = "SELECT p.*, c.name AS category_name, cf.full_name AS confectioner_name FROM products p JOIN categories c ON c.id = p.category_id JOIN confectioners cf ON cf.id = p.confectioner_id ORDER BY p.is_published ASC, p.id DESC"; 
$stmt = $conn->prepare($sql); $stmt->execute(); $products = $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;

include 'header.php';
?>

<h2 class="mb-4">Модерация товаров</h2>
<?php if (isset($_GET['success'])) { ?><div class="alert alert-success"><?=htmlspecialchars($_GET['success'])?></div><?php } ?>

<?php if ($products == 0) { ?>
    <div class="alert alert-info text-center p-5"><h4>В базе пока нет товаров</h4></div>
<?php } else { ?>
    <div class="table-responsive bg-white shadow-sm rounded p-3">
        <table class="table table-hover align-middle">
            <thead class="table-light"><tr><th>Фото</th><th>Название</th><th>Кондитер</th><th>Цена</th><th>Статус</th><th>Действие</th></tr></thead>
            <tbody>
                <?php foreach ($products as $product) { ?>
                <tr>
                    <td><?php if (!empty($product['photo'])) { ?><img src="uploads/covers/<?=$product['photo']?>" width="60" height="60" style="object-fit: cover; border-radius: 5px;"><?php } else { ?><img src="img/empty.png" width="60" height="60" style="object-fit: cover; border-radius: 5px;"><?php } ?></td>
                    <td><b><?=htmlspecialchars($product['name'])?></b><br><small class="text-muted"><?=htmlspecialchars($product['category_name'])?></small></td>
                    <td><?=htmlspecialchars($product['confectioner_name'])?></td>
                    <td><?=$product['price']?> ₽</td>
                    <td><?php if ($product['is_published'] == 1) { ?><span class="badge bg-success">Опубликован</span><?php } else { ?><span class="badge bg-warning text-dark">На модерации</span><?php } ?></td>
                    <td><?php if ($product['is_published'] == 0) { ?><a href="admin-products.php?publish_id=<?=$product['id']?>" class="btn btn-sm btn-success">Опубликовать</a><?php } else { ?><a href="admin-products.php?unpublish_id=<?=$product['id']?>" class="btn btn-sm btn-outline-danger">Скрыть</a><?php } ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
<?php } ?>

<?php include 'footer.php'; ?>