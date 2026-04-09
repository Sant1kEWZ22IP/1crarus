<?php session_start();
	if (isset($_GET['index'])){session_destroy();
	header('Location:index.php');
	exit;}?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset = "UTF-8">
		<meta name="discription" content="Веб-прилодения для создания заявки на обновление информационных баз на платформе 1С"/>
		<title>Главная страница - 1С-Рарус</title>
		<link rel = "icon" href = "resourse/favicon.ico">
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
			.auth-buttons {
				display: flex;
				gap: 1rem;
				align-items: center;
			}
			.user-nav ul {
				display: flex;
				list-style: none;
				gap: 0.75rem;
			}
			.user-nav ul li a {
				text-decoration: none;
				color: #1a1f36;
				font-weight: 500;
				font-size: 0.95rem;
				padding: 0.6rem 1.2rem;
				border-radius: 15px;
				transition: all 0.2s ease;
				background: #FFFFFF;
				border: 2px solid #000000;
			}
			.user-nav ul li a:hover,
			.user-nav ul li a.act {
				background: #FBED9E;
				border-color: #000000;
			}
			.auth-btn, .btn-exit {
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
			
			.btn-exit:hover {
				background: red;
			}

			.auth-btn:hover {
				background: #FBED9E;
				border-color: #000000;
			}
			main {
				flex: 1;
				padding: 2rem;
				max-width: 1200px;
				margin: 0 auto;
				width: 100%;
			}
			.slider-container {
				position: relative;
				width: 100%;
				max-width: 1000px;
				margin: 0 auto 2rem auto;
				overflow: hidden;
				border-radius: 20px;
				box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
			}
			.slider {
				display: flex;
				transition: transform 0.5s ease-in-out;
			}
			.slide {
				min-width: 100%;
				box-sizing: border-box;
			}
			.slide img {
				width: 100%;
				height: 400px;
				object-fit: cover;
				display: block;
			}
			.slider-btn {
				position: absolute;
				top: 50%;
				transform: translateY(-50%);
				background: rgba(255, 255, 255, 0.8);
				border: 2px solid #000000;
				border-radius: 50%;
				width: 40px;
				height: 40px;
				cursor: pointer;
				font-size: 20px;
				font-weight: bold;
				display: flex;
				align-items: center;
				justify-content: center;
				transition: all 0.3s ease;
				z-index: 10;
			}
			.slider-btn:hover {
				background: #FBED9E;
			}
			.prev {
				left: 15px;
			}
			.next {
				right: 15px;
			}
			.slider-dots {
				position: absolute;
				bottom: 15px;
				left: 50%;
				transform: translateX(-50%);
				display: flex;
				gap: 10px;
				z-index: 10;
			}
			.dot {
				width: 10px;
				height: 10px;
				border-radius: 50%;
				background: rgba(255, 255, 255, 0.5);
				border: 2px solid #000000;
				cursor: pointer;
				transition: all 0.3s ease;
			}
			.dot.active {
				background: #FBED9E;
			}
			.info-grid {
				display: grid;
				grid-template-columns: repeat(3, 1fr);
				gap: 2rem;
				margin-top: 2rem;
			}
			.info-card {
				background: #FFFFFF;
				border: 2px solid #000000;
				border-radius: 20px;
				padding: 1.5rem;
				transition: transform 0.3s ease, box-shadow 0.3s ease;
			}
			.info-card:hover {
				transform: translateY(-5px);
				box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
			}
			.info-card h3 {
				font-size: 1.3rem;
				font-weight: 600;
				color: #1a1f36;
				margin-bottom: 1rem;
				padding-bottom: 0.5rem;
				border-bottom: 2px solid #FBED9E;
			}
			.info-card p {
				font-size: 0.95rem;
				line-height: 1.5;
				color: #4a5568;
			}
			.info-card .contact-detail {
				margin: 0.5rem 0;
				display: flex;
				align-items: center;
				gap: 0.5rem;
			}
			.info-card .contact-detail span:first-child {
				font-weight: 600;
				color: #1a1f36;
			}
			footer {
				background: #000000;
				border-top: 2px solid #000000;
				text-align: center;
				padding: 1.5rem;
				margin-top: auto;
				width: 100%;
			}
			footer p {
				margin: 0;
				font-size: 11px;
				color: #FFFFFF;
				line-height: 1.4;
			}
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
				.auth-buttons {
					flex-wrap: wrap;
					justify-content: center;
					width: 100%;
				}
				.user-nav ul {
					justify-content: center;
					flex-wrap: wrap;
				}
				main {
					padding: 1rem;
				}
				.slide img {
					height: 250px;
				}
				.info-grid {
					grid-template-columns: 1fr;
					gap: 1rem;
				}
				.slider-btn {
					width: 30px;
					height: 30px;
					font-size: 16px;
				}
			}
			@media (max-width: 480px) {
				.auth-btn, .user-nav ul li a {
					padding: 0.5rem 1rem;
					font-size: 0.85rem;
				}
				
				.info-card {
					padding: 1rem;
				}
				
				.info-card h3 {
					font-size: 1.1rem;
				}
				
				footer {
					padding: 1rem;
				}
			}
		</style>
	</head>
	<body>
		<header>
			<a href="index.php" class="logo-link">
				<img src="resourse/logo.png" alt="Логотип">
			</a>
			<div class="auth-buttons">
				<?php 
					if(!isset($_SESSION['user_id']))
					{echo '
							<a href="login.php" class="auth-btn login-btn">Вход</a>
							<a href="register.php" class="auth-btn register-btn">Регистрация</a>';}
					elseif ($_SESSION['admin'] == 1)
					{echo '
							<a href="admin.php" class="auth-btn applicat-btn">Панель Заявок</a>
							<a href="?index=1" name="index" class="btn-exit">Выход</a>';}
					else 
					{echo '
						<nav class="user-nav">
							<ul>
								<li><a href="index.php" class="act">Главная</a></li>
							</ul>
						</nav>
							<a href="history.php" class="auth-btn lk-btn">Личный кабинет</a> 
							<a href="create.php" class="auth-btn crt-btn">Создание заявки</a> ';}?>
			</div>
		</header>
		<main>
			<div class="slider-container">
				<div class="slider" id="slider">
					<div class="slide">
						<img src="resourse/slide1.jpg" alt="Слайд 1">
					</div>
					<div class="slide">
						<img src="resourse/slide2.jpg" alt="Слайд 2">
					</div>
					<div class="slide">
						<img src="resourse/slide3.jpg" alt="Слайд 3">
					</div>
					<div class="slide">
						<img src="resourse/slide2.jpg" alt="Слайд 4">
					</div>
					<div class="slide">
						<img src="resourse/slide2.jpg" alt="Слайд 5">
					</div>
				</div>
				<button class="slider-btn prev" onclick="prevSlide()">❮</button>
				<button class="slider-btn next" onclick="nextSlide()">❯</button>
				<div class="slider-dots" id="dots"></div>
			</div>
			<div class="info-grid">
				<div class="info-card">
					<h3>О организации</h3>
					<p>Наша компания занимается обслуживанием программного обеспечения 1С каждого клиента. Мы предоставляем полный спектр услуг по внедрению, настройке и сопровождению продуктов 1С.</p>
				</div>
				<div class="info-card">
					<h3>О партнерах</h3>
					<p>Мы сотрудничаем только с проверенными поставщиками программного обеспечения и передаем его нашим клиентам. Наши партнеры - лидеры рынка IT-услуг.</p>
				</div>
				<div class="info-card">
					<h3>Контакты</h3>
					<div class="contact-detail">
						<span>Адрес:</span>
						<span>г. Пенза, ул. Ленина, д.10</span>
					</div>
					<div class="contact-detail">
						<span>Телефон:</span>
						<span>+7 (4812) 44-54-91</span>
					</div>
					<div class="contact-detail">
						<span>Email:</span>
						<span>penza@rarus.ru</span>
					</div>
					<div class="contact-detail">
						<span>Режим работы:</span>
						<span>Пн-Пт: 8:00 - 18:00</span>
					</div>
				</div>
			</div>
		</main>
		<footer>
			<p>© 2026 1С-Ракурс. Все права защищены.</p>
		</footer>
		<script>
			let currentSlide = 0;
			const slides = document.querySelectorAll('.slide');
			const totalSlides = slides.length;
			const slider = document.getElementById('slider');
			const dotsContainer = document.getElementById('dots');
			function createDots() {
				for (let i = 0; i < totalSlides; i++) {
					const dot = document.createElement('div');
					dot.classList.add('dot');
					if (i === currentSlide) dot.classList.add('active');
					dot.onclick = () => goToSlide(i);
					dotsContainer.appendChild(dot);
				}
			}
			function updateDots() {
				const dots = document.querySelectorAll('.dot');
				dots.forEach((dot, index) => {
					if (index === currentSlide) {
						dot.classList.add('active');
					} else {
						dot.classList.remove('active');
					}
				});
			}
			function goToSlide(index) {
				currentSlide = index;
				slider.style.transform = `translateX(-${currentSlide * 100}%)`;
				updateDots();
			}
			function nextSlide() {
				currentSlide = (currentSlide + 1) % totalSlides;
				goToSlide(currentSlide);
			}
			function prevSlide() {
				currentSlide = (currentSlide - 1 + totalSlides) % totalSlides;
				goToSlide(currentSlide);
			}
			let autoSlide = setInterval(nextSlide, 5000)
			const sliderContainer = document.querySelector('.slider-container');
			sliderContainer.addEventListener('mouseenter', () => {clearInterval(autoSlide);});
			sliderContainer.addEventListener('mouseleave', () => {autoSlide = setInterval(nextSlide, 5000);});
			createDots();
			goToSlide(0);
		</script>
	</body>
</html>