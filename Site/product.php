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

$product = get_product($conn, $id);
if ($product == 0) {
	header("Location: index.php");
	exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_now'])) {
    if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'client') {
        $error = "Только клиенты могут оформлять заказы.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM clients WHERE user_id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $client = $stmt->fetch();

        if ($client) {
            $client_id = $client['id'];
            $quantity = (int)$_POST['quantity'];
            if ($quantity < 1) $quantity = 1;
            $total_sum = $product['price'] * $quantity;
            $order_date = date('Y-m-d');

            try {
                $conn->beginTransaction();
                $sql_order = "INSERT INTO orders (client_id, confectioner_id, order_date, total_sum, status) VALUES (?, ?, ?, ?, 'new')";
                $stmt_order = $conn->prepare($sql_order);
                $stmt_order->execute([$client_id, $product['confectioner_id'], $order_date, $total_sum]);
                $order_id = $conn->lastInsertId();

                $sql_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
                $stmt_item = $conn->prepare($sql_item);
                $stmt_item->execute([$order_id, $product['id'], $quantity, $product['price']]);

                $sql_cb = "INSERT IGNORE INTO client_base (client_id, confectioner_id) VALUES (?, ?)";
                $stmt_cb = $conn->prepare($sql_cb);
                $stmt_cb->execute([$client_id, $product['confectioner_id']]);

                $conn->commit();
                $success = "Заказ успешно оформлен!";
            } catch (Exception $e) {
                $conn->rollBack();
                $error = "Ошибка: " . $e->getMessage();
            }
        }
    }
}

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
            $check = $conn->prepare("SELECT o.id FROM orders o JOIN order_items oi ON oi.order_id = o.id WHERE o.client_id = ? AND oi.product_id = ? AND o.status = 'done'");
            $check->execute([$client['id'], $id]);
            if ($check->rowCount() > 0) $can_review = true;
        }

        if (!$can_review) {
            $error = "Оставлять отзывы могут только клиенты, которые заказывали этот товар.";
        } elseif ($rating >= 1 && $rating <= 5) {
            try {
                $stmt_order = $conn->prepare("SELECT o.id FROM orders o JOIN order_items oi ON oi.order_id = o.id WHERE o.client_id = ? AND oi.product_id = ? AND o.status = 'done' ORDER BY o.id DESC LIMIT 1");
                $stmt_order->execute([$client['id'], $id]);
                $order_id = $stmt_order->fetchColumn();

                $stmt = $conn->prepare("INSERT INTO reviews (order_id, client_id, confectioner_id, rating, comment) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$order_id, $client['id'], $product['confectioner_id'], $rating, $comment]);
                $success = "Спасибо! Ваш отзыв опубликован.";
            } catch (PDOException $e) {
                $error = "Вы уже оставили отзыв на этот заказ.";
            }
        }
    }
}

$reviews = get_product_reviews($conn, $id);
if (!is_array($reviews)) {
    $reviews = [];
}

include 'header.php';
?>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">

<h1 class="display-4 p-3 fs-3 mb-3"> 
    <a href="catalog.php" class="text-decoration-none text-dark">← Назад в каталог</a>
</h1>

<?php if ($error) { ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php } ?>
<?php if ($success) { ?><div class="alert alert-success"><?=htmlspecialchars($success)?></div><?php } ?>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="card shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
            <?php if (!empty($product['photo'])) { ?>
                <img src="uploads/covers/<?=$product['photo']?>" class="img-fluid w-100" style="max-height: 600px; object-fit: cover;" alt="<?=htmlspecialchars($product['name'])?>">
            <?php } else { ?>
                <div class="bg-light d-flex flex-column align-items-center justify-content-center" style="height: 400px;">
                    <span style="font-size: 5rem;">🍰</span>
                    <h4 class="text-muted mt-3">Фото отсутствует</h4>
                </div>
            <?php } ?>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h2><?=htmlspecialchars($product['name'])?></h2>
                <h3 class="text-success mt-3 mb-4"><?=$product['price']?> ₽</h3>
                
                <p>
                    <b>Категория:</b> <?=htmlspecialchars($product['category_name'])?><br>
                    <b>Вес:</b> <?=$product['weight']?> г<br>
                    <b>Кондитер:</b> <a href="confectioner.php?id=<?=$product['confectioner_id']?>"><?=htmlspecialchars($product['confectioner_name'])?></a>
                </p>
                <hr>
                <h5>Описание:</h5>
                <p><?=nl2br(htmlspecialchars($product['description']))?></p>
                <hr>

                <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'client') { ?>
                    <form method="POST" action="product.php?id=<?=$product['id']?>">
                        <div class="row align-items-end">
                            <div class="col-4 mb-2">
                                <label class="form-label">Кол-во:</label>
                                <input type="number" class="form-control" name="quantity" value="1" min="1">
                            </div>
                            <div class="col-8 mb-2">
                                <button type="submit" name="buy_now" class="btn btn-success btn-lg w-100">Оформить заказ</button>
                            </div>
                        </div>
                    </form>
                <?php } elseif (!isset($_SESSION['user_id'])) { ?>
                    <div class="alert alert-info text-center">
                        Чтобы оформить заказ, <a href="login.php">войдите</a> или <a href="register.php">зарегистрируйтесь</a>.
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5 mb-4">
    <div class="col-md-8">
        <h4 class="mb-4">Отзывы о товаре</h4>
        
        <?php if (count($reviews) == 0) { ?>
            <div class="alert alert-secondary">На этот товар пока нет отзывов.</div>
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

        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Оставить отзыв о товаре</h5>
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
                            <textarea name="comment" class="form-control" rows="3" placeholder="Поделитесь вашим мнением о товаре..."></textarea>
                        </div>
                        <button type="submit" name="submit_review" class="btn btn-primary">Отправить отзыв</button>
                    </form>
                <?php } else { ?>
                    <div class="alert alert-info mb-0">Пожалуйста, <a href="login.php">войдите</a>, чтобы оставить отзыв.</div>
                <?php } ?>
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