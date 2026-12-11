<?php  
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: login.php?error=Доступ только для администратора");
    exit;
}
include "db_conn.php";

# 1. Считаем общее количество пользователей по ролям
$stmt_users = $conn->query("SELECT role, COUNT(*) as count FROM users GROUP BY role");
$users_stats = $stmt_users->fetchAll(PDO::FETCH_KEY_PAIR); 

# 2. Считаем товары
$total_products = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$pending_products = $conn->query("SELECT COUNT(*) FROM products WHERE is_published = 0")->fetchColumn();

# 3. Считаем заказы и выручку
$total_orders = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_revenue = $conn->query("SELECT SUM(total_sum) FROM orders WHERE status = 'done'")->fetchColumn() ?: 0;

# 4. Считаем поставщиков и мероприятия
$total_suppliers = $conn->query("SELECT COUNT(*) FROM suppliers")->fetchColumn();
$total_events = $conn->query("SELECT COUNT(*) FROM events")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<title>Аналитика - Админка</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
	<div class="container mt-4 mb-5">
		<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 rounded">
		  <div class="container-fluid">
		    <a class="navbar-brand" href="dashboard.php">← Назад в кабинет</a>
		    <div class="collapse navbar-collapse" id="navbarSupportedContent">
		      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
		        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Выйти</a></li>
		      </ul>
		    </div>
		  </div>
		</nav>

		<h2 class="mb-4">📊 Аналитика платформы</h2>

		<!-- Верхние карточки (KPI) -->
		<div class="row mb-4">
			<div class="col-md-3">
				<div class="card text-white bg-primary shadow-sm border-0 h-100">
					<div class="card-body">
						<h6 class="card-title text-uppercase">Общая выручка (выполнено)</h6>
						<h2 class="display-6 fw-bold"><?=number_format($total_revenue, 0, '', ' ')?> ₽</h2>
					</div>
				</div>
			</div>
			<div class="col-md-3">
				<div class="card text-white bg-success shadow-sm border-0 h-100">
					<div class="card-body">
						<h6 class="card-title text-uppercase">Всего заказов</h6>
						<h2 class="display-6 fw-bold"><?=$total_orders?></h2>
					</div>
				</div>
			</div>
			<div class="col-md-3">
				<div class="card text-dark bg-warning shadow-sm border-0 h-100">
					<div class="card-body">
						<h6 class="card-title text-uppercase">Товаров на модерации</h6>
						<h2 class="display-6 fw-bold"><?=$pending_products?></h2>
						<a href="admin-products.php" class="text-dark text-decoration-underline small">Перейти к проверке</a>
					</div>
				</div>
			</div>
			<div class="col-md-3">
				<div class="card text-white bg-info shadow-sm border-0 h-100">
					<div class="card-body">
						<h6 class="card-title text-uppercase">Всего товаров</h6>
						<h2 class="display-6 fw-bold"><?=$total_products?></h2>
					</div>
				</div>
			</div>
		</div>

		<!-- Таблица пользователей и др. -->
		<div class="row">
			<div class="col-md-6 mb-4">
				<div class="card shadow-sm border-0 h-100">
					<div class="card-header bg-white pb-0">
						<h5 class="mb-0">Пользователи платформы</h5>
					</div>
					<div class="card-body">
						<ul class="list-group list-group-flush">
							<li class="list-group-item d-flex justify-content-between align-items-center">
								Клиенты <span class="badge bg-secondary rounded-pill fs-6"><?= $users_stats['client'] ?? 0 ?></span>
							</li>
							<li class="list-group-item d-flex justify-content-between align-items-center">
								Кондитеры <span class="badge bg-secondary rounded-pill fs-6"><?= $users_stats['confectioner'] ?? 0 ?></span>
							</li>
							<li class="list-group-item d-flex justify-content-between align-items-center">
								Поставщики <span class="badge bg-secondary rounded-pill fs-6"><?= $users_stats['supplier'] ?? 0 ?></span>
							</li>
							<li class="list-group-item d-flex justify-content-between align-items-center">
								Администраторы <span class="badge bg-secondary rounded-pill fs-6"><?= $users_stats['admin'] ?? 0 ?></span>
							</li>
						</ul>
					</div>
				</div>
			</div>

			<div class="col-md-6 mb-4">
				<div class="card shadow-sm border-0 h-100">
					<div class="card-header bg-white pb-0">
						<h5 class="mb-0">Дополнительно</h5>
					</div>
					<div class="card-body">
						<p><b>Зарегистрировано поставщиков:</b> <?=$total_suppliers?></p>
						<p><b>Проведено/запланировано мероприятий:</b> <?=$total_events?></p>
						
						<hr>
						<a href="admin-products.php" class="btn btn-outline-primary w-100 mb-2">Модерация товаров</a>
						<a href="admin-regulations.php" class="btn btn-outline-primary w-100">Управление НПА</a>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>