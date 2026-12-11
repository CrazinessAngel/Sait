<?php 
session_start();
include "db_conn.php";

if (!isset($_GET['id'])) {
    header("Location: suppliers.php");
    exit;
}

$id = (int)$_GET['id'];
$success = '';
$error = '';

// ОБРАБОТКА ЗАКАЗА
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_product'])) {
    if (!isset($_SESSION['user_id'])) {
        $error = "Пожалуйста, войдите в систему, чтобы сделать заказ.";
    } else {
        $product_id = (int)$_POST['product_id'];
        $supplier_id = (int)$_POST['supplier_id'];
        $quantity = (int)$_POST['quantity'];
        $request_date = date('Y-m-d');

        $confectioner_id = NULL; 
        if ($_SESSION['user_role'] === 'confectioner') {
            $stmt = $conn->prepare("SELECT id FROM confectioners WHERE user_id = ?");
            $stmt->execute([$_SESSION['user_id']]);
            $conf = $stmt->fetch();
            if ($conf) $confectioner_id = $conf['id'];
        }

        if ($quantity > 0) {
            try {
                $conn->beginTransaction();
                $sql = "INSERT INTO supplier_requests (confectioner_id, supplier_id, request_date, status) VALUES (?, ?, ?, 'new')";
                $stmt = $conn->prepare($sql);
                $stmt->execute([$confectioner_id, $supplier_id, $request_date]);
                $request_id = $conn->lastInsertId();

                $p_stmt = $conn->prepare("SELECT price FROM supplier_products WHERE id = ?");
                $p_stmt->execute([$product_id]);
                $prod_price = $p_stmt->fetchColumn();

                $sql_item = "INSERT INTO supplier_request_items (request_id, supplier_product_id, quantity, price) VALUES (?, ?, ?, ?)";
                $stmt_item = $conn->prepare($sql_item);
                $stmt_item->execute([$request_id, $product_id, $quantity, $prod_price]);

                $conn->commit();
                $success = "Заявка успешно отправлена поставщику!";
            } catch (Exception $e) {
                $conn->rollBack();
                $error = "Ошибка при создании заявки: " . $e->getMessage();
            }
        }
    }
}

// ОБРАБОТКА ОТЗЫВА
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!isset($_SESSION['user_id'])) {
        $error = "Войдите, чтобы оставить отзыв.";
    } else {
        $rating = (int)$_POST['rating'];
        $comment = trim($_POST['comment']);
        $user_id = $_SESSION['user_id'];

        if ($rating >= 1 && $rating <= 5) {
            try {
                $stmt = $conn->prepare("INSERT INTO supplier_reviews (supplier_id, user_id, rating, comment) VALUES (?, ?, ?, ?)");
                $stmt->execute([$id, $user_id, $rating, $comment]);
                $success = "Спасибо! Ваш отзыв опубликован.";
                
                $stmt_avg = $conn->prepare("SELECT AVG(rating) FROM supplier_reviews WHERE supplier_id = ?");
                $stmt_avg->execute([$id]);
                $avg = $stmt_avg->fetchColumn() ?: 0;
                
                $stmt_upd = $conn->prepare("UPDATE suppliers SET rating = ? WHERE id = ?");
                $stmt_upd->execute([$avg, $id]);
            } catch (PDOException $e) {
                $error = "Ошибка: " . $e->getMessage();
            }
        } else {
            $error = "Оценка должна быть от 1 до 5.";
        }
    }
}

// Получаем данные поставщика
$stmt = $conn->prepare("SELECT s.*, u.email, u.phone FROM suppliers s JOIN users u ON u.id = s.user_id WHERE s.id = ?");
$stmt->execute([$id]);
$supplier = $stmt->fetch();

if (!$supplier) {
    include 'header.php';
    echo '<div class="alert alert-danger text-center p-5 mt-4"><h3>Поставщик не найден</h3><a href="suppliers.php" class="btn btn-primary mt-3">Назад</a></div></div></body></html>';
    exit;
}

