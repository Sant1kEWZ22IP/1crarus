<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    echo 'Чтобы посмотреть историю заявок, надо войти в аккаунт.';
    exit;
}
if(isset($_GET['exit'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}
include('db.php');
if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['client_feedback'])) {
    $feedback = $_POST['client_feedback'];
    $request_id = $_POST['request_id'];
    $check_query = mysqli_query($con, "SELECT status FROM requests WHERE id='$request_id' AND user_id='{$_SESSION['user_id']}'");
    $request_data = mysqli_fetch_assoc($check_query);
    if($request_data && $request_data['status'] == 'Завершено') {mysqli_query($con, "UPDATE requests SET client_feedback='$feedback' WHERE id='$request_id' AND user_id='{$_SESSION['user_id']}'");}
}
$query = mysqli_query($con, "
    SELECT r.*, u.client_name, u.organization, u.phone, u.email 
    FROM requests r 
    JOIN users u ON r.user_id = u.id 
    WHERE r.user_id='{$_SESSION['user_id']}' 
    ORDER BY r.date DESC");?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>История заявок - 1С-Ракурс</title>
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
            }

            .logo-link {
                display: flex;
                align-items: center;
                text-decoration: none;
                gap: 0.75rem;
                transition: opacity 0.2s ease;
            }

            .logo-link:hover {
                opacity: 0.8;
            }

            .logo-link img {
                height: 50px;
                width: auto;
            }

            .logo-link h1 {
                font-size: 1.5rem;
                font-weight: 600;
                color: #1a1f36;
                letter-spacing: -0.3px;
            }

            .nav-buttons {
                display: flex;
                gap: 1rem;
                align-items: center;
                flex-wrap: wrap;
            }

            /* Кнопки навигации */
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
                background: #FBED9E;
                border-color: #000000;
            }

            .nav-btn.active {
                background: #FBED9E;
                border-color: #000000;
            }

            .nav-exit:hover {
                background-color: red;
            }

            /* ========== ОСНОВНОЙ КОНТЕНТ ========== */
            main {
                flex: 1;
                padding: 2rem;
                max-width: 1200px;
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

            /* Сетка заявок */
            .requests-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
                gap: 1.5rem;
                margin-top: 1rem;
            }

            /* Карточка заявки */
            .request-card {
                background: #FFFFFF;
                border: 2px solid #000000;
                border-radius: 20px;
                padding: 1.5rem;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                position: relative;
                overflow: hidden;
            }

            .request-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            }

            /* Статус заявки */
            .status-badge {
                position: absolute;
                top: 1rem;
                right: 1rem;
                padding: 0.3rem 0.8rem;
                border-radius: 20px;
                font-size: 0.75rem;
                font-weight: 600;
                background: #f0f2f5;
                border: 1px solid #e2e8f0;
            }

            .status-new {
                background: #fff3e0;
                color: #ed8936;
                border-color: #fed7aa;
            }

            .status-processing {
                background: #e6f0ff;
                color: #3182ce;
                border-color: #bee0ff;
            }

            .status-completed {
                background: #e6f7e6;
                color: #38a169;
                border-color: #c6f0c6;
            }

            .request-number {
                font-size: 1.2rem;
                font-weight: 600;
                color: #1a1f36;
                margin-bottom: 1rem;
                padding-right: 80px;
            }

            .request-info {
                margin: 0.75rem 0;
            }

            .request-info p {
                margin: 0.5rem 0;
                font-size: 0.9rem;
                line-height: 1.4;
                display: flex;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .request-info .label {
                font-weight: 600;
                color: #1a1f36;
                min-width: 70px;
            }

            .request-info .value {
                color: #4a5568;
                flex: 1;
            }

            /* Сообщение администратора */
            .admin-message {
                background: #f7fafc;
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

            /* Отзыв клиента */
            .client-feedback {
                background: #fef5e6;
                border: 1px solid #FBED9E;
                padding: 0.75rem;
                margin: 1rem 0;
                border-radius: 8px;
                font-size: 0.85rem;
            }

            .client-feedback strong {
                color: #1a1f36;
                display: block;
                margin-bottom: 0.25rem;
            }

            /* Форма отзыва */
            .feedback-form {
                margin-top: 1rem;
                padding-top: 1rem;
                border-top: 1px solid #eef2f6;
            }

            .feedback-form textarea {
                width: 100%;
                padding: 0.75rem;
                border: 2px solid #000000;
                border-radius: 15px;
                font-family: inherit;
                font-size: 0.85rem;
                resize: vertical;
                transition: all 0.2s ease;
                background: #FFFFFF;
            }

            .feedback-form textarea:focus {
                outline: none;
                background: #FBED9E;
                border-color: #000000;
            }

            .submit-btn {
                margin-top: 0.5rem;
                padding: 0.5rem 1rem;
                border-radius: 15px;
                text-decoration: none;
                font-weight: 500;
                font-size: 0.85rem;
                transition: all 0.2s ease;
                display: inline-block;
                background: #FFFFFF;
                border: 2px solid #000000;
                color: #1a1f36;
                cursor: pointer;
            }

            .submit-btn:hover {
                background: #FBED9E;
                border-color: #000000;
            }

            /* Разделитель (заменяет hr) */
            .request-divider {
                display: none;
            }

            /* Пустое состояние */
            .empty-state {
                text-align: center;
                padding: 3rem;
                background: #FFFFFF;
                border: 2px solid #000000;
                border-radius: 20px;
                margin-top: 2rem;
            }

            .empty-state p {
                font-size: 1rem;
                color: #4a5568;
                margin-bottom: 1rem;
            }

            .empty-state .create-link {
                display: inline-block;
                padding: 0.75rem 1.5rem;
                background: #FFFFFF;
                border: 2px solid #000000;
                border-radius: 15px;
                text-decoration: none;
                color: #1a1f36;
                font-weight: 500;
                transition: all 0.2s ease;
            }

            .empty-state .create-link:hover {
                background: #FBED9E;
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
            @media (max-width: 768px) {
                header {
                    flex-direction: column;
                    gap: 1rem;
                    padding: 1rem;
                }
                
                .logo-link {
                    justify-content: center;
                }
                
                .logo-link h1 {
                    font-size: 1.2rem;
                }
                
                .logo-link img {
                    height: 40px;
                }
                
                .nav-buttons {
                    justify-content: center;
                    width: 100%;
                }
                
                main {
                    padding: 1rem;
                }
                
                .page-title {
                    font-size: 1.5rem;
                }
                
                .requests-grid {
                    grid-template-columns: 1fr;
                    gap: 1rem;
                }
                
                .request-card {
                    padding: 1rem;
                }
                
                .request-number {
                    font-size: 1rem;
                    padding-right: 70px;
                }
            }

            @media (max-width: 480px) {
                .nav-btn {
                    padding: 0.5rem 1rem;
                    font-size: 0.85rem;
                }
                
                .request-info p {
                    font-size: 0.85rem;
                }
                
                .request-info .label {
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
            <a href="index.php" class="logo-link">
                <img src="resourse/logo.png" alt="Логотип">
            </a>
            <div class="nav-buttons">
                <a href="index.php" class="nav-btn">Главная</a>
                <a href="history.php" class="nav-btn active">Мои заявки</a>
                <a href="create.php" class="nav-btn">Создать заявку</a>
                <a href="?exit=1" class="nav-exit">Выйти</a>
            </div>
        </header>
        
        <!-- ОСНОВНОЙ КОНТЕНТ -->
        <main>
            <h1 class="page-title">История заявок</h1>
            
            <?php 
            $i = 0;
            if(mysqli_num_rows($query) > 0) {
                echo '<div class="requests-grid">';
                while($request = mysqli_fetch_assoc($query)) {
                    $i++; 
                    
                    // Определяем класс статуса
                    $status_class = '';
                    $status_text = '';
                    switch($request['status']) {
                        case 'Новая':
                            $status_class = 'status-new';
                            $status_text = 'Новая';
                            break;
                        case 'В обработке':
                            $status_class = 'status-processing';
                            $status_text = 'В обработке';
                            break;
                        case 'Завершено':
                            $status_class = 'status-completed';
                            $status_text = 'Завершено';
                            break;
                        default:
                            $status_class = '';
                            $status_text = $request['status'];
                    }
                    ?>
                    <div class="request-card">
                        <div class="status-badge <?php echo $status_class; ?>">
                            <?php echo $status_text; ?>
                        </div>
                        <div class="request-number">
                            Заявка №<?php echo $request['id']; ?>
                        </div>
                        <div class="request-info">
                            <p>
                                <span class="label">Дата:</span>
                                <span class="value"><?php echo date('d.m.Y H:i', strtotime($request['date'])); ?></span>
                            </p>
                            <p>
                                <span class="label">Клиент:</span>
                                <span class="value"><?php echo htmlspecialchars($request['client_name']); ?></span>
                            </p>
                            <p>
                                <span class="label">Телефон:</span>
                                <span class="value"><?php echo htmlspecialchars($request['client_phone']); ?></span>
                            </p>
                            <p>
                                <span class="label">Email:</span>
                                <span class="value"><?php echo htmlspecialchars($request['email']); ?></span>
                            </p>
                            <p>
                                <span class="label">Действие:</span>
                                <span class="value"><?php echo htmlspecialchars($request['action']); ?></span>
                            </p>
                            <p>
                                <span class="label">Оплата:</span>
                                <span class="value"><?php echo htmlspecialchars($request['payment_type']); ?></span>
                            </p>
                        </div>
                        
                        <?php if($request['admin_message']): ?>
                            <div class="admin-message">
                                <strong>Сообщение от администратора:</strong>
                                <?php echo nl2br(htmlspecialchars($request['admin_message'])); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($request['status'] == 'Завершено' && !$request['client_feedback']): ?>
                            <div class="feedback-form">
                                <form method="POST">
                                    <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                                    <textarea name="client_feedback" rows="3" placeholder="Поделитесь впечатлениями о работе с нашей компанией..."></textarea>
                                    <br>
                                    <button type="submit" class="submit-btn">Отправить отзыв</button>
                                </form>
                            </div>
                        <?php elseif($request['client_feedback']): ?>
                            <div class="client-feedback">
                                <strong>Ваш отзыв:</strong>
                                <?php echo nl2br(htmlspecialchars($request['client_feedback'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php } 
                echo '</div>';
            } 
            if($i == 0) { ?>
                <div class="empty-state">
                    <p>У вас пока нет заявок</p>
                    <a href="create.php" class="create-link">Создать первую заявку</a>
                </div>
            <?php } ?>
        </main>
        
        <!-- ПОДВАЛ -->
        <footer>
            <p>© 2026 1С-Ракурс. Все права защищены.</p>
        </footer>
    </body>
</html> 