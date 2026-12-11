<?php 
session_start();
include "db_conn.php";

$sql = "SELECT s.*, u.email, u.phone FROM suppliers s JOIN users u ON u.id = s.user_id ORDER BY s.company_name";
$stmt = $conn->prepare($sql); 
$stmt->execute();
$suppliers = $stmt->rowCount() > 0 ? $stmt->fetchAll() : 0;

include 'header.php';
?>

<h2 class="mb-4">Каталог поставщиков</h2>
<div class="row">
    <?php if ($suppliers == 0) { ?>
        <div class="alert alert-info text-center p-5 w-100"><h4>В базе пока нет поставщиков</h4></div>
    <?php } else { foreach ($suppliers as $sup) { ?>
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100 border-0">
                <!-- Шапка карточки -->
                <div class="card-header bg-white pt-3 pb-0 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center fw-bold fs-4 me-3" style="width: 50px; height: 50px;">
                            <?=mb_substr($sup['company_name'], 0, 1)?>
                        </div>
                        <h4 class="card-title mb-0">
                            <a href="supplier.php?id=<?=$sup['id']?>" class="text-decoration-none text-dark">
                                <?=htmlspecialchars($sup['company_name'])?>
                            </a>
                        </h4>
                    </div>
                    <div class="text-warning fw-bold">★ <?=number_format($sup['rating'], 1)?></div>
                </div>
                
                <div class="card-body">
                    <p class="card-text small text-muted mb-3">
                        <b>Регион:</b> <?=htmlspecialchars($sup['region'] ?? 'Не указан')?> | 
                        <b>Тел:</b> <?=htmlspecialchars($sup['phone'] ?? 'Не указан')?>
                    </p>
                    
                    <!-- Показываем 2 товара из прайс-листа -->
                    <h6 class="text-muted small mb-2">Популярные товары:</h6>
                    <?php 
                    $prod_stmt = $conn->prepare("SELECT sp.* FROM supplier_products sp WHERE sp.supplier_id = ? LIMIT 2");
                    $prod_stmt->execute([$sup['id']]);
                    $prods = $prod_stmt->fetchAll();
                    
                    if (count($prods) > 0) {
                        foreach ($prods as $p) { ?>
                            <div class="d-flex align-items-center mb-2 border-bottom pb-2">
                                <div style="width: 45px; height: 45px; border-radius: 8px; overflow: hidden; flex-shrink: 0;" class="me-3 bg-light">
                                    <?php if (!empty($p['photo'])) { ?>
                                        <img src="uploads/covers/<?=$p['photo']?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php } else { ?>
                                        <img src="img/empty.png" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php } ?>
                                </div>
                                <div class="small">
                                    <b><?=htmlspecialchars($p['name'])?></b><br>
                                    <span class="text-success"><?=$p['price']?> ₽</span>
                                </div>
                            </div>
                        <?php } 
                    } else { ?>
                        <p class="text-muted small">У поставщика пока нет товаров.</p>
                    <?php } ?>
                    
                    <a href="supplier.php?id=<?=$sup['id']?>" class="btn btn-outline-primary btn-sm w-100 mt-2">Перейти в профиль и прайс-лист</a>
                </div>
            </div>
        </div>
    <?php } } ?>
</div>

<?php include 'footer.php'; ?>