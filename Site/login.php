<?php  
session_start();

# Если пользователь уже вошел, отправляем его в личный кабинет (сделаем позже)
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Вход - Кондитерский Портал</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">
	<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
		<form class="p-5 rounded shadow bg-white" style="max-width: 30rem; width: 100%" method="POST" action="php/auth.php">
		  <h1 class="text-center display-4 pb-4 fs-2">Вход</h1>
		  
		  <?php if (isset($_GET['error'])) { ?>
          <div class="alert alert-danger" role="alert">
			  <?=htmlspecialchars($_GET['error']); ?>
		  </div>
		  <?php } ?>

		  <div class="mb-3">
		    <label class="form-label">Email или Логин</label>
		    <input type="text" class="form-control" name="email" required>
		  </div>

		  <div class="mb-3">
		    <label class="form-label">Пароль</label>
		    <input type="password" class="form-control" name="password" required>
		  </div>
		  
		  <button type="submit" class="btn btn-primary w-100">Войти</button>
		  
		  <div class="text-center mt-3">
		  	<a href="register.php">Нет аккаунта? Зарегистрироваться</a><br>
		  	<a href="index.php" class="text-muted mt-2 d-inline-block">← Вернуться в магазин</a>
		  </div>
		</form>
	</div>
</body>
</html>