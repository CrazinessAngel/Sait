<?php 
session_start();
include "db_conn.php";

// Получаем ID категории из URL (если выбран фильтр)
$category_filter = isset($_GET['category_id']) ? (int)$_GET['category_id'] : 0;

// Получаем все категории для меню фильтров
$cat_stmt = $conn->query("SELECT * FROM categories ORDER BY name");
$categories = $cat_stmt->fetchAll();

// Формируем SQL-запрос с учетом фильтра
if ($category_filter > 0) {
    $sql = "SELECT p.*, c.name AS category_name, cf.full_name AS confectioner_name
            FROM products p
            JOIN categories c ON c.id = p.category_id
            JOIN confectioners cf ON cf.id = p.confectioner_id
            WHERE p.is_published = 1 AND p.category_id = ?
            ORDER BY p.id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$category_filter]);
} else {
    $sql = "SELECT p.*, c.name AS category_name, cf.full_name AS confectioner_name
            FROM products p
            JOIN categories c ON c.id = p.category_id
            JOIN confectioners cf ON cf.id = p.confectioner_id
            WHERE p.is_published = 1
            ORDER BY p.id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
}
$products = $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;

include 'header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    <h2>Весь каталог сладостей</h2>
    <form action="search.php" method="get" class="d-flex mt-2 mt-md-0" style="max-width: 300px;">
        <input type="text" name="key" class="form-control me-2" placeholder="Поиск...">
        <button type="submit" class="btn btn-primary">Найти</button>
    </form>
</div>

<div class="row">
    <!-- БОКОВАЯ ПАНЕЛЬ С РАЗДЕЛАМИ (КАТЕГОРИЯМИ) -->
    <div class="col-md-3 mb-4">
        <div class="list-group shadow-sm border-0 rounded-3">
            <a href="catalog.php" class="list-group-item list-group-item-action <?= ($category_filter === 0) ? 'active' : '' ?>">
                <i class="bi bi-grid-fill me-2"></i> Все категории
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="catalog.php?category_id=<?=$cat['id']?>" class="list-group-item list-group-item-action <?= ($category_filter === $cat['id']) ? 'active' : '' ?>">
                    <?=htmlspecialchars($cat['name'])?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- СЕТКА ТОВАРОВ -->
    <div class="col-md-9">
        <div class="row">
            <?php if ($products == 0) { ?>
                <div class="alert alert-warning w-100 text-center p-5 mx-2">
                    <h4>В этой категории пока нет товаров</h4>
                    <a href="catalog.php" class="btn btn-outline-dark mt-3">Сбросить фильтр</a>
                </div>
            <?php } else { ?>
                <?php foreach ($products as $product) { ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="product-img-wrapper">
                            <?php if (!empty($product['photo'])) { ?>
                                <img src="uploads/covers/<?=$product['photo']?>" alt="<?=htmlspecialchars($product['name'])?>">
                            <?php } else { ?>
                                <div class="product-img-placeholder"><span>🍰</span><small>Нет фото</small></div>
                            <?php } ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?=htmlspecialchars($product['name'])?></h5>
                            <p class="card-text text-muted small mb-2">
                                <b>Кондитер:</b> <?=htmlspecialchars($product['confectioner_name'])?><br>
                                <b>Категория:</b> <span class="badge bg-secondary"><?=htmlspecialchars($product['category_name'])?></span>
                            </p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <b class="fs-4 text-success"><?=$product['price']?> ₽</b>
                                <a href="product.php?id=<?=$product['id']?>" class="btn btn-success">Подробнее</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>