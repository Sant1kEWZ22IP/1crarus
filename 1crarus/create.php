<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    include('db.php');
    $user_id = $_SESSION['user_id'];
    $client_phone = $_POST['client_phone'];
    $action = $_POST['action'];
    $payment_type = $_POST['payment_type'];
    $date = $_POST['date'];
    $admin_message = $_POST['admin_message'];
    $client_feedback = $_POST['client_feedback'];
    $status = 'Новая';
    $sql = "INSERT INTO requests (user_id, client_phone, action, status, payment_type, admin_message, client_feedback, date) 
            VALUES ('$user_id', '$client_phone', '$action', '$status', '$payment_type', '$admin_message', '$client_feedback', '$date')";
    mysqli_query($con, $sql);
    mysqli_close($con);
    header('Location: history.php');
    exit;
}

include('db.php');
$user_id = $_SESSION['user_id'];
$user_query = mysqli_query($con, "SELECT client_name, organization, phone, email FROM users WHERE id = $user_id");
$user_data = mysqli_fetch_assoc($user_query);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Создание заявки</title>
    <link rel="icon" href="resourse/favicon.ico">
    <style>
        /* Общие стили */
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

        /* ========== ШАПКА ========== */
        header {
            background: #FBED9E;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            flex-wrap: wrap;
            gap: 1rem;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .logo-link {
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: opacity 0.2s ease;
        }

        .logo-link:hover {
            opacity: 0.8;
        }

        .logo-link img {
            height: 50px;
            width: auto;
        }

        .logo-area h1 {
            font-size: 1.3rem;
            font-weight: 500;
            color: #1a1f36;
        }

        /* Навигация */
        .nav-links {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .nav-btn, .nav-exit {
            padding: 0.6rem 1.2rem;
            border-radius: 15px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            display: inline-block;
            background: #FFFFFF;
            border: 2px solid #000000;
            color: #1a1f36;
            cursor: pointer;
        }

        .nav-btn:hover {
            background: red;
            border-color: #000000;
        }

        .nav-btn:hover {
            background: #FBED9E;
            border-color: #000000;
        }

        .nav-btn.active {
            background: #FBED9E;
            border-color: #000000;
        }

        /* ========== ОСНОВНОЙ КОНТЕНТ ========== */
        main {
            flex: 1;
            padding: 2rem;
            max-width: 800px;
            margin: 0 auto;
            width: 100%;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 600;
            color: #1a1f36;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid #000000;
            display: inline-block;
        }

        /* Карточка формы */
        .form-card {
            background: #FFFFFF;
            border: 2px solid #000000;
            border-radius: 20px;
            padding: 2rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        /* Информация о пользователе */
        .user-info {
            background: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 15px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .user-info h3 {
            font-size: 1rem;
            font-weight: 600;
            color: #1a1f36;
            margin-bottom: 0.75rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .user-info p {
            margin: 0.5rem 0;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .user-info .label {
            font-weight: 600;
            color: #1a1f36;
            min-width: 100px;
        }

        .user-info .value {
            color: #4a5568;
        }

        /* Стили формы */
        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            font-weight: 500;
            font-size: 0.9rem;
            color: #1a1f36;
            margin-bottom: 0.5rem;
        }

        label.required::after {
            content: " *";
            color: #e53e3e;
        }

        input, select, textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #000000;
            border-radius: 15px;
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: #FFFFFF;
            color: #1a1f36;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            background: #FBED9E;
            border-color: #000000;
        }

        input[readonly] {
            background: #f0f2f5;
            cursor: not-allowed;
        }

        textarea {
            resize: vertical;
            min-height: 80px;
        }

        select {
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'></polyline></svg>");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1rem;
        }

        /* Кнопка отправки */
        .submit-btn {
            width: 100%;
            padding: 0.8rem;
            border-radius: 15px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.2s ease;
            display: inline-block;
            background: #FBED9E;
            border: 2px solid #000000;
            color: #1a1f36;
            cursor: pointer;
            text-align: center;
            margin-top: 0.5rem;
        }

        .submit-btn:hover {
            background: #feaa6e;
            border-color: #000000;
        }

        /* Подсказки */
        .hint {
            font-size: 0.75rem;
            color: #718096;
            margin-top: 0.25rem;
            display: block;
        }

        /* ========== ПОДВАЛ ========== */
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

        /* Адаптивный дизайн */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                padding: 1rem;
                text-align: center;
            }
            
            .logo-area {
                flex-direction: column;
                text-align: center;
            }
            
            .logo-link img {
                height: 40px;
            }
            
            .logo-area h1 {
                font-size: 1.1rem;
            }
            
            .nav-links {
                justify-content: center;
                width: 100%;
            }
            
            main {
                padding: 1rem;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .form-card {
                padding: 1.5rem;
            }
            
            .user-info p {
                flex-direction: column;
                gap: 0.25rem;
            }
            
            .user-info .label {
                min-width: auto;
            }
        }

        @media (max-width: 480px) {
            .nav-btn {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
            }
            
            .form-card {
                padding: 1rem;
            }
            
            input, select, textarea {
                padding: 0.6rem;
                font-size: 0.9rem;
            }
            
            .submit-btn {
                padding: 0.7rem;
                font-size: 0.9rem;
            }
            
            footer {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- ШАПКА -->
    <header>
        <div class="logo-area">
            <a href="index.php" class="logo-link"><img src="resourse/logo.png" alt="Логотип"></a>
        </div>
        <div class="nav-links">
            <a href="index.php" class="nav-btn">Главная</a>
            <a href="history.php" class="nav-btn">Мои заявки</a>
            <a href="create.php" class="nav-btn active">Создать заявку</a>
            <a href="?exit=1" class="nav-exit">Выйти</a>
        </div>
    </header>
    <!-- ОСНОВНОЙ КОНТЕНТ -->
    <main>
        <h1 class="page-title">Создание новой заявки</h1>
        <div class="form-card">
            <!-- Информация о пользователе -->
            <div class="user-info">
                <h3>Информация о заявителе</h3>
                <p>
                    <span class="label">Клиент:</span>
                    <span class="value"><?php echo htmlspecialchars($user_data['client_name']); ?></span>
                </p>
                <p>
                    <span class="label">Организация:</span>
                    <span class="value"><?php echo htmlspecialchars($user_data['organization']); ?></span>
                </p>
                <p>
                    <span class="label">Телефон:</span>
                    <span class="value"><?php echo htmlspecialchars($user_data['phone']); ?></span>
                </p>
                <p>
                    <span class="label">Email:</span>
                    <span class="value"><?php echo htmlspecialchars($user_data['email']); ?></span>
                </p>
            </div>
            <form method="POST" action="">
                <!-- Контактный телефон (скрытое поле с данными пользователя) -->
                <input type="hidden" name="client_phone" value="<?php echo htmlspecialchars($user_data['phone']); ?>">
                <div class="form-group">
                    <label class="required">Действие:</label>
                    <select name="action" required>
                        <option value="Создать ИБ">Создать ИБ</option>
                        <option value="Редактировать ИБ">Редактировать ИБ</option>
                        <option value="Обновление ИБ">Обновление ИБ</option>
                        <option value="Удаление ИБ">Удаление ИБ</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="required">Способ оплаты:</label>
                    <select name="payment_type" required>
                        <option value="по договору ИТС">По договору ИТС</option>
                        <option value="оплатить специалисту">Оплатить специалисту</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="required">Дата и время заявки:</label>
                    <?php $min_date = date('Y-m-d\TH:i');?>
                    <input type="datetime-local" name="date" min="<?php echo $min_date; ?>" required>
                </div>
                <button type="submit" class="submit-btn">Отправить заявку</button>
            </form>
        </div>
    </main>
    <!-- ПОДВАЛ -->
    <footer>
        <p>© 2026 1С-Ракурс. Все права защищены.</p>
    </footer>
</body>
</html>