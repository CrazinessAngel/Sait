<?php 
session_start();

if (!isset($_GET['id'])) {
	header("Location: index.php");
	exit;
}

$id = (int)$_GET['id'];
include "db_conn.php";
include "php/func-product.php";
include "php/func-category.php";
include "php/func-confectioner.php";

$current_category = get_category($conn, $id);

if ($current_category == 0) {
	header("Location: index.php");
	exit;
}

$products      = get_products_by_category($conn, $id);
$categories    = get_all_categories($conn);
$confectioners = get_all_confectioners($conn);

include 'header.php';
?>

<h1 class="display-4 p-3 fs-3 mb-3"> 
    <a href="catalog.php" class="text-decoration-none text-dark">← Назад в каталог</a> 
    <span class="text-muted">|</span> <?=htmlspecialchars($current_category['name'])?>
</h1>

<div class="row">
    <div class="col-md-9">
        <?php if ($products == 0) { ?>
            <div class="alert alert-warning text-center p-5 w-100" role="alert">
                <img src="img/empty.png" width="100"><br>
                В этой категории пока нет товаров
            </div>
        <?php } else { ?>
            <div class="row">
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
                                <i><b>Кондитер:</b> <?=htmlspecialchars($product['confectioner_name'])?></i>
                            </p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <b class="fs-5 text-success"><?=$product['price']?> ₽</b>
                                <a href="product.php?id=<?=$product['id']?>" class="btn btn-success btn-sm">Подробнее</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        <?php } ?>
    </div>

    <!-- Сайдбар -->
    <div class="col-md-3">
        <div class="list-group shadow-sm mb-4">
            <a href="#" class="list-group-item list-group-item-action active">Категории</a>
            <?php foreach ($categories as $category ) {?>
               <a href="category.php?id=<?=$category['id']?>" class="list-group-item list-group-item-action <?=($category['id'] == $current_category['id']) ? 'list-group-item-primary' : ''?>">
                  <?=htmlspecialchars($category['name'])?>
               </a>
            <?php } ?>
        </div>

        <div class="list-group shadow-sm">
            <a href="#" class="list-group-item list-group-item-action active">Кондитеры</a>
            <?php foreach ($confectioners as $conf ) {?>
               <a href="confectioner.php?id=<?=$conf['id']?>" class="list-group-item list-group-item-action">
                  <?=htmlspecialchars($conf['full_name'])?>
               </a>
            <?php } ?>
        </div>
    </div>
</div>

</div> <!-- Закрываем container -->
</body>
</html>