<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Кондитерский Портал</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    
    <style>
        html, body { height: 100%; }
        body {
            display: flex;
            flex-direction: column;
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container { flex: 1 0 auto; }

        .card { transition: transform 0.3s ease, box-shadow 0.3s ease; border-radius: 15px; overflow: hidden; border: none; background: #fff; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important; }
        .product-img-wrapper { height: 220px !important; width: 100% !important; overflow: hidden !important; position: relative; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; }
        .product-img-wrapper img { width: 100% !important; height: 100% !important; object-fit: cover !important; transition: transform 0.4s ease; }
        .card:hover .product-img-wrapper img { transform: scale(1.05); }
        .product-img-placeholder { color: #adb5bd; font-size: 3.5rem; display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; width: 100%; }
        .product-img-placeholder small { font-size: 0.9rem; color: #6c757d; margin-top: 5px; }
        .category-tile { background-color: #ffffff !important; border-radius: 15px; padding: 20px 15px; text-align: center; text-decoration: none !important; color: #333333 !important; transition: all 0.3s ease; box-shadow: 0 4px 6px rgba(0,0,0,0.05); display: flex; flex-direction: column; align-items: center; justify-content: center; border: 1px solid #e9ecef; height: 100%; }
        .category-tile:hover { background-color: #fff3cd !important; color: #d39e00 !important; transform: translateY(-5px); }
        .category-icon { font-size: 40px; margin-bottom: 10px; display: block; }
        .category-title { font-size: 1.1rem; font-weight: 600; margin: 0; }
        .msg-icon-wrapper { position: relative; display: inline-block; }
        .unread-badge { position: absolute; top: -5px; right: -10px; font-size: 0.65rem; padding: 3px 6px; }
    </style>
</head>
<body>
	<div class="container mt-4 mb-5">
		<!-- Навигация -->
		<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4 rounded">
		  <div class="container-fluid">
		    <a class="navbar-brand" href="index.php">🍰 Кондитерский Портал</a>
		    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
		      <span class="navbar-toggler-icon"></span>
		    </button>
		    <div class="collapse navbar-collapse" id="navbarSupportedContent">
		      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
		        <!-- ИСПРАВЛЕНО: ссылка ведет на catalog.php -->
		        <li class="nav-item"><a class="nav-link" href="catalog.php">Каталог</a></li>
		        <li class="nav-item"><a class="nav-link" href="confectioners.php">Кондитеры</a></li>
		        <li class="nav-item"><a class="nav-link" href="suppliers.php">Поставщики</a></li>
		        <li class="nav-item"><a class="nav-link" href="events.php">Мастер-классы</a></li>
		        <li class="nav-item"><a class="nav-link" href="regulations.php">Нормативная база</a></li>
		      </ul>
		      
		      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
		      	<?php if (isset($_SESSION['user_id'])) { ?>
		      		<li class="nav-item">
			          	<a class="nav-link" href="messages.php" title="Мои сообщения">
			          		<div class="msg-icon-wrapper">
			          			<i class="bi bi-chat-dots-fill text-primary fs-5"></i> Сообщения
			          			<span class="badge rounded-pill bg-danger unread-badge d-none" id="globalUnreadBadge">0</span>
			          		</div>
			          	</a>
			        </li>
		      		<li class="nav-item">
			          	<a class="nav-link" href="dashboard.php">Личный кабинет (<?=htmlspecialchars($_SESSION['user_login'])?>)</a>
			        </li>
			        <li class="nav-item">
			          	<a class="nav-link text-danger" href="logout.php">Выйти</a>
			        </li>
		      	<?php } else { ?>
		      		<li class="nav-item">
			          	<a class="nav-link" href="login.php">Вход / Регистрация</a>
			        </li>
		      	<?php } ?>
		      </ul>
		    </div>
		  </div>
		</nav>

<?php if (isset($_SESSION['user_id'])) { ?>
<script>
    function checkUnreadMessages() {
        fetch('php/chat-api.php?action=get_unread_count')
            .then(res => res.json())
            .then(data => {
                const badge = document.getElementById('globalUnreadBadge');
                if (data.count > 0) { badge.innerText = data.count; badge.classList.remove('d-none'); } 
                else { badge.classList.add('d-none'); }
            })
            .catch(err => console.log('Ошибка обновления бейджа', err));
    }
    document.addEventListener('DOMContentLoaded', () => {
        setTimeout(checkUnreadMessages, 2000);
        setInterval(checkUnreadMessages, 5000);
    });
</script>
<?php } ?>