<?php
session_start();
if($_SERVER['REQUEST_METHOD'] == 'POST') {
	$login = filter_input(INPUT_POST, 'login', FILTER_SANITAZE_STRING);
	$password = filter_input(INPUT_POST, 'password', FILTER_SANITAZE_STRING);
	include('db.php');
	$query = mysqli_query($con, "SELECT * FROM passlog WHERE login='$login' AND password='$password'");
	if(!$query) die('query error: ' . mysqli_error($con));
	$user = mysqli_fetch_assoc($query);
	if(!$user){
        echo 'Неверный логин или пароль';
        die();
    } 
	$_SESSION['user_id'] = $user['id'];
	$_SESSION['admin'] = ($user['login'] == 'AdmRarus');
	header('Location: index.php');
    exit;}?>
<!DOCTYPE html>
<html lang="ru">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Вход</title>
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
                margin: 10rem;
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
        <div class="login-container">
            <a href = 'index.php' class = "index-link">◄ На главную </a><br>
            <h1>Вход в систему</h1>
            <p>Войдите в свой аккаунт</p>
            <form method="POST" action="">
                <label for="login">Логин</label>
                <input type="text" id="login" name="login" minlenght="12" required>
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password" minlenght="12" required>
                <button type="submit" class="btn-sub">Войти</button>
            </form>
            <p> Нет аккаунта? <a href="register.php">Зарегистрироваться</a> </p>
        </div>
    </body>
    <footer>
        <p>© 2026 1С-Ракурс. Все права защищены.</p>
    </footer>
</html>