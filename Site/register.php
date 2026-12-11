<?php  
session_start();

# Database Connection File
include "db_conn.php";

# Если пользователь уже вошел, отправляем его на главную
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';

if (isset($_POST['login']) && isset($_POST['email']) && isset($_POST['password']) && isset($_POST['role'])) {
    
    $login    = trim($_POST['login']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role     = $_POST['role'];

    if (empty($login) || empty($email) || empty($password)) {
        $error = "Заполните все поля";
    } else {
        # Проверка, что такой логин или email уже не заняты
        $sql = "SELECT * FROM users WHERE login=? OR email=?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$login, $email]);

        if ($stmt->rowCount() > 0) {
            $error = "Логин или Email уже заняты";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $status = 'active'; 

            # 1. Создаем пользователя
            $sql = "INSERT INTO users (login, email, password_hash, role, status) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $res = $stmt->execute([$login, $email, $password_hash, $role, $status]);

            if ($res) {
                $user_id = $conn->lastInsertId();

                # 2. Создаем профиль
                if ($role === 'client') {
                    $stmt_profile = $conn->prepare("INSERT INTO clients (user_id, full_name) VALUES (?, ?)");
                    $stmt_profile->execute([$user_id, $login]);
                } 
                else if ($role === 'confectioner') {
                    $stmt_profile = $conn->prepare("INSERT INTO confectioners (user_id, full_name) VALUES (?, ?)");
                    $stmt_profile->execute([$user_id, $login]);
                } 
                else if ($role === 'supplier') {
                    $stmt_profile = $conn->prepare("INSERT INTO suppliers (user_id, company_name) VALUES (?, ?)");
                    $stmt_profile->execute([$user_id, $login]);
                }

                # Логиним
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_login'] = $login;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_role'] = $role;

                header("Location: index.php?success=Вы успешно зарегистрированы!");
                exit;
            } else {
                $error = "Ошибка базы данных. Попробуйте позже.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<title>Регистрация</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
	<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
		<form class="p-5 rounded shadow bg-white" style="max-width: 35rem; width: 100%" method="POST" action="register.php">
		  <h1 class="text-center display-4 pb-4 fs-2">Регистрация</h1>
		  
		  <?php if (!empty($error)) { ?>
          <div class="alert alert-danger" role="alert"><?= $error ?></div>
		  <?php } ?>

		  <div class="mb-3">
		    <label class="form-label">Логин *</label>
		    <input type="text" class="form-control" name="login" required>
		  </div>
		  <div class="mb-3">
		    <label class="form-label">Email *</label>
		    <input type="email" class="form-control" name="email" required>
		  </div>
		  <div class="mb-3">
		    <label class="form-label">Пароль *</label>
		    <input type="password" class="form-control" name="password" required>
		  </div>
		  <div class="mb-3">
		    <label class="form-label">Кто вы? *</label>
		    <select name="role" class="form-control" required>
		    	<option value="client">Клиент</option>
		    	<option value="confectioner">Кондитер</option>
		    	<option value="supplier">Поставщик</option>
		    </select>
		  </div>
		  
		  <button type="submit" class="btn btn-success w-100">Зарегистрироваться</button>
		  
		  <div class="text-center mt-3">
		  	<a href="login.php">Уже есть аккаунт? Войти</a><br>
		  	<a href="index.php" class="text-muted mt-2 d-inline-block">← Вернуться в магазин</a>
		  </div>
		</form>
	</div>
</body>
</html>