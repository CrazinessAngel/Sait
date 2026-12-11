<?php 
session_start();
include "db_conn.php";
include "php/func-product.php";
include "php/func-category.php";
include "php/func-confectioner.php";

$products = get_all_products($conn);
$categories = get_all_categories($conn);
$featured_products = $products ? array_slice($products, 0, 6) : 0;

$stmt_events = $conn->prepare("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 3");
$stmt_events->execute();
$upcoming_events = $stmt_events->fetchAll();

include 'header.php'; 
?>

<!-- Баннер -->
<div class="p-5 mb-5 rounded-3 shadow-sm text-white" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1578985545062-69928b1d9587?ixlib=rb-1.2.1&auto=format&fit=crop&w=1200&q=80') center/cover;">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">Лучшие кондитеры города</h1>
        <p class="col-md-8 fs-4">Закажите уникальный торт на любой праздник прямо на нашем портале.</p>
        <a href="#catalog" class="btn btn-warning btn-lg">Перейти в каталог</a>
    </div>
</div>

<!-- Категории -->
<h3 class="mb-4 text-center">Выберите категорию</h3>
<div class="row mb-5">
    <?php 
    $icons = ['🍰', '🍩', '🍪', '🍞', '🍮', '🌾', '🥣']; $i = 0;
    foreach ($categories as $category) { $icon = $icons[$i % count($icons)]; $i++; ?>
        <div class="col-6 col-md-3 mb-4">
            <a href="category.php?id=<?=$category['id']?>" class="category-tile">
                <span class="category-icon"><?=$icon?></span>
                <span class="category-title"><?=htmlspecialchars($category['name'])?></span>
            </a>
        </div>
    <?php } ?>
</div>

<!-- Товары -->
<div id="catalog" class="d-flex justify-content-between align-items-center mb-4">
    <h3>Хиты продаж</h3>
    <a href="catalog.php" class="btn btn-outline-dark">Смотреть весь каталог</a>
</div>

<div class="row">
    <?php if ($featured_products == 0) { ?>
        <div class="alert alert-warning w-100 text-center p-5">В базе пока нет товаров</div>
    <?php } else { foreach ($featured_products as $product) { ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="product-img-wrapper">
                    <?php if (!empty($product['photo'])) { ?><img src="uploads/covers/<?=$product['photo']?>" alt="<?=htmlspecialchars($product['name'])?>"><?php } else { ?><div class="product-img-placeholder"><span>🍰</span><small>Нет фото</small></div><?php } ?>
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?=htmlspecialchars($product['name'])?></h5>
                    <p class="card-text text-muted small mb-2">Кондитер: <?=htmlspecialchars($product['confectioner_name'])?></p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <b class="fs-4 text-success"><?=$product['price']?> ₽</b>
                        <a href="product.php?id=<?=$product['id']?>" class="btn btn-success">Купить</a>
                    </div>
                </div>
            </div>
        </div>
    <?php } } ?>
</div>

<?php if (count($upcoming_events) > 0) { ?>
<div class="mt-5 mb-4">
    <h3 class="mb-4">Скоро на портале</h3>
    <div class="row">
        <?php foreach ($upcoming_events as $ev) { ?>
            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-0 border-start border-4 border-warning h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?=htmlspecialchars($ev['name'])?></h5>
                        <p class="text-muted small mb-2">📅 <?=date('d.m.Y', strtotime($ev['event_date']))?></p>
                        <a href="events.php" class="btn btn-sm btn-outline-warning">Подробнее</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
<?php } ?>

<?php include 'footer.php'; ?>