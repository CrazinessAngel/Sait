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

$confectioner = get_confectioner($conn, $id);

if ($confectioner == 0) {
	header("Location: index.php");
	exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!isset($_SESSION['user_id'])) {
        $error = "Войдите, чтобы оставить отзыв.";
    } else {
        $rating = (int)$_POST['rating'];
        $comment = trim($_POST['comment']);
        $user_id = $_SESSION['user_id'];

        $stmt = $conn->prepare("SELECT id FROM clients WHERE user_id = ?");
        $stmt->execute([$user_id]);
        $client = $stmt->fetch();
        
        $can_review = false;
        if ($client) {
            $check = $conn->prepare("SELECT id FROM orders WHERE client_id = ? AND confectioner_id = ? AND status = 'done'");
            $check->execute([$client['id'], $id]);
            if ($check->rowCount() > 0) $can_review = true;
        }

        if (!$can_review) {
            $error = "Оставлять отзывы могут только клиенты с выполненными заказами.";
        } elseif ($rating >= 1 && $rating <= 5) {
            try {
                $stmt_order = $conn->prepare("SELECT id FROM orders WHERE client_id = ? AND confectioner_id = ? AND status = 'done' ORDER BY id DESC LIMIT 1");
                $stmt_order->execute([$client['id'], $id]);
                $order_id = $stmt_order->fetchColumn();

                $stmt = $conn->prepare("INSERT INTO reviews (order_id, client_id, confectioner_id, rating, comment) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$order_id, $client['id'], $id, $rating, $comment]);
                $success = "Спасибо! Ваш отзыв опубликован.";
            } catch (PDOException $e) {
                $error = "Ошибка: " . $e->getMessage();
            }
        }
    }
}

$products = get_products_by_confectioner($conn, $id);
$reviews  = get_confectioner_reviews($conn, $id);
if (!is_array($reviews)) $reviews = [];

include 'header.php';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">

<h1 class="display-4 p-3 fs-3 mb-3"> 
    <a href="confectioners.php" class="text-decoration-none text-dark">← Назад к кондитерам</a>
</h1>

<?php if ($error) { ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php } ?>
<?php if ($success) { ?><div class="alert alert-success"><?=htmlspecialchars($success)?></div><?php } ?>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-4 shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3">
                    <!-- ВЫВОД АВАТАРКИ -->
                    <div class="me-4">
                        <?php if (!empty($confectioner['avatar'])) { ?>
                            <img src="uploads/covers/<?=$confectioner['avatar']?>" class="rounded-circle shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                        <?php } else { ?>
                            <div class="bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center fw-bold fs-1" style="width: 80px; height: 80px;">
                                <?=mb_substr($confectioner['full_name'], 0, 1)?>
                            </div>
                        <?php } ?>
                    </div>
                    
                    <div>
                        <h2 class="mb-1">
                            <?=htmlspecialchars($confectioner['full_name'])?>
                            <?php if ($confectioner['graduate_status'] === 'graduated') { ?>
                                <span class="badge bg-warning text-dark ms-2" style="font-size: 0.5em;">🎓 Выпускник</span>
                            <?php } ?>
                        </h2>
                        <div class="text-warning fw-bold fs-5">
                            <?php 
                            $rating = round($confectioner['rating']);
                            for ($i = 1; $i <= 5; $i++) echo ($i <= $rating) ? '★' : '☆';
                            ?>
                            <span class="text-muted fs-6 ms-2">(<?=number_format($confectioner['rating'], 1)?>)</span>
                        </div>
                    </div>
                </div>
                
                <p class="card-text">
                    <b>Регион:</b> <?=htmlspecialchars($confectioner['region'] ?? 'Не указан')?><br>
                    <?php if (!empty($confectioner['instagram'])) { ?>
                        <b>Instagram:</b> <a href="https://instagram.com/<?=ltrim(htmlspecialchars($confectioner['instagram']), '@')?>" target="_blank"><?=htmlspecialchars($confectioner['instagram'])?></a><br>
                    <?php } ?>
                    <b>О кондитере:</b><br>
                    <?=nl2br(htmlspecialchars($confectioner['description'] ?? 'Описание пока не добавлено.'))?>
                </p>
            </div>
        </div>

        <h4 class="mb-3">Витрина кондитера</h4>
        <?php if ($products == 0) { ?>
            <div class="alert alert-warning text-center p-4">У этого кондитера пока нет товаров.</div>
        <?php } else { ?>
            <div class="row">
                <?php foreach ($products as $product) { ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="product-img-wrapper" style="height: 180px;">
                            <?php if (!empty($product['photo'])) { ?>
                                <img src="uploads/covers/<?=$product['photo']?>" alt="<?=htmlspecialchars($product['name'])?>">
                            <?php } else { ?>
                                <div class="product-img-placeholder"><span>🍰</span><small>Нет фото</small></div>
                            <?php } ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-1"><?=htmlspecialchars($product['name'])?></h5>
                            <p class="card-text text-muted small mb-3">
                                <i><b>Категория:</b> <?=htmlspecialchars($product['category_name'])?></i>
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

        <hr class="my-5">
        <h4 class="mb-4">Отзывы клиентов</h4>
        
        <?php if (count($reviews) == 0) { ?>
            <div class="alert alert-secondary">У этого кондитера пока нет отзывов.</div>
        <?php } else { ?>
            <?php foreach ($reviews as $rev) { ?>
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 fw-bold">👤 <?=htmlspecialchars($rev['client_name'])?></h6>
                            <small class="text-muted"><?=date('d.m.Y', strtotime($rev['created_at']))?></small>
                        </div>
                        <div class="text-warning mb-2">
                            <?php for ($i=1; $i<=5; $i++) echo ($i <= $rev['rating']) ? '★' : '☆'; ?>
                        </div>
                        <p class="mb-0 text-muted"><?=nl2br(htmlspecialchars($rev['comment'] ?? 'Без текста'))?></p>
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
                            <textarea name="comment" class="form-control" rows="3" placeholder="Что вам понравилось? (Вкус, оформление...)"></textarea>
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
            <div class="card-header bg-white"><h5 class="mb-0">Контакты</h5></div>
            <div class="card-body">
                <ul class="list-unstyled mb-0">
                    <li class="mb-2"><span class="text-muted small">Email:</span> <b><?=htmlspecialchars($confectioner['email'] ?? 'Скрыт')?></b></li>
                    <li class="mb-2"><span class="text-muted small">Телефон:</span> <b><?=htmlspecialchars($confectioner['phone'] ?? 'Скрыт')?></b></li>
                    <li class="mb-2"><span class="text-muted small">Заказов выполнено:</span> <b><?=$confectioner['orders_count']?></b></li>
                    <li><span class="text-muted small">Клиентов:</span> <b><?=$confectioner['clients_count']?></b></li>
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