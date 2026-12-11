	</div> <!-- Закрываем container, который открывается в header.php -->
	
	<footer class="bg-dark text-white pt-5 pb-4 mt-5 flex-shrink-0">
		<div class="container">
			<div class="row">
				<!-- Колонка 1: О портале -->
				<div class="col-md-4 mb-4">
					<h5 class="fw-bold mb-3">🍰 Кондитерский Портал</h5>
					<p class="text-muted small">
						Платформа для начинающих кондитеров, клиентов и поставщиков. 
						Мы помогаем развиваться, находить клиентов и закупать ингредиенты напрямую.
					</p>
				</div>
				
				<!-- Колонка 2: Навигация -->
				<div class="col-md-4 mb-4">
					<h5 class="fw-bold mb-3">Разделы</h5>
					<ul class="list-unstyled">
						<!-- Ссылка ведет на страницу каталога -->
						<li class="mb-2"><a href="catalog.php" class="text-muted text-decoration-none">Каталог товаров</a></li>
						<li class="mb-2"><a href="confectioners.php" class="text-muted text-decoration-none">Наши кондитеры</a></li>
						<li class="mb-2"><a href="suppliers.php" class="text-muted text-decoration-none">Поставщики</a></li>
						<li class="mb-2"><a href="events.php" class="text-muted text-decoration-none">Мастер-классы</a></li>
						<li><a href="regulations.php" class="text-muted text-decoration-none">Нормативная база</a></li>
					</ul>
				</div>
				
				<!-- Колонка 3: Контакты -->
				<div class="col-md-4 mb-4">
					<h5 class="fw-bold mb-3">Свяжитесь с нами</h5>
					<ul class="list-unstyled text-muted small">
						<li class="mb-2"><i class="bi bi-envelope me-2"></i> support@cake-portal.ru</li>
						<li class="mb-2"><i class="bi bi-telephone me-2"></i> +7 (800) 555-35-35</li>
						<li class="mb-2"><i class="bi bi-geo-alt me-2"></i> г. Москва, ул. Сладкая, д. 1</li>
					</ul>
					<div class="mt-3">
						<a href="#" class="text-white fs-5 me-3"><i class="bi bi-telegram"></i></a>
						<a href="#" class="text-white fs-5 me-3"><i class="bi bi-whatsapp"></i></a>
						<a href="#" class="text-white fs-5"><i class="bi bi-vk"></i></a>
					</div>
				</div>
			</div>
			
			<hr class="border-secondary">
			
			<div class="row align-items-center">
				<div class="col-md-6 text-center text-md-start">
					<p class="mb-0 text-muted small">&copy; <?=date('Y')?> Кондитерский Портал. Все права защищены.</p>
				</div>
				<div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
					<a href="#" class="text-muted text-decoration-none small me-3">Пользовательское соглашение</a>
					<a href="#" class="text-muted text-decoration-none small">Политика конфиденциальности</a>
				</div>
			</div>
		</div>
	</footer>
</body>
</html>