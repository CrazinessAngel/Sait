<?php 
session_start();
include "db_conn.php";
include "php/func-confectioner.php";

$confectioners = get_all_confectioners($conn);
include 'header.php';
?>

<h2 class="mb-4">Каталог кондитеров</h2>

<div class="row">
    <?php if ($confectioners == 0) { ?>
        <div class="alert alert-info text-center w-100 p-5"><h4>На портале пока нет кондитеров</h4></div>
    <?php } else { foreach ($confectioners as $conf) { ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0 text-center">
                <div class="card-body d-flex flex-column">
                    <h4 class="card-title"><?=htmlspecialchars($conf['full_name'])?></h4>
                    <p class="text-warning mb-2 fs-5">★ <?=$conf['rating']?></p>
                    <p class="text-muted small"><?=htmlspecialchars($conf['region'] ?? 'Регион не указан')?></p>
                    <p class="card-text mb-3"><?=htmlspecialchars(mb_substr($conf['description'] ?? 'Описание не добавлено.', 0, 80))?>...</p>
                    <div class="mt-auto"><a href="confectioner.php?id=<?=$conf['id']?>" class="btn btn-outline-primary w-100">Смотреть профиль</a></div>
                </div>
                <div class="card-footer bg-white border-0"><small class="text-muted">Заказов: <?=$conf['orders_count']?></small></div>
            </div>
        </div>
    <?php } } ?>
</div>

<?php include 'footer.php'; ?>