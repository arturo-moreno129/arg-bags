<header class="site-header">
    <div class="container header-inner">
        <a href="#" class="brand">
            <img src="assets/images/logo-arg.svg" alt="Arg-Bags logo" class="brand-logo">
            <span class="brand-text">Arg-Bags</span>
        </a>
        <nav class="main-nav">
            <a href="#shop">Tienda</a>
            <a href="#collections">Colecciones</a>
            <a href="#about">Nosotros</a>
            <a href="#contact">Contacto</a>
        </nav>
        <a href="#contact" class="button button-icon">🛍</a>
    </div>
</header>

<main>
    <section class="hero" id="home">
        <div class="container hero-grid">
            <div class="hero-copy">
                <span class="eyebrow">Minimalismo moderno</span>
                <h1>Lleva tu <span class="highlight">mundo</span></h1>
                <p>Bolsos premium diseñados para el explorador urbano moderno. Donde la funcionalidad se encuentra con un diseño atemporal.</p>
                <div class="hero-actions">
                    <a href="#collections" class="button button-primary">Ver colección</a>
                    <a href="#about" class="button button-secondary">Descubrir más</a>
                </div>
            </div>
            <div class="hero-image card-hover">
                <img src="assets/images/togBagCAt.png" alt="Mochila Arg-Bags" loading="lazy">
            </div>
        </div>
    </section>

    <section class="featured" id="collections">
        <div class="container section-heading">
            <div>
                <h2>Colección destacada</h2>
                <p>Essentials seleccionados para elevar tu día a día.</p>
            </div>
        </div>
        <div class="container cards-grid">
            <?php foreach ($products as $product): ?>
                <article class="product-card card-hover">
                    <div class="product-image">
                        <img src="<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['name']); ?>" loading="lazy">
                    </div>
                    <div class="product-info">
                        <div>
                            <h3><?= htmlspecialchars($product['name']); ?></h3>
                            <p><?= htmlspecialchars($product['description']); ?></p>
                        </div>
                        <span class="price"><?= htmlspecialchars($product['price']); ?></span>
                    </div>
                    <a href="#contact" class="button button-small">Ver detalles</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="why-choose" id="about">
        <div class="container section-heading center">
            <div>
                <h2>¿Por qué elegir Arg-Bags?</h2>
                <p>Calidad y sostenibilidad en cada detalle.</p>
            </div>
        </div>
        <div class="container features-grid">
            <article class="feature-card card-hover">
                <div class="feature-icon">🛡</div>
                <h4>Garantía vitalicia</h4>
                <p>Diseñados para durar con una cobertura integral.</p>
            </article>
            <article class="feature-card card-hover">
                <div class="feature-icon">🚚</div>
                <h4>Envío gratis</h4>
                <p>Envío gratuito en pedidos superiores a $100.</p>
            </article>
            <article class="feature-card card-hover">
                <div class="feature-icon">🍃</div>
                <h4>Sostenibles</h4>
                <p>Materiales ecológicos y fabricación ética.</p>
            </article>
            <article class="feature-card card-hover">
                <div class="feature-icon">🏅</div>
                <h4>Calidad premium</h4>
                <p>Elaborados con atención al detalle y los mejores materiales.</p>
            </article>
        </div>
    </section>
</main>

<footer class="site-footer" id="contact">
    <div class="container footer-grid">
        <div>
            <p class="brand footer-brand">Arg-Bags</p>
            <p>Bolsos premium para la vida moderna.</p>
        </div>
        <div>
            <p class="footer-title">Tienda</p>
            <a href="#collections">Mochilas</a>
            <a href="#collections">Bolsos tote</a>
            <a href="#collections">Mensajeros</a>
            <a href="#collections">Accesorios</a>
        </div>
        <div>
            <p class="footer-title">Empresa</p>
            <a href="#about">Sobre nosotros</a>
            <a href="#about">Sostenibilidad</a>
            <a href="#about">Trabaja con nosotros</a>
            <a href="#contact">Contacto</a>
        </div>
        <div>
            <p class="footer-title">Síguenos</p>
            <div class="social-links">
                <a href="#">Instagram</a>
                <a href="#">Facebook</a>
                <a href="#">Twitter</a>
            </div>
        </div>
    </div>
    <div class="container footer-bottom">
        <p>© 2026 Arg-Bags. Todos los derechos reservados.</p>
        <div>
            <a href="#">Política de privacidad</a>
            <a href="#">Términos de servicio</a>
        </div>
    </div>
</footer>
