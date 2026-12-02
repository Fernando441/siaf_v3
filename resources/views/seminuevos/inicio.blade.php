<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SemiNuevos | JetVan</title>
    <link rel="stylesheet" href="styles.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        /* CONFIGURACIÓN GENERAL */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #242631;
            background: #fff;
        }

        :root {
            --green: #54ed46;
            --green-dark: #36c72e;
            --dark: #101317;
            --gray: #f5f6f7;
        }

        .container {
            width: 85%;
            max-width: 1250px;
            margin: auto;
        }

        .section-padding {
            padding: 100px 0;
        }

        a {
            text-decoration: none;
        }

        /* NAVEGACIÓN */
        .header {
            width: 100%;
            background: #101317;
            position: absolute;
            top: 0;
            left: 0;
            z-index: 100;
        }

        .navbar {
            height: 75px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: white;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .logo span {
            color: var(--green);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 35px;
        }

        .nav-links a {
            color: #fff;
            font-size: 13px;
            transition: .3s;
        }

        .nav-links a:hover {
            color: var(--green);
        }

        /* BOTONES */
        .btn {
            display: inline-block;
            padding: 13px 25px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: .3s;
            text-align: center;
        }

        .btn-green {
            color: #101317;
            background: var(--green);
        }

        .btn-green:hover {
            background: var(--green-dark);
            transform: translateY(-3px);
        }

        .btn-outline {
            color: white;
            border: 1px solid white;
        }

        .btn-outline:hover {
            color: #101317;
            background: white;
        }

        .btn-dark {
            color: white;
            background: var(--dark);
        }

        .btn-dark:hover {
            background: #303943;
        }

        /* PORTADA HERO */
        .hero {
            min-height: 700px;
            height: 100vh;
            max-height: 900px;
            background-image:
                url("https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=2000&q=90");
            background-size: cover;
            background-position: center;
            position: relative;
            display: flex;
            align-items: center;
            padding-top: 75px;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background:
                linear-gradient(90deg,
                    rgba(0, 0, 0, .88),
                    rgba(0, 0, 0, .50),
                    rgba(0, 0, 0, .15));
        }

        .hero-content {
            position: relative;
            z-index: 2;
            width: 85%;
            max-width: 1250px;
            margin: auto;
            color: white;
            animation: appear 1s ease;
        }

        .hero-tag {
            color: var(--green);
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .hero-content h1 {
            font-size: clamp(40px, 5.5vw, 72px);
            line-height: 1.15;
            max-width: 750px;
            margin: 20px 0;
            font-weight: 800;
        }

        .hero-content h1 span {
            color: var(--green);
        }

        .hero-content p {
            max-width: 550px;
            color: #e0e0e0;
            font-size: 16px;
            line-height: 1.9;
            margin-bottom: 30px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .hero-bottom {
            position: absolute;
            bottom: 30px;
            left: 7.5%;
            right: 7.5%;
            z-index: 2;
            display: flex;
            justify-content: space-between;
            color: white;
            font-size: 12px;
            letter-spacing: 3px;
            border-top: 1px solid rgba(255, 255, 255, .3);
            padding-top: 20px;
        }

        /* PRESENTACIÓN */
        .about {
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 70px;
        }

        .about-image {
            position: relative;
        }

        .about-image img {
            width: 100%;
            height: 430px;
            object-fit: cover;
            border-radius: 12px;
            box-shadow: 15px 15px 0 var(--green);
        }

        .section-tag {
            color: #43d938;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .about-content h2,
        .section-heading h2,
        .featured-heading h2 {
            font-size: 36px;
            line-height: 1.3;
            margin: 15px 0;
            font-weight: 800;
        }

        .about-content h2 span {
            color: #45dc39;
        }

        .about-content p {
            color: #737780;
            line-height: 1.9;
            font-size: 14px;
            margin-bottom: 18px;
        }

        .about-content .btn {
            margin-top: 15px;
        }

        /* BENEFICIOS */
        .benefits {
            background: var(--gray);
        }

        .section-heading {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 50px;
        }

        .section-heading p {
            color: #777;
            font-size: 14px;
            line-height: 1.8;
        }

        .benefit-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .benefit-card {
            background: white;
            padding: 40px 30px;
            border-radius: 12px;
            text-align: center;
            transition: .3s;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .04);
        }

        .benefit-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, .08);
        }

        .benefit-icon {
            width: 65px;
            height: 65px;
            margin: 0 auto 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #e5ffe2;
            color: #36c72e;
            border-radius: 50%;
            font-size: 27px;
            font-weight: 700;
        }

        .benefit-card h3 {
            font-size: 19px;
            margin-bottom: 12px;
        }

        .benefit-card p {
            color: #777;
            font-size: 13px;
            line-height: 1.8;
        }

        /* VEHÍCULOS DESTACADOS */
        .featured-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
        }

        .featured-heading p {
            color: #777;
            font-size: 14px;
        }

        .vehicle-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .vehicle-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .08);
            transition: .3s;
        }

        .vehicle-card:hover {
            transform: translateY(-8px);
        }

        .vehicle-card img {
            width: 100%;
            height: 230px;
            object-fit: cover;
        }

        .vehicle-info {
            padding: 25px;
        }

        .vehicle-type {
            color: #39ce30;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
        }

        .vehicle-info h3 {
            font-size: 19px;
            margin: 12px 0;
        }

        .vehicle-info p {
            color: #777;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 20px;
        }

        .vehicle-info a {
            color: #2fc72a;
            font-size: 13px;
            font-weight: 700;
        }

        /* LLAMADO A LA ACCIÓN */
        .cta {
            background:
                linear-gradient(rgba(10, 14, 18, .88),
                    rgba(10, 14, 18, .88)),
                url("https://images.unsplash.com/photo-1489824904134-891ab64532f1?auto=format&fit=crop&w=1800&q=85");
            background-size: cover;
            background-position: center;
            padding: 100px 20px;
            text-align: center;
            color: white;
        }

        .cta-content {
            max-width: 700px;
            margin: auto;
        }

        .cta-content span {
            color: var(--green);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 3px;
        }

        .cta-content h2 {
            font-size: 40px;
            margin: 20px 0;
        }

        .cta-content p {
            color: #ddd;
            margin-bottom: 30px;
            font-size: 14px;
            line-height: 1.8;
        }


        /* FOOTER */
        .footer {
            background: #101317;
            color: white;
            padding-top: 65px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 60px;
            padding-bottom: 50px;
        }

        .footer-brand p {
            max-width: 350px;
            color: #aaa;
            font-size: 13px;
            line-height: 1.9;
            margin-top: 20px;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .footer-links h3 {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #aaa;
            font-size: 13px;
            transition: .3s;
        }

        .footer-links a:hover {
            color: var(--green);
        }

        .footer-bottom {
            border-top: 1px solid #292d31;
            padding: 20px;
            text-align: center;
            color: #888;
            font-size: 12px;
        }

        /* ANIMACIONES */
        @keyframes appear {
            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */
        @media (max-width: 900px) {
            .container {
                width: 90%;
            }

            .nav-links {
                gap: 15px;
            }

            .about {
                gap: 35px;
            }

            .benefit-grid,
            .vehicle-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .footer-content {
                gap: 30px;
            }
        }

        @media (max-width: 650px) {
            .navbar {
                height: auto;
                min-height: 75px;
                flex-wrap: wrap;
                gap: 15px;
                padding: 15px 0;
            }

            .logo {
                font-size: 24px;
            }

            .nav-links {
                order: 3;
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
                gap: 15px;
            }

            .nav-links a {
                font-size: 11px;
            }

            .navbar>.btn {
                padding: 10px 14px;
                font-size: 11px;
            }

            .hero {
                min-height: 680px;
                height: 90vh;
            }

            .hero-content {
                width: 90%;
            }

            .hero-content h1 {
                font-size: 42px;
            }

            .hero-content p {
                font-size: 14px;
            }

            .hero-bottom {
                font-size: 9px;
                letter-spacing: 1px;
            }

            .section-padding {
                padding: 65px 0;
            }

            .about {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .about-image img {
                height: 300px;
            }

            .about-content h2,
            .section-heading h2,
            .featured-heading h2 {
                font-size: 29px;
            }

            .benefit-grid,
            .vehicle-grid {
                grid-template-columns: 1fr;
            }

            .featured-heading {
                align-items: flex-start;
                flex-direction: column;
                gap: 20px;
            }

            .vehicle-card img {
                height: 220px;
            }

            .cta-content h2 {
                font-size: 30px;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 35px;
            }
        }

        /* CARRUSEL DE CATEGORÍAS */
        .categories {
            background: #f7f8f9;
            overflow: hidden;
        }

        .categories-heading {
            width: 85%;
            max-width: 1250px;
            margin: 0 auto 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 25px;
        }

        .categories-heading h2 {
            font-size: 36px;
            font-weight: 800;
            margin: 12px 0;
            color: #242631;
        }

        .categories-heading p {
            font-size: 14px;
            color: #777;
        }

        /* CONTENEDOR */
        .carousel-container {
            width: 85%;
            max-width: 1250px;
            margin: auto;

            display: flex;
            align-items: center;
            gap: 15px;
        }

        .carousel-wrapper {
            width: 100%;
            overflow: hidden;
        }

        .carousel-track {
            display: flex;
            gap: 22px;
            transition: transform .5s ease;
            will-change: transform;
        }

        /* TARJETAS */
        .category-card {
            position: relative;
            flex: 0 0 calc((100% - 44px) / 3);

            height: 390px;
            overflow: hidden;
            border-radius: 14px;
            cursor: pointer;
        }

        .category-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;

            transition: transform .6s ease;
        }

        .category-card:hover img {
            transform: scale(1.1);
        }

        /* DEGRADADO */
        .category-card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(to top,
                    rgba(0, 0, 0, .92),
                    rgba(0, 0, 0, .35) 45%,
                    rgba(0, 0, 0, .05));
        }

        /* CONTENIDO */
        .category-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            padding: 28px;
            z-index: 2;
            color: white;
        }

        .category-overlay span {
            display: inline-block;
            color: #54ed46;

            font-size: 12px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .category-overlay h3 {
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .category-overlay p {
            color: #ddd;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .category-overlay a {
            display: inline-block;
            color: #54ed46;
            font-size: 13px;
            font-weight: 700;
            transition: .3s;
        }

        .category-overlay a:hover {
            color: white;
            transform: translateX(5px);
        }

        /* FLECHAS */
        .carousel-btn {
            flex-shrink: 0;
            width: 45px;
            height: 45px;
            border: none;
            border-radius: 50%;
            background: #101317;
            color: white;
            font-size: 18px;
            cursor: pointer;
            transition: .3s;
            z-index: 5;
        }

        .carousel-btn:hover {
            background: #54ed46;
            color: #101317;
        }

        .carousel-btn:disabled {
            opacity: .3;
            cursor: not-allowed;
        }

        /* INDICADORES */
        .carousel-indicators {
            display: flex;
            justify-content: center;
            gap: 9px;

            margin-top: 30px;
        }

        .carousel-indicators button {
            width: 9px;
            height: 9px;
            border: none;
            border-radius: 50%;
            background: #ccc;
            cursor: pointer;
            transition: .3s;
        }

        .carousel-indicators button.active {
            width: 28px;
            border-radius: 10px;
            background: #54ed46;
        }

        /* TABLETS */
        @media (max-width: 900px) {
            .category-card {
                flex: 0 0 calc((100% - 22px) / 2);
                height: 350px;
            }
        }

        /* CELULARES */
        @media (max-width: 650px) {
            .categories-heading {
                flex-direction: column;
                align-items: flex-start;
                width: 90%;
            }

            .categories-heading h2 {
                font-size: 28px;
            }

            .carousel-container {
                width: 90%;
                gap: 8px;
            }

            .category-card {
                flex: 0 0 100%;
                height: 360px;
            }

            .carousel-btn {
                width: 35px;
                height: 35px;
                font-size: 14px;
            }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const track = document.getElementById('carouselTrack');
            const prevBtn = document.getElementById('prevBtn');
            const nextBtn = document.getElementById('nextBtn');
            const indicators = document.getElementById('carouselIndicators');

            if (!track || !prevBtn || !nextBtn || !indicators) return;
            const cards = Array.from(track.children);
            let currentIndex = 0;
            let autoPlay;
            function getVisibleCards() {
                if (window.innerWidth <= 650) return 1;
                if (window.innerWidth <= 900) return 2;
                return 3;
            }
            function getMaxIndex() {
                return Math.max(0, cards.length - getVisibleCards());
            }
            function updateCarousel() {
                const cardWidth = cards[0].getBoundingClientRect().width;
                const gap = parseFloat(getComputedStyle(track).gap) || 0;
                const position = currentIndex * (cardWidth + gap);
                track.style.transform = `translateX(-${position}px)`;
                prevBtn.disabled = currentIndex === 0;
                nextBtn.disabled = currentIndex >= getMaxIndex();
                indicators.querySelectorAll('button').forEach((button, index) => {
                    button.classList.toggle('active', index === currentIndex);
                });
            }

            function createIndicators() {
                indicators.innerHTML = '';
                for (let i = 0; i <= getMaxIndex(); i++) {
                    const button = document.createElement('button');
                    button.setAttribute('aria-label', `Ir a posición ${i + 1}`);
                    button.addEventListener('click', () => {
                        currentIndex = i;
                        updateCarousel();
                        restartAutoPlay();
                    });
                    indicators.appendChild(button);
                }
            }
            function nextSlide() {
                currentIndex = currentIndex >= getMaxIndex()
                    ? 0
                    : currentIndex + 1;
                updateCarousel();
            }
            function prevSlide() {
                currentIndex = currentIndex <= 0
                    ? getMaxIndex()
                    : currentIndex - 1;
                updateCarousel();
            }
            function startAutoPlay() {
                autoPlay = setInterval(nextSlide, 4000);
            }
            function stopAutoPlay() {
                clearInterval(autoPlay);
            }
            function restartAutoPlay() {
                stopAutoPlay();
                startAutoPlay();
            }
            nextBtn.addEventListener('click', () => {
                nextSlide();
                restartAutoPlay();
            });
            prevBtn.addEventListener('click', () => {
                prevSlide();
                restartAutoPlay();
            });

            const carousel = document.querySelector('.carousel-container');
            carousel.addEventListener('mouseenter', stopAutoPlay);
            carousel.addEventListener('mouseleave', startAutoPlay);
            window.addEventListener('resize', () => {
                currentIndex = Math.min(currentIndex, getMaxIndex());
                createIndicators();
                updateCarousel();
            });
            createIndicators();
            updateCarousel();
            startAutoPlay();
        });
    </script>
</head>

<body>
    <!-- NAVEGACIÓN -->
    <header class="header">
        <nav class="navbar container">
            <a href="#" class="logo">
                Jet<span>Van</span>
            </a>
            <ul class="nav-links">
                <li><a href="{{ route('seminuevos.nosotros') }}">Nosotros</a></li>
                <!-- <li><a href="#beneficios">Beneficios</a></li>
                <li><a href="#vehiculos">Vehículos</a></li> -->
                <li><a href="{{ route('seminuevos.contacto') }}">Contacto</a></li>
            </ul>
            <a href="{{ route('seminuevos.catalogo-unidades') }}" class="btn btn-green">
                Ver inventario
            </a>
        </nav>
    </header>

    <!-- PORTADA PRINCIPAL -->
    <main>
        <section class="hero" id="inicio">
            <div class="hero-overlay"></div>
            <div class="hero-content">
                <span class="hero-tag">BIENVENIDO A JETVAN</span>
                <h1>
                    Encuentra el vehículo
                    <span>que va contigo.</span>
                </h1>
                <p>
                    Descubre nuestra selección de vehículos seminuevos.
                    Calidad, confianza y opciones para cada estilo de vida.
                </p>
                <div class="hero-buttons">
                    <a href="{{ route('seminuevos.catalogo-unidades') }}" class="btn btn-green">
                        Explorar inventario
                    </a>
                    <a href="{{ route('seminuevos.nosotros') }}" class="btn btn-outline">
                        Conócenos
                    </a>
                </div>
            </div>
            <div class="hero-bottom">
                <span>CALIDAD</span>
                <span>CONFIANZA</span>
                <span>EXPERIENCIA</span>
            </div>
        </section>

        <!-- PRESENTACIÓN -->
        <section class="about section-padding" id="nosotros">
            <div class="about-image">
                <img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1000&q=85"
                    alt="Vehículo de JetVan">
            </div>
            <div class="about-content">
                <span class="section-tag">CONOCE JETVAN</span>
                <h2>
                    Tu próximo vehículo
                    <span>comienza aquí.</span>
                </h2>
                <p>
                    En JetVan buscamos ofrecerte una experiencia sencilla
                    al momento de encontrar tu próximo vehículo.
                </p>
                <p>
                    Contamos con diferentes opciones de vehículos
                    seminuevos para que encuentres el que mejor se adapte
                    a tus necesidades y preferencias.
                </p>
            </div>
        </section>

        <!-- BENEFICIOS -->
        <section class="benefits section-padding" id="beneficios">
            <div class="section-heading">
                <span class="section-tag">¿POR QUÉ ELEGIRNOS?</span>
                <h2>Una mejor experiencia al elegir tu vehículo</h2>
                <p>
                    Queremos acompañarte durante el proceso de encontrar
                    el vehículo ideal.
                </p>
            </div>
            <div class="benefit-grid">
                <article class="benefit-card">
                    <div class="benefit-icon">✓</div>
                    <h3>Calidad</h3>
                    <p>
                        Una selección de vehículos seminuevos
                        para diferentes necesidades.
                    </p>
                </article>
                <article class="benefit-card">
                    <div class="benefit-icon">◆</div>
                    <h3>Variedad</h3>
                    <p>
                        Diferentes modelos y estilos para encontrar
                        el vehículo que buscas.
                    </p>
                </article>
                <article class="benefit-card">
                    <div class="benefit-icon">★</div>
                    <h3>Atención personalizada</h3>
                    <p>
                        Te orientamos para que conozcas las opciones
                        disponibles.
                    </p>
                </article>
            </div>
        </section>

        <!-- CATEGORÍAS DE VEHÍCULOS -->
        <section class="categories section-padding" id="vehiculos">
            <div class="categories-heading">
                <div>
                    <span class="section-tag">EXPLORA NUESTRO INVENTARIO</span>
                    <h2>Encuentra el vehículo ideal para ti</h2>
                    <p>
                        Descubre nuestras diferentes categorías de vehículos seminuevos.
                    </p>
                </div>
                <a href="{{ route('seminuevos.catalogo-unidades') }}" class="btn btn-green">
                    Ver inventario
                </a>
            </div>
            <div class="carousel-container">
                <button class="carousel-btn prev" id="prevBtn" aria-label="Anterior">
                    &#10094;
                </button>
                <div class="carousel-wrapper">
                    <div class="carousel-track" id="carouselTrack">
                        <!-- SEDAN -->
                        <article class="category-card">
                            <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=900&q=85"
                                alt="Vehículo sedán">
                            <div class="category-overlay">
                                <span>01</span>
                                <h3>Sedanes</h3>
                                <p>Elegancia y comodidad para cada viaje.</p>
                                <a href="{{ route('seminuevos.catalogo-unidades') }}?tipo=sedan">
                                    Explorar categoría →
                                </a>
                            </div>
                        </article>
                        <!-- SUV -->
                        <article class="category-card">
                            <img src="https://images.unsplash.com/photo-1519641471654-76ce0107ad1b?auto=format&fit=crop&w=900&q=85"
                                alt="Vehículo SUV">
                            <div class="category-overlay">
                                <span>02</span>
                                <h3>SUV</h3>
                                <p>Espacio, comodidad y versatilidad.</p>
                                <a href="{{ route('seminuevos.catalogo-unidades') }}?tipo=suv">
                                    Explorar categoría →
                                </a>
                            </div>
                        </article>
                        <!-- PICKUP -->
                        <article class="category-card">
                            <img src="https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=900&q=85"
                                alt="Camioneta Pickup">
                            <div class="category-overlay">
                                <span>03</span>
                                <h3>Pickups</h3>
                                <p>Fuerza y capacidad para cualquier desafío.</p>
                                <a href="{{ route('seminuevos.catalogo-unidades') }}?tipo=pickup">
                                    Explorar categoría →
                                </a>
                            </div>
                        </article>
                        <!-- COUPE -->
                        <article class="category-card">
                            <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=900&q=85"
                                alt="Vehículo coupé">
                            <div class="category-overlay">
                                <span>04</span>
                                <h3>Coupés</h3>
                                <p>Diseño deportivo y personalidad.</p>
                                <a href="{{ route('seminuevos.catalogo-unidades') }}?tipo=coupe">
                                    Explorar categoría →
                                </a>
                            </div>
                        </article>
                        <!-- HATCHBACK -->
                        <article class="category-card">
                            <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&w=900&q=85"
                                alt="Vehículo hatchback">
                            <div class="category-overlay">
                                <span>05</span>
                                <h3>Hatchbacks</h3>
                                <p>Practicidad y estilo en cada recorrido.</p>
                                <a href="{{ route('seminuevos.catalogo-unidades') }}?tipo=hatchback">
                                    Explorar categoría →
                                </a>
                            </div>
                        </article>
                    </div>
                </div>
                <button class="carousel-btn next" id="nextBtn" aria-label="Siguiente">
                    &#10095;
                </button>
            </div>
            <div class="carousel-indicators" id="carouselIndicators"></div>
        </section>

        <!-- LLAMADO A LA ACCIÓN -->
        <section class="cta">
            <div class="cta-content">
                <span>ES MOMENTO DE ELEGIR</span>
                <h2>Tu próximo vehículo te está esperando.</h2>
                <p>
                    Explora nuestro inventario y encuentra
                    una opción para ti.
                </p>
                <a href="{{ route('seminuevos.catalogo-unidades') }}" class="btn btn-green">
                    Explorar inventario
                </a>
            </div>
        </section>
    </main>

    <!-- PIE DE PÁGINA -->
    <footer class="footer" id="contacto">
        <div class="footer-content container">
            <div class="footer-brand">
                <a href="#" class="logo">
                    Jet<span>Van</span>
                </a>
                <p>
                    Encuentra tu próximo vehículo con JetVan.
                    Conoce nuestras opciones de seminuevos.
                </p>
            </div>
            <div class="footer-links">
                <h3>Navegación</h3>
                <a href="{{ route('seminuevos.inicio') }}">Inicio</a>
                <a href="{{ route('seminuevos.nosotros') }}">Nosotros</a>
            </div>
            <div class="footer-links">
                <h3>Contacto</h3>
                <a href="{{ route('seminuevos.contacto') }}">Contacto</a>
                <a href="{{ route('seminuevos.catalogo-unidades') }}">Ver vehículos</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2026 JetVan. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>

</html>