// Получаем товары
$stmt_prod = $conn->prepare("SELECT * FROM supplier_products WHERE supplier_id = ? ORDER BY id DESC");
$stmt_prod->execute([$id]);
$products = $stmt_prod->fetchAll();

// Получаем отзывы
$stmt_rev = $conn->prepare("SELECT sr.*, u.login AS user_name FROM supplier_reviews sr JOIN users u ON u.id = sr.user_id WHERE sr.supplier_id = ? ORDER BY sr.id DESC");
$stmt_rev->execute([$id]);
$reviews = $stmt_rev->fetchAll();

include 'header.php';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">

<h1 class="display-4 p-3 fs-3 mb-3"> 
    <a href="suppliers.php" class="text-decoration-none text-dark">← Назад к поставщикам</a>
</h1>

<?php if ($error) { ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php } ?>
<?php if ($success) { ?><div class="alert alert-success"><?=htmlspecialchars($success)?></div><?php } ?>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center fw-bold fs-1 me-4" style="width: 80px; height: 80px;">
                        <?=mb_substr($supplier['company_name'], 0, 1)?>
                    </div>
                    <div>
                        <h2 class="mb-1"><?=htmlspecialchars($supplier['company_name'])?></h2>
                        <div class="text-warning fw-bold fs-5">
                            <?php 
                            $rating = round($supplier['rating']);
                            for ($i = 1; $i <= 5; $i++) echo ($i <= $rating) ? '★' : '☆';
                            ?>
                            <span class="text-muted fs-6 ms-2">(<?=number_format($supplier['rating'], 1)?>)</span>
                        </div>
                    </div>
                </div>
                <p class="card-text text-muted mt-3">Поставщик ингредиентов и оборудования.</p>
            </div>
        </div>

        <h4 class="mb-3">Прайс-лист</h4>
        <?php if (count($products) == 0) { ?>
            <div class="alert alert-info">У поставщика пока нет товаров.</div>
        <?php } else { ?>
            <div class="row">
                <?php foreach ($products as $p) { ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="product-img-wrapper" style="height: 180px;">
                            <?php if (!empty($p['photo'])) { ?>
                                <img src="uploads/covers/<?=$p['photo']?>" alt="<?=htmlspecialchars($p['name'])?>">
                            <?php } else { ?>
                                <div class="product-img-placeholder"><span>📦</span><small>Нет фото</small></div>
                            <?php } ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-1"><?=htmlspecialchars($p['name'])?></h5>
                            <p class="card-text text-muted small mb-3"><?=htmlspecialchars(mb_substr($p['description'], 0, 50))?>...</p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                <b class="fs-5 text-success"><?=$p['price']?> ₽</b>
                                <?php if (isset($_SESSION['user_role']) && in_array($_SESSION['user_role'], ['client', 'confectioner'])) { ?>
                                    <form method="POST" action="supplier.php?id=<?=$supplier['id']?>" class="d-flex">
                                        <input type="hidden" name="product_id" value="<?=$p['id']?>">
                                        <input type="hidden" name="supplier_id" value="<?=$supplier['id']?>">
                                        <input type="number" name="quantity" value="1" min="1" class="form-control form-control-sm me-1" style="width: 60px;">
                                        <button type="submit" name="request_product" class="btn btn-success btn-sm">Заказать</button>
                                    </form>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        <?php } ?>

        <hr class="my-5">
        <h4 class="mb-4">Отзывы о поставщике</h4>
        
        <?php if (count($reviews) == 0) { ?>
            <div class="alert alert-secondary">Пока нет отзывов. Станьте первым!</div>
        <?php } else { ?>
            <?php foreach ($reviews as $rev) { ?>
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 fw-bold">👤 <?=htmlspecialchars($rev['user_name'])?></h6>
                            <small class="text-muted"><?=date('d.m.Y', strtotime($rev['created_at']))?></small>
                        </div>
                        <div class="text-warning mb-2">
                            <?php for ($i=1; $i<=5; $i++) echo ($i <= $rev['rating']) ? '★' : '☆'; ?>
                        </div>
                        <p class="mb-0 text-muted"><?=nl2br(htmlspecialchars($rev['comment']))?></p>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>

        <div class="card shadow-sm border-0 mt-4 mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Оставить свой отзыв</h5>
            </div>
            <div class="card-body">
                <?php if (isset($_SESSION['user_id'])) { ?>
                    <form method="POST" id="reviewForm">
                        <div class="mb-3">
                            <label class="form-label">Ваша оценка:</label>
                            <div class="star-rating" style="font-size: 2rem; cursor: pointer; color: #ffc107;">
                                <i class="bi bi-star" data-value="1"></i>
                                <i class="bi bi-star" data-value="2"></i>
                                <i class="bi bi-star" data-value="3"></i>
                                <i class="bi bi-star" data-value="4"></i>
                                <i class="bi bi-star" data-value="5"></i>
                            </div>
                            <input type="hidden" name="rating" id="ratingValue" value="0" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Комментарий:</label>
                            <!-- ИСПРАВЛЕННЫЙ ПЛЕЙСХОЛДЕР -->
                            <textarea name="comment" class="form-control" rows="3" placeholder="Напишите о качестве товаров, сроках доставки или работе поставщика..."></textarea>
                        </div>
                        <button type="submit" name="submit_review" class="btn btn-primary">Отправить отзыв</button>
                    </form>
                <?php } else { ?>
                    <div class="alert alert-info mb-0">Пожалуйста, <a href="login.php">войдите</a>, чтобы оставить отзыв.</div>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white"><h5 class="mb-0">Реквизиты</h5></div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><span class="text-muted small">ИНН:</span> <b><?=htmlspecialchars($supplier['inn'] ?? 'Не указан')?></b></li>
                    <li class="mb-2"><span class="text-muted small">Регион:</span> <b><?=htmlspecialchars($supplier['region'] ?? 'Не указан')?></b></li>
                    <li class="mb-2"><span class="text-muted small">Адрес:</span> <b><?=htmlspecialchars($supplier['address'] ?? 'Не указан')?></b></li>
                    <li class="mb-2"><span class="text-muted small">Тел:</span> <b><?=htmlspecialchars($supplier['phone'] ?? 'Не указан')?></b></li>
                    <li><span class="text-muted small">Email:</span> <b><?=htmlspecialchars($supplier['email'])?></b></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const stars = document.querySelectorAll('.star-rating .bi');
    const ratingInput = document.getElementById('ratingValue');
    
    if (stars.length > 0) {
        stars.forEach(star => {
            star.addEventListener('mouseover', function() {
                const value = this.getAttribute('data-value');
                stars.forEach(s => {
                    if (s.getAttribute('data-value') <= value) {
                        s.classList.remove('bi-star'); s.classList.add('bi-star-fill');
                    } else {
                        s.classList.remove('bi-star-fill'); s.classList.add('bi-star');
                    }
                });
            });
            star.addEventListener('mouseout', function() {
                const currentValue = ratingInput.value;
                stars.forEach(s => {
                    if (s.getAttribute('data-value') <= currentValue) {
                        s.classList.remove('bi-star'); s.classList.add('bi-star-fill');
                    } else {
                        s.classList.remove('bi-star-fill'); s.classList.add('bi-star');
                    }
                });
            });
            star.addEventListener('click', function() {
                const value = this.getAttribute('data-value');
                ratingInput.value = value;
                stars.forEach(s => {
                    if (s.getAttribute('data-value') <= value) {
                        s.classList.remove('bi-star'); s.classList.add('bi-star-fill');
                    } else {
                        s.classList.remove('bi-star-fill'); s.classList.add('bi-star');
                    }
                });
            });
        });
    }
});
</script>

</div> <!-- Закрываем container -->
</body>
</html>