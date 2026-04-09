    <?php
if(isset($_GET['logout'])) {
    session_start();
    session_destroy();
    header('Location: index.php');
    exit;
}
session_start();
if(!isset($_SESSION['user_id'])) {
    die('Доступ запрещён');
}
include('db.php');
$user_id = $_SESSION['user_id'];
$admin_check = mysqli_query($con, "SELECT * FROM passlog WHERE user_id = '$user_id' AND login = 'AdmRarus'");
if(mysqli_num_rows($admin_check) == 0) {
    die('Доступ запрещён. Требуются права администратора.');
}
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    if(isset($_POST['update_status'])) {
        $request_id = $_POST['request_id'];
        $new_status = $_POST['status'];
        $admin_message = $_POST['admin_message'] ?? '';
        mysqli_query($con, "UPDATE requests SET status = '$new_status', admin_message = '$admin_message' WHERE id = '$request_id'");
    }
    if(isset($_POST['delete_request'])) {
        $request_id = $_POST['request_id'];
        mysqli_query($con, "DELETE FROM requests WHERE id = '$request_id'");
    }
}
$requests_query = mysqli_query($con, "SELECT r.*, u.client_name, u.organization, u.phone, u.email FROM requests r LEFT JOIN users u ON r.user_id = u.id ORDER BY r.date DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Панель администратора - 1С-Рарус</title>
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

        .nav-exit:hover {
            background: red;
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
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid #000000;
        }

        .page-title {
            font-size: 2rem;
            font-weight: 600;
            color: #1a1f36;
        }

        .stats-badge {
            background: #1a1f36;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        /* Сетка заявок */
        .requests-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(400px, 1fr));
            gap: 1.5rem;
        }

        /* Карточка заявки */
        .request-card {
            background: #FFFFFF;
            border: 2px solid #000000;
            border-radius: 20px;
            padding: 1.5rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
        }

        /* Заголовок карточки */
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #FBED9E;
        }

        .request-number {
            font-size: 1.2rem;
            font-weight: 700;
            color: #1a1f36;
        }

        /* Статус */
        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .status-new {
            background: #fff3e0;
            color: #ed8936;
            border: 1px solid #fed7aa;
        }

        .status-confirmed {
            background: #e6f0ff;
            color: #3182ce;
            border: 1px solid #bee0ff;
        }

        .status-work {
            background: #fef5e6;
            color: #d69e2e;
            border: 1px solid #fefcbf;
        }

        .status-completed {
            background: #e6f7e6;
            color: #38a169;
            border: 1px solid #c6f0c6;
        }

        /* Информация о клиенте */
        .client-info {
            background: #f7fafc;
            border-radius: 12px;
            padding: 0.75rem;
            margin-bottom: 1rem;
        }

        .client-info p {
            margin: 0.4rem 0;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .client-info .label {
            font-weight: 600;
            color: #1a1f36;
            min-width: 70px;
        }

        .client-info .value {
            color: #4a5568;
        }

        /* Детали заявки */
        .request-details {
            margin-bottom: 1rem;
        }

        .detail-row {
            margin: 0.5rem 0;
            font-size: 0.85rem;
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .detail-label {
            font-weight: 600;
            color: #1a1f36;
            min-width: 80px;
        }

        .detail-value {
            color: #4a5568;
            flex: 1;
        }

        /* Сообщение администратора */
        .admin-message {
            background: #fef5e6;
            border-left: 3px solid #FBED9E;
            padding: 0.75rem;
            margin: 1rem 0;
            border-radius: 8px;
            font-size: 0.85rem;
        }

        .admin-message strong {
            color: #1a1f36;
            display: block;
            margin-bottom: 0.25rem;
        }

        /* Форма управления */
        .admin-form {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #eef2f6;
        }

        .form-group {
            margin-bottom: 0.75rem;
        }

        .form-group label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            color: #1a1f36;
            margin-bottom: 0.25rem;
        }

        .status-select {
            width: 100%;
            padding: 0.6rem;
            border: 2px solid #000000;
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.85rem;
            background: #FFFFFF;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .status-select:focus {
            outline: none;
            background: #FBED9E;
        }

        .admin-textarea {
            width: 100%;
            padding: 0.6rem;
            border: 2px solid #000000;
            border-radius: 12px;
            font-family: inherit;
            font-size: 0.85rem;
            resize: vertical;
            transition: all 0.2s ease;
        }

        .admin-textarea:focus {
            outline: none;
            background: #FBED9E;
        }

        /* Кнопки действий */
        .action-buttons {
            display: flex;
            gap: 0.75rem;
            margin-top: 0.75rem;
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.2s ease;
            display: inline-block;
            background: #FFFFFF;
            border: 2px solid #000000;
            color: #1a1f36;
            cursor: pointer;
            flex: 1;
            text-align: center;
        }

        .btn-delete {
            border-color: #e53e3e;
            color: #e53e3e;
        }

        .btn-delete:hover {
            background: #fff5f5;
            border-color: #e53e3e;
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
            color: #fff;
            line-height: 1.4;
        }

        /* Адаптивный дизайн */
        @media (max-width: 900px) {
            .requests-grid {
                grid-template-columns: 1fr;
            }
        }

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
            
            .page-header {
                flex-direction: column;
                text-align: center;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .request-card {
                padding: 1rem;
            }
            
            .action-buttons {
                flex-direction: column;
            }
        }

        @media (max-width: 480px) {
            .nav-btn {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
            }
            
            .request-number {
                font-size: 1rem;
            }
            
            .client-info p, .detail-row {
                font-size: 0.8rem;
            }
            
            .client-info .label, .detail-label {
                min-width: 60px;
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
            <a href="admin.php" class="nav-btn active">Панель администратора</a>
            <a href="?logout=1" class="nav-exit">Выход</a>
        </div>
    </header>

    <!-- ОСНОВНОЙ КОНТЕНТ -->
    <main>
        <div class="page-header">
            <h1 class="page-title">Панель управления заявками</h1>
            <div class="stats-badge">
                Всего заявок: <?php echo mysqli_num_rows($requests_query); ?>
            </div>
        </div>

        <?php if(mysqli_num_rows($requests_query) > 0): ?>
            <div class="requests-grid">
            <?php 
            // Сбрасываем указатель результата запроса для повторного прохода
            mysqli_data_seek($requests_query, 0);
            while($request = mysqli_fetch_assoc($requests_query)): 
                // Определяем класс статуса
                $status_class = '';
                $status_text = '';
                switch($request['status']) {
                    case 'Новая':
                        $status_class = 'status-new';
                        $status_text = 'Новая';
                        break;
                    case 'Подтвержденная':
                        $status_class = 'status-confirmed';
                        $status_text = 'Подтвержденная';
                        break;
                    case 'В работе':
                        $status_class = 'status-work';
                        $status_text = 'В работе';
                        break;
                    case 'Завершено':
                        $status_class = 'status-completed';
                        $status_text = 'Завершено';
                        break;
                    default:
                        $status_class = 'status-new';
                        $status_text = $request['status'];
                }
            ?>
                <div class="request-card">
                    <div class="card-header">
                        <span class="request-number">Заявка №<?php echo $request['id']; ?></span>
                        <span class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
                    </div>

                    <div class="client-info">
                        <p>
                            <span class="label">Клиент:</span>
                            <span class="value"><?php echo htmlspecialchars($request['client_name']); ?></span>
                        </p>
                        <p>
                            <span class="label">Организация:</span>
                            <span class="value"><?php echo htmlspecialchars($request['organization']); ?></span>
                        </p>
                        <p>
                            <span class="label">Телефон:</span>
                            <span class="value"><?php echo htmlspecialchars($request['client_phone']); ?></span>
                        </p>
                        <p>
                            <span class="label">Email:</span>
                            <span class="value"><?php echo htmlspecialchars($request['email']); ?></span>
                        </p>
                    </div>

                    <div class="request-details">
                        <div class="detail-row">
                            <span class="detail-label">Действие:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($request['action']); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Оплата:</span>
                            <span class="detail-value"><?php echo htmlspecialchars($request['payment_type']); ?></span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Дата:</span>
                            <span class="detail-value"><?php echo date('d.m.Y H:i', strtotime($request['date'])); ?></span>
                        </div>
                    </div>

                    <?php if($request['admin_message']): ?>
                        <div class="admin-message">
                            <strong>Сообщение администратора:</strong>
                            <?php echo nl2br(htmlspecialchars($request['admin_message'])); ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST" class="admin-form">
                        <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                        
                        <div class="form-group">
                            <label>Изменить статус:</label>
                            <select name="status" class="status-select">
                                <option value="Новая" <?php echo $request['status']=='Новая'?'selected':''; ?>>Новая</option>
                                <option value="Подтвержденная" <?php echo $request['status']=='Подтвержденная'?'selected':''; ?>>Подтвержденная</option>
                                <option value="В работе" <?php echo $request['status']=='В работе'?'selected':''; ?>>В работе</option>
                                <option value="Завершено" <?php echo $request['status']=='Завершено'?'selected':''; ?>>Завершено</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Сообщение клиенту:</label>
                            <textarea name="admin_message" class="admin-textarea" rows="2" placeholder="Введите сообщение для клиента..."><?php echo htmlspecialchars($request['admin_message'] ?? ''); ?></textarea>
                        </div>

                        <div class="action-buttons">
                            <button type="submit" name="update_status" class="btn">Обновить</button>
                            <button type="submit" name="delete_request" class="btn btn-delete">Удалить</button>
                        </div>
                    </form>
                </div>
            <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 3rem; background: #FFFFFF; border: 2px solid #000000; border-radius: 20px;">
                <p style="font-size: 1rem; color: #4a5568;">Заявок пока нет</p>
            </div>
        <?php endif; ?>
    </main>

    <!-- ПОДВАЛ -->
    <footer>
        <p>© 2026 1С-Ракурс. Все права защищены.</p>
    </footer>
</body>
</html>