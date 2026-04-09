<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	$login = $_POST['login'];
	$password = $_POST['password'];
	$client_name = $_POST['client_name'];
	$organization = $_POST['organization'];
	$email = $_POST['email'];
	$phone = $_POST['phone'];
	include('db.php');
	$query = mysqli_query($con, "INSERT INTO users (client_name, organization, email, phone) VALUES ('$name', '$surname', '$email', '$phone')");
	if(!$query) die ('query error: ' . mysqli_error($con));
	$user_id = mysqli_insert_id($con);
	$query = mysqli_query($con, "INSERT INTO passlog (login, password, user_id) VALUES ('$login' , '$password', '$user_id')");
	if(!$query) die ('query error: ' . mysqli_error($con));
	$_SESSION['user_id'] = $user_id;
	$_SESSION['admin'] = false;
	header('Location: index.php');
	exit;}?>
<html lang='ru'>
    <head>
	    <meta charset='UTF-8'>
	    <meta name ='viewport' content='width-device-width, initiial-scale=1.0'>
	    <title>Регистрация</title>
	    <style>
			* {
				margin: 0;
				padding: 0;
				box-sizing: border-box;
			}
			body {
				font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
				background: #fff;
				min-height: 100vh;
				display: flex;
				flex-direction: column;
				color: #1a1f36;
			}
			.body-form {
				background: #f2f2f2;
				min-height: 100vh;
				display: flex;
				align-items: center;
				justify-content: center;
			}
			.body-form p, .body-form h1 {
				margin-top: 10px;
				text-align: center;
			}
			.login-container, .register-container {
				background: #FBED9E;
				border-radius: 15px;
				box-shadow: 0 10px 30px rgba(0,0,0,0.2);
				padding: 2rem;
				margin: 4rem;
				width: 500px;
			}
			.login-container {
				width: 400px;
			}

			.index-link {
				color: grey;
				font-size: 13px;
				text-decoration: none;
			}

			.btn-sub {
				padding: 0.75rem;
				background-color: #FBED9E;
				border: 1px solid;
				border-radius: 8px;
				font-size: 1rem;
				cursor: pointer;
				transition: background 0.3s ease;
				width: 100%;
				margin-top: 10px;
			}
			.btn-sub:hover {
				background-color: #feaa6e;
			}
			label, b {
				display: block;
				margin-top: 0.5rem;
			}
			input, select {
				width: 100%;
				padding: 0.75rem;
				border: 2px solid #e1e1e1;
				border-radius: 8px;
				font-size: 1rem;
				transition: border-color 0.3s ease;
			}
			input:focus, select:focus {
				outline: none;
				border-color: #667eea;
			}
			footer {
				background: #000;
				border-top: 2px solid #000000;
				text-align: center;
				padding: 1.5rem;
				margin-top: auto;
				width: 100%;
			}
			footer p {
				margin: 0;
				font-size: 11px;
				color: #FFF;
				line-height: 1.4;
			}
	    </style>
    </head>
    <body class = "body-form">
        <div class = "register-container">
            <a href = 'index.php' class = "index-link">◄ На главную </a>
	        <h1> Регистрация </h1>
	        <p> Создайте аккаунт для составления заявки</p>	
		        <form method = 'POST' action=''>
		        <label for='client_name'> Имя* </label>
		        <input type="text" id ='client_name' name='client_name' required></br>
		        <label for='organization'>Организация, в которой вы работаете</label>
		        <input type="text" id ='organization' name='organization' required></br>
                <label for="phone">Телефон*</label>
                <input type="tel" id="phone" name="phone" placeholder='+7(___)___-__-__' pattern="\+7\(\d{3}\)\d{3}-\d{2}-\d{2}" maxlength='16' required></br>
                <label for="email">Email*</label>
                <input type="email" id="email" name="email" required></br>
                <label for="login">Логин* (латиница, от 6 символов)</label>
                <input type="text" id="login" name="login" pattern="[a-zA-Z0-9\s]{6,}" required></br>
                <label for="password">Пароль* (от 8 символов)</label>
                <input type="password" id="password" name="password" minlength="8" required></br>
		        <button type="submit" class="btn-sub">Зарегистрироваться</button>
            </form>
	        <p> Уже есть аккаунт? <a href ='login.php'> Войти </a></p>
        </div>
    </body>
    <footer>
        <p>© 2026 1С-Рарус. Все права защищены.</p>
    </footer>
</html>