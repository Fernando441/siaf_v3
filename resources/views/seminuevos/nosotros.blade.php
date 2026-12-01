<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Nosotros | JetVan</title>

    <style>
        :root {
            --green: #54ed46;
            --green-dark: #39ce31;
            --dark: #101317;
            --dark-card: #191e24;
            --gray: #777;
            --light: #f5f6f7;
            --white: #fff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: var(--light);
            color: #242831;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */

        .header {
            background: var(--dark);
            height: 75px;
        }

        .navbar {
            max-width: 1200px;
            width: 90%;
            height: 100%;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .logo {
            color: white;
            font-size: 28px;
            font-weight: 900;
        }

        .logo span {
            color: var(--green);
        }

        .nav-links {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        .nav-links a {
            color: white;
            font-size: 13px;
            transition: .3s;
        }

        .nav-links a:hover {
            color: var(--green);
        }

        .btn-green {
            background: var(--green);
            color: var(--dark);
            padding: 12px 22px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            transition: .3s;
        }

        .btn-green:hover {
            background: var(--green-dark);
        }

        /* HERO */

        .about-hero {
            background:
                radial-gradient(circle at 80% 40%, rgba(84, 237, 70, .13), transparent 35%),
                var(--dark);

            padding: 100px 20px;
            text-align: center;
        }

        .about-hero .tag {
            color: var(--green);
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 4px;
            margin-bottom: 20px;
        }

        .about-hero h1 {
            color: white;
            font-size: 48px;
            margin-bottom: 20px;
        }

        .about-hero h1 span {
            color: var(--green);
        }

        .about-hero p {
            max-width: 650px;
            margin: auto;
            color: #aaa;
            font-size: 15px;
            line-height: 1.9;
        }

        .hero-line {
            width: 55px;
            height: 4px;
            background: var(--green);
            margin: 30px auto 0;
            border-radius: 10px;
        }

        /* QUIENES SOMOS */

        .about-section {
            max-width: 1150px;
            width: 90%;
            margin: 90px auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            align-items: center;
        }

        .about-image {
            height: 380px;
            border-radius: 15px;
            overflow: hidden;
            background: #ddd;
        }

        .about-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .section-tag {
            color: var(--green-dark);
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 15px;
        }

        .about-text h2 {
            font-size: 34px;
            color: var(--dark);
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .about-text h2 span {
            color: var(--green-dark);
        }

        .about-text p {
            color: #777;
            font-size: 14px;
            line-height: 1.9;
            margin-bottom: 15px;
        }

        /* ACTIVIDADES */

        .services-section {
            background: var(--dark);
            padding: 85px 20px;
        }

        .services-container {
            max-width: 1150px;
            margin: auto;
        }

        .services-heading {
            text-align: center;
            margin-bottom: 50px;
        }

        .services-heading span {
            color: var(--green);
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 3px;
        }

        .services-heading h2 {
            color: white;
            font-size: 34px;
            margin-top: 15px;
        }

        .services-heading p {
            color: #999;
            font-size: 14px;
            margin-top: 15px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .service-card {
            background: var(--dark-card);
            padding: 35px 25px;
            border-radius: 12px;
            border: 1px solid #292e34;
            transition: .3s;
        }

        .service-card:hover {
            transform: translateY(-7px);
            border-color: var(--green);
        }

        .service-icon {
            width: 55px;
            height: 55px;
            background: rgba(84, 237, 70, .12);
            color: var(--green);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 27px;
            margin-bottom: 25px;
        }

        .service-card h3 {
            color: white;
            font-size: 18px;
            margin-bottom: 15px;
        }

        .service-card p {
            color: #999;
            font-size: 13px;
            line-height: 1.8;
        }

        /* MISION Y VISION */

        .mission-section {
            max-width: 1100px;
            width: 90%;
            margin: 90px auto;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .mission-card {
            padding: 40px;
            background: white;
            border-radius: 12px;
            border-left: 5px solid var(--green);
            box-shadow: 0 5px 25px rgba(0, 0, 0, .05);
        }

        .mission-card h2 {
            color: var(--dark);
            font-size: 25px;
            margin-bottom: 20px;
        }

        .mission-card p {
            color: #777;
            font-size: 14px;
            line-height: 1.9;
        }

        .mission-card .mission-icon {
            font-size: 30px;
            margin-bottom: 20px;
        }

        /* VALORES */

        .values-section {
            background: #eceff0;
            padding: 85px 20px;
        }

        .values-container {
            max-width: 1150px;
            margin: auto;
        }

        .values-heading {
            text-align: center;
            margin-bottom: 45px;
        }

        .values-heading span {
            color: var(--green-dark);
            font-size: 12px;
            letter-spacing: 3px;
            font-weight: bold;
        }

        .values-heading h2 {
            color: var(--dark);
            font-size: 34px;
            margin-top: 15px;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .value-card {
            background: white;
            padding: 30px 20px;
            text-align: center;
            border-radius: 10px;
            transition: .3s;
        }

        .value-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .06);
        }

        .value-card .icon {
            font-size: 30px;
            color: var(--green-dark);
            margin-bottom: 20px;
        }

        .value-card h3 {
            font-size: 16px;
            margin-bottom: 12px;
        }

        .value-card p {
            color: #888;
            font-size: 12px;
            line-height: 1.7;
        }

        /* POR QUE ELEGIRNOS */

        .why-section {
            max-width: 1100px;
            width: 90%;
            margin: 90px auto;
            text-align: center;
        }

        .why-section h2 {
            font-size: 34px;
            color: var(--dark);
            margin-bottom: 15px;
        }

        .why-section>p {
            color: #888;
            font-size: 14px;
            margin-bottom: 40px;
        }

        .why-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .why-item {
            padding: 25px;
        }

        .why-item span {
            display: block;
            color: var(--green-dark);
            font-size: 35px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .why-item h3 {
            font-size: 16px;
            margin-bottom: 12px;
        }

        .why-item p {
            color: #888;
            font-size: 13px;
            line-height: 1.8;
        }

        /* CTA */

        .about-cta {
            background: var(--dark);
            padding: 65px 20px;
            text-align: center;
        }

        .about-cta h2 {
            color: white;
            font-size: 32px;
            margin-bottom: 15px;
        }

        .about-cta h2 span {
            color: var(--green);
        }

        .about-cta p {
            color: #999;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .about-cta a {
            display: inline-block;
            background: var(--green);
            color: var(--dark);
            padding: 15px 25px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            transition: .3s;
        }

        .about-cta a:hover {
            background: var(--green-dark);
        }

        /* FOOTER */

        .footer {
            background: #0b0e11;
            padding: 25px;
            text-align: center;
            color: #888;
            font-size: 12px;
        }

        .footer span {
            color: var(--green);
        }

        /* RESPONSIVE */

        @media(max-width: 850px) {

            .about-section {
                grid-template-columns: 1fr;
                gap: 35px;
            }

            .services-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .values-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .why-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {

            .navbar {
                width: 92%;
            }

            .nav-links {
                display: none;
            }

            .logo {
                font-size: 23px;
            }

            .about-hero {
                padding: 75px 20px;
            }

            .about-hero h1 {
                font-size: 34px;
            }

            .about-section {
                margin: 55px auto;
            }

            .about-image {
                height: 260px;
            }

            .about-text h2 {
                font-size: 27px;
            }

            .services-grid {
                grid-template-columns: 1fr;
            }

            .mission-section {
                grid-template-columns: 1fr;
                margin: 55px auto;
            }

            .mission-card {
                padding: 28px;
            }

            .values-grid {
                grid-template-columns: 1fr 1fr;
            }

            .values-heading h2,
            .services-heading h2,
            .why-section h2 {
                font-size: 27px;
            }

            .about-cta h2 {
                font-size: 25px;
            }
        }

        @media(max-width: 380px) {
            .values-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>


    <!-- NAVBAR -->

    <header class="header">
        <nav class="navbar">

            <a href="{{ url('seminuevos/inicio') }}" class="logo">
                Jet<span>Van</span>
            </a>

            <ul class="nav-links">
                <li><a href="{{ url('seminuevos/inicio') }}">Inicio</a></li>
                <li><a href="#nosotros">Nosotros</a></li>
                <li><a href="#servicios">Qué hacemos</a></li>
                <li><a href="#valores">Nuestros valores</a></li>
            </ul>

            <a href="{{ url('/busqueda-unidades') }}" class="btn-green">
                Ver inventario
            </a>

        </nav>
    </header>


    <!-- HERO -->

    <section class="about-hero">

        <p class="tag">CONOCE JETVAN</p>

        <h1>
            Somos <span>JetVan</span>
        </h1>

        <p>
            Somos una empresa comprometida con ofrecer soluciones
            de movilidad a través de vehículos que se adapten
            a las necesidades de nuestros clientes.
        </p>

        <div class="hero-line"></div>

    </section>


    <!-- QUIENES SOMOS -->

    <section class="about-section" id="nosotros">

        <div class="about-image">
            <img src="https://images.unsplash.com/photo-1566933293069-b55c7f326dd4?auto=format&fit=crop&w=1000&q=80"
                alt="Vehículos JetVan">
        </div>

        <div class="about-text">

            <p class="section-tag">QUIÉNES SOMOS</p>

            <h2>
                Conectamos tus necesidades con las mejores
                <span>soluciones de movilidad.</span>
            </h2>

            <p>
                En JetVan trabajamos para ofrecer alternativas
                de movilidad mediante una selección de vehículos
                que respondan a diferentes necesidades.
            </p>

            <p>
                Nuestro compromiso es brindar una experiencia
                de compra clara, cercana y confiable, acompañando
                a nuestros clientes durante su proceso de elección.
            </p>

        </div>

    </section>


    <!-- A QUE NOS DEDICAMOS -->

    <section class="services-section" id="servicios">

        <div class="services-container">

            <div class="services-heading">

                <span>LO QUE HACEMOS</span>

                <h2>¿A qué nos dedicamos?</h2>

                <p>
                    Trabajamos para ofrecer soluciones de movilidad
                    que se adapten a diferentes necesidades.
                </p>

            </div>

            <div class="services-grid">

                <article class="service-card">

                    <div class="service-icon">🚐</div>

                    <h3>Comercialización de vehículos</h3>

                    <p>
                        Ofrecemos un catálogo de unidades para que
                        nuestros clientes encuentren alternativas
                        de acuerdo con sus necesidades.
                    </p>

                </article>

                <article class="service-card">

                    <div class="service-icon">🔎</div>

                    <h3>Selección de unidades</h3>

                    <p>
                        Ponemos a disposición diferentes opciones
                        de vehículos para facilitar la búsqueda
                        de la unidad adecuada.
                    </p>

                </article>

                <article class="service-card">

                    <div class="service-icon">🤝</div>

                    <h3>Atención personalizada</h3>

                    <p>
                        Acompañamos a nuestros clientes durante
                        su proceso de compra, resolviendo dudas
                        y proporcionando información.
                    </p>

                </article>

            </div>

        </div>

    </section>


    <!-- MISION Y VISION -->

    <section class="mission-section">

        <article class="mission-card">

            <div class="mission-icon">🎯</div>

            <h2>Nuestra misión</h2>

            <p>
                Ofrecer soluciones de movilidad mediante una
                selección de vehículos y una atención orientada
                a las necesidades de nuestros clientes, buscando
                generar confianza y satisfacción en cada experiencia.
            </p>

        </article>

        <article class="mission-card">

            <div class="mission-icon">👁</div>

            <h2>Nuestra visión</h2>

            <p>
                Consolidarnos como una empresa reconocida
                en el sector automotriz por nuestra atención,
                compromiso y capacidad para ofrecer alternativas
                de movilidad a nuestros clientes.
            </p>

        </article>

    </section>


    <!-- VALORES -->

    <section class="values-section" id="valores">

        <div class="values-container">

            <div class="values-heading">

                <span>NUESTRA IDENTIDAD</span>

                <h2>Los valores que nos representan</h2>

            </div>

            <div class="values-grid">

                <article class="value-card">

                    <div class="icon">🤝</div>

                    <h3>Confianza</h3>

                    <p>
                        Construimos relaciones basadas en
                        la transparencia y el compromiso.
                    </p>

                </article>

                <article class="value-card">

                    <div class="icon">⭐</div>

                    <h3>Calidad</h3>

                    <p>
                        Buscamos ofrecer una experiencia
                        satisfactoria en cada atención.
                    </p>

                </article>

                <article class="value-card">

                    <div class="icon">💡</div>

                    <h3>Compromiso</h3>

                    <p>
                        Trabajamos con responsabilidad
                        para cumplir con nuestros clientes.
                    </p>

                </article>

                <article class="value-card">

                    <div class="icon">🚀</div>

                    <h3>Innovación</h3>

                    <p>
                        Buscamos mejorar continuamente
                        nuestros servicios y procesos.
                    </p>

                </article>

            </div>

        </div>

    </section>


    <!-- POR QUE ELEGIRNOS -->

    <section class="why-section">

        <h2>¿Por qué elegir JetVan?</h2>

        <p>
            Queremos que encontrar tu próximo vehículo
            sea una experiencia sencilla.
        </p>

        <div class="why-grid">

            <article class="why-item">

                <span>01</span>

                <h3>Variedad de unidades</h3>

                <p>
                    Diferentes alternativas para encontrar
                    el vehículo que estás buscando.
                </p>

            </article>

            <article class="why-item">

                <span>02</span>

                <h3>Atención cercana</h3>

                <p>
                    Te acompañamos y orientamos durante
                    tu proceso de compra.
                </p>

            </article>

            <article class="why-item">

                <span>03</span>

                <h3>Compromiso contigo</h3>

                <p>
                    Trabajamos para ofrecerte información
                    y atención de calidad.
                </p>

            </article>

        </div>

    </section>


    <!-- CTA -->

    <section class="about-cta">

        <h2>
            Encuentra tu próximo <span>vehículo.</span>
        </h2>

        <p>
            Explora nuestro inventario y descubre las unidades disponibles.
        </p>

        <a href="{{ url('/busqueda-unidades') }}">
            Explorar inventario →
        </a>

    </section>


    <!-- FOOTER -->

    <footer class="footer">

        <p>
            © 2026 <span>JetVan</span>.
            Todos los derechos reservados.
        </p>

    </footer>


</body>

</html>