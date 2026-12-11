<?php 
session_start();

if (isset($_POST['email']) && isset($_POST['password'])) {
    
    # Database Connection File
	include "../db_conn.php";
	
	$login = trim($_POST['email']);
	$password = trim($_POST['password']);

	if (empty($login) || empty($password)) {
		header("Location: ../login.php?error=Заполните все поля");
		exit;
	}

    # Ищем пользователя по email ИЛИ логину
    $sql = "SELECT * FROM users WHERE email=? OR login=?";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$login, $login]);

    if ($stmt->rowCount() === 1) {
    	$user = $stmt->fetch();

    	if (password_verify($password, $user['password_hash'])) {
    		
    		# Проверка на бан
    		if ($user['status'] === 'blocked') {
    			header("Location: ../login.php?error=Ваш аккаунт заблокирован");
    			exit;
    		}

    		# Успешный вход
    		$_SESSION['user_id'] = $user['id'];
    		$_SESSION['user_login'] = $user['login'];
    		$_SESSION['user_email'] = $user['email'];
    		$_SESSION['user_role'] = $user['role'];
    		
    		header("Location: ../index.php");
    		exit;

    	} else {
    		header("Location: ../login.php?error=Неверный пароль");
    		exit;
    	}
    } else {
    	header("Location: ../login.php?error=Пользователь не найден");
    	exit;
    }

} else {
	header("Location: ../login.php");
	exit;
}