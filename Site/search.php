<?php 
session_start();
if (!isset($_GET['key']) || empty(trim($_GET['key']))) { header("Location: catalog.php"); exit; }
$key = htmlspecialchars(trim($_GET['key']));
include "db_conn.php"; include "php/func-product.php";
$products = search_products($conn, $key);
include 'header.php';
?>

<h4 class="mb-4">Результаты поиска: <b><?=$key?></b></h4>
<div class="row">
    <?php if ($products == 0) { ?>
        <div class="alert alert-warning text-center p-5 w-100">По запросу ничего не найдено.</div>
    <?php } else { foreach ($products as $product) { ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="product-img-wrapper">
                    <?php if (!empty($product['photo'])) { ?><img src="uploads/covers/<?=$product['photo']?>" alt="<?=htmlspecialchars($product['name'])?>"><?php } else { ?><div class="product-img-placeholder"><span>🍰</span><small>Нет фото</small></div><?php } ?>
                </div>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?=htmlspecialchars($product['name'])?></h5>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <b class="fs-5 text-success"><?=$product['price']?> ₽</b>
                        <a href="product.php?id=<?=$product['id']?>" class="btn btn-success btn-sm">Подробнее</a>
                    </div>
                </div>
            </div>
        </div>
    <?php } } ?>
</div>

<?php include 'footer.php'; ?>