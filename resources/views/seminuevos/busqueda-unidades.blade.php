
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Venta Seminuevos JetVan</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            color: #292936;
            background: #fff;
        }

        /* HERO */

        .hero {
            position: relative;
            min-height: 480px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 70px 20px 35px;
            background: #151820;
        }

        /* Collage de vehículos */

        .hero-gallery {
            position: absolute;
            inset: 0;
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            grid-template-rows: repeat(2, 1fr);
            gap: 3px;
            opacity: .65;
        }

        .hero-gallery img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            min-width: 0;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, .60);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 850px;
            text-align: center;
        }

        .hero h1 {
            font-size: clamp(32px, 5vw, 43px);
            font-weight: 800;
            color: white;
            margin-bottom: 30px;
        }

        .hero h1 span {
            color: #60ff49;
        }

.search-box {
    background: #fff;
    border-radius: 16px;
    padding: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    max-width: 520px;
    margin: 0 auto 55px;
    box-shadow: 0 5px 15px rgba(0,0,0,.2);
}

.search-box input {
    flex: 1;
    width: 100%;
    height: 42px;
    border: 1px solid #e5e5e5;
    border-radius: 9px;
    padding: 0 15px;
    background: #fff;
    color: #444;
    font-size: 14px;
    outline: none;
    transition: .3s;
}
        /* PESTAÑAS */

        .vehicle-tabs {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-bottom: 18px;
        }

        .vehicle-tabs button {
            border: none;
            background: transparent;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            padding: 8px 0;
            border-bottom: 2px solid transparent;
        }

        .vehicle-tabs button.active {
            color: #f15a32;
            border-color: #f15a32;
        }

        /* BUSCADOR */

        .search-box {
            background: white;
            border-radius: 15px;
            padding: 10px;
            display: flex;
            align-items: center;
            gap: 7px;
            width: 100%;
            max-width: 520px;
            margin: 0 auto 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,.2);
        }

        .search-box select {
            flex: 1;
            min-width: 0;
            height: 38px;
            border: 1px solid #e5e5e5;
            border-radius: 8px;
            padding: 0 10px;
            background: white;
            color: #444;
            outline: none;
            font-size: 12px;
            cursor: pointer;
        }

        .search-button {
            width: 39px;
            height: 38px;
            border: none;
            border-radius: 8px;
            background: #60ff49;
            color: white;
            font-size: 19px;
            cursor: pointer;
        }

        .search-button:hover {
            background: #f5fd42;
        }

        /* CATEGORIAS */

        .categories {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .category {
            width: 65px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 9px;
            color: white;
            cursor: pointer;
            font-size: 12px;
        }

        .category-icon {
            width: 54px;
            height: 54px;
            border: 2px solid white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: .3s;
        }

        .category-icon svg {
            width: 33px;
            height: 33px;
            fill: white;
        }

        .category:hover .category-icon,
        .category.selected .category-icon {
            background: #f15a32;
            border-color: #f15a32;
            transform: translateY(-4px);
        }

        /* VEHICULOS DESTACADOS */

        .featured {
            padding: 38px 20px 60px;
            max-width: 1250px;
            margin: auto;
        }

        .featured-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 35px;
        }

        .featured-subtitle {
            color: #d66d53;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .featured h2 {
            font-size: 32px;
            font-weight: 800;
        }

        .featured-tabs {
            display: flex;
            gap: 12px;
        }

        .featured-tabs button {
            padding: 12px 30px;
            min-width: 108px;
            border: 1px solid transparent;
            border-radius: 8px;
            background: #f0f0f2;
            cursor: pointer;
            color: #333;
        }

        .featured-tabs button.active {
            color: #e66d50;
            border-color: #e8a393;
            background: #fff0ec;
        }

        /* TARJETAS */

        .cars-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .car-card {
            border-radius: 9px;
            overflow: hidden;
            background: white;
            box-shadow: 0 3px 15px rgba(0,0,0,.10);
            transition: .3s;
        }

        .car-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 22px rgba(0,0,0,.15);
        }

        .car-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
        }

        .car-info {
            padding: 18px;
        }

        .car-info h3 {
            font-size: 19px;
            margin-bottom: 10px;
        }

        .car-info p {
            color: #777;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .car-price {
            color: #f15a32;
            font-weight: bold;
            font-size: 20px;
        }

        .car-info button {
            margin-top: 15px;
            width: 100%;
            padding: 11px;
            border: none;
            background: #60ff49;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .car-info button:hover {
            background: #f5fd42;
            color: black;
        }

        .car-card.hidden {
            display: none;
        }

        /* RESPONSIVE */

        @media (max-width: 768px) {

            .hero {
                min-height: 530px;
                padding-top: 65px;
            }

            .hero-gallery {
                grid-template-columns: repeat(3, 1fr);
                grid-template-rows: repeat(5, 1fr);
            }

            .search-box {
                flex-wrap: wrap;
                max-width: 420px;
                margin-bottom: 40px;
            }

            .search-box select {
                flex-basis: 30%;
            }

            .categories {
                gap: 14px;
            }

            .cars-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .featured h2 {
                font-size: 27px;
            }
        }

        @media (max-width: 480px) {

            .hero {
                padding: 55px 15px 30px;
            }

            .hero h1 {
                font-size: 31px;
            }

            .vehicle-tabs {
                gap: 25px;
            }

            .search-box {
                padding: 9px;
                gap: 6px;
            }

            .search-box select {
                flex-basis: 100%;
                height: 40px;
            }

            .search-button {
                width: 100%;
            }

            .categories {
                gap: 12px;
            }

            .category {
                width: 55px;
                font-size: 11px;
            }

            .category-icon {
                width: 48px;
                height: 48px;
            }

            .featured {
                padding: 30px 15px;
            }

            .featured-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .cars-grid {
                grid-template-columns: 1fr;
            }
        }


.about-section {
  display: grid;
  grid-template-columns: 1fr 1fr;
  min-height: 560px;
  width: 100%;
  background-color: #ffffff;
}

/* Imagen a sangre completa en el lado izquierdo */
.about-image {
  width: 100%;
  height: 75%;
  overflow: hidden;
}

.about-image img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: center;
  display: block;
}

/* Contenido en el lado derecho */
.about-content-wrapper {
  display: flex;
  align-items: center;
  padding: 60px 70px;
}

.about-content {
  max-width: 500px;
}

.about-content h2 {
  font-size: 2.25rem;
  font-weight: 800;
  color: #1c1e21;
  letter-spacing: -0.02em;
  margin-bottom: 22px;
}

.lead-text {
  font-size: 0.95rem;
  font-weight: 600;
  color: #2b2e33;
  line-height: 1.75;
  margin-bottom: 22px;
}

.body-text {
  font-size: 0.85rem;
  font-weight: 400;
  color: #555a60;
  line-height: 1.8;
  margin-bottom: 28px;
}

/* Lista con íconos de verificación */
.about-list {
  list-style: none;
  margin-bottom: 34px;
}

.about-list li {
  display: flex;
  align-items: center;
  gap: 12px;
  font-size: 0.875rem;
  font-weight: 600;
  color: #2b2e33;
  margin-bottom: 14px;
}

.about-list li:last-child {
  margin-bottom: 0;
}

.about-list i {
  color: #ff4612;
  font-size: 15px;
}

/* Botón naranja */
.btn-primary {
  display: inline-block;
  background-color: #ff4612;
  color: #ffffff;
  font-size: 0.875rem;
  font-weight: 600;
  text-decoration: none;
  padding: 13px 28px;
  border-radius: 6px;
  transition: background-color 0.2s ease, transform 0.2s ease;
}

.btn-primary:hover {
  background-color: #e03808;
  transform: translateY(-1px);
}

/* Adaptación para tablets y móviles */
@media (max-width: 900px) {
  .about-section {
    grid-template-columns: 1fr;
  }

  .about-image {
    height: 380px;
  }

  .about-content-wrapper {
    padding: 45px 24px;
  }

  .about-content {
    max-width: 100%;
  }
}


.features-section {
  padding: 60px 20px 80px;
}

.container {
  max-width: 1020px;
  margin: 0 auto;
}

/* Encabezado */
.section-header {
  text-align: center;
  margin-bottom: 65px;
}

.top-icon {
  width: 56px;
  height: 56px;
  background-color: #ffffff;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
  margin-bottom: 22px;
  color: #ff4612;
  font-size: 20px;
}

.section-header h2 {
  font-size: 2.25rem;
  font-weight: 800;
  color: #1c1e21;
  letter-spacing: -0.02em;
  margin-bottom: 16px;
}

.subtitle {
  font-size: 0.95rem;
  font-weight: 600;
  color: #2b2e33;
  line-height: 1.8;
}

.highlight {
  {{-- background-color: #ff4612; --}}
  color: black;
  padding: 2px 6px;
  font-weight: 700;
}

/* Grid de características */
.features-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  column-gap: 70px;
  row-gap: 48px;
}

.feature-item {
  {{-- display: flex; --}}
  align-items: flex-start;
  gap: 24px;
}

.icon-circle {
{{--   width: 60px;
  height: 60px; --}}
  min-width: 60px;
  background-color: #ffece6;
  color: #ff4612;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 21px;
}

.feature-content h3 {
  font-size: 1.125rem;
  font-weight: 700;
  color: #1c1e21;
  margin-bottom: 10px;
}

.feature-content p {
  font-size: 0.9rem;
  color: #4a4f55;
  line-height: 1.65;
}

/* Adaptación para dispositivos móviles */
@media (max-width: 768px) {
  .section-header h2 {
    font-size: 1.75rem;
  }

  .features-grid {
    grid-template-columns: 1fr;
    row-gap: 36px;
  }
}


/* --- FOOTER --- */
.site-footer {
  background-color: #14171c;
  color: #d1d5db;
  font-family: 'Inter', 'Plus Jakarta Sans', sans-serif;
  padding: 64px 20px 28px;
  margin-top: 60px;
}

.footer-container {
  max-width: 1200px;
  margin: 0 auto;
}

.footer-grid {
  display: grid;
  grid-template-columns: 1.5fr 1fr 1fr 1.2fr;
  gap: 40px;
}

/* Marca */
.footer-logo {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
  color: #ffffff;
  font-size: 1.35rem;
  font-weight: 800;
  margin-bottom: 16px;
}

.footer-logo i {
  color: #ff4612;
  font-size: 1.4rem;
}

.footer-desc {
  font-size: 0.85rem;
  line-height: 1.65;
  color: #9ca3af;
  margin-bottom: 22px;
  max-width: 310px;
}

/* Redes sociales */
.social-links {
  display: flex;
  gap: 10px;
}

.social-links a {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  background-color: rgba(255, 255, 255, 0.08);
  color: #ffffff;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  text-decoration: none;
  font-size: 0.85rem;
  transition: background-color 0.2s ease, transform 0.2s ease;
}

.social-links a:hover {
  background-color: #ff4612;
  transform: translateY(-2px);
}

/* Columnas de enlaces */
.footer-col h3 {
  color: #ffffff;
  font-size: 0.95rem;
  font-weight: 700;
  margin-bottom: 18px;
}

.footer-col ul {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 11px;
}

.footer-col ul a {
  color: #9ca3af;
  text-decoration: none;
  font-size: 0.85rem;
  transition: color 0.2s ease;
}

.footer-col ul a:hover {
  color: #ffffff;
}

/* Lista de contacto */
.contact-list li {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  font-size: 0.85rem;
  color: #9ca3af;
  line-height: 1.5;
}

.contact-list i {
  color: #ff4612;
  margin-top: 3px;
  font-size: 0.85rem;
  width: 14px;
  text-align: center;
}

/* Barra inferior */
.footer-divider {
  border: none;
  border-top: 1px solid rgba(255, 255, 255, 0.1);
  margin: 44px 0 24px;
}

.footer-bottom {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 14px;
  font-size: 0.8rem;
  color: #9ca3af;
}

.legal-links {
  display: flex;
  gap: 20px;
  flex-wrap: wrap;
}

.legal-links a {
  color: #9ca3af;
  text-decoration: none;
  transition: color 0.2s ease;
}

.legal-links a:hover {
  color: #ffffff;
}

/* Responsivo */
@media (max-width: 900px) {
  .footer-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 32px;
  }
}

@media (max-width: 560px) {
  .footer-grid {
    grid-template-columns: 1fr;
  }

  .footer-bottom {
    flex-direction: column;
    align-items: flex-start;
  }
}
    </style>
</head>

<body>

    <!-- HERO / BUSCADOR -->

    <section class="hero">

        <!-- IMAGENES DE FONDO -->
        <div class="hero-gallery">
            <img src="{{ asset('img/seminuevos/car1.jpg') }}" alt="">
            <img src="{{ asset('img/seminuevos/car2.jpg') }}" alt="">
            <img src="{{ asset('img/seminuevos/car3.jpg') }}" alt="">
            <img src="{{ asset('img/seminuevos/car4.jpg') }}" alt="">
            <img src="{{ asset('img/seminuevos/car5.jpg') }}" alt="">

            <img src="{{ asset('img/seminuevos/car6.jpg') }}" alt="">
            <img src="{{ asset('img/seminuevos/car7.jpg') }}" alt="">
            <img src="{{ asset('img/seminuevos/car8.jpg') }}" alt="">
            <img src="{{ asset('img/seminuevos/car9.jpg') }}" alt="">
            <img src="{{ asset('img/seminuevos/car10.jpg') }}" alt="">


        </div>

        <div class="hero-content">

            <h1>Seminuevos <span>Jetvan </h1>

            <!-- TIPO DE VEHICULO -->
{{-- 
            <div class="vehicle-tabs">
                <button class="active" data-type="all">All</button>
                <button data-type="new">New</button>
                <button data-type="used">Used</button>
            </div> --}}

            <!-- FILTROS -->

            <div class="search-box">

                <div class="search-box">

                    <input 
                        type="text" 
                        id="busqueda"
                        placeholder="Buscar por el número de serie"
                    >

                    <button class="search-button" onclick="buscarAutos()">
                        &#8981;
                    </button>
                </div>
{{--                 <select id="marca">
                    <option value="">All Makes</option>
                    <option value="Toyota">Toyota</option>
                    <option value="Nissan">Nissan</option>
                    <option value="Ford">Ford</option>
                    <option value="BMW">BMW</option>
                </select>

                <select id="modelo">
                    <option value="">All Models</option>
                    <option value="Sedan">Sedan</option>
                    <option value="SUV">SUV</option>
                    <option value="Coupe">Coupe</option>
                </select>

                <select id="precio">
                    <option value="">Max Price</option>
                    <option value="300000"> $300,000</option>
                    <option value="500000"> $500,000</option>
                    <option value="1000000"> $1,000,000</option>
                </select> --}}



            </div>

            <!-- CATEGORIAS -->

            <div class="categories">

                <div class="category" data-category="Sedan">
                    <div class="category-icon">
                        <svg viewBox="0 0 64 40">
                            <path d="M8 25 L13 12 Q15 8 20 8 H43 Q48 8 51 14 L56 24 H60 V34 H54 A7 7 0 0 1 40 34 H23 A7 7 0 0 1 9 34 H4 V26 Z M19 12 L15 23 H47 L43 12 Z"/>
                            <circle cx="16" cy="34" r="5" fill="#222"/>
                            <circle cx="47" cy="34" r="5" fill="#222"/>
                        </svg>
                    </div>
                    Sedan
                </div>

                <div class="category" data-category="Coupe">
                    <div class="category-icon">
                        <svg viewBox="0 0 64 40">
                            <path d="M5 25 L13 16 L29 9 H45 L54 19 L60 24 V34 H54 A7 7 0 0 1 40 34 H23 A7 7 0 0 1 9 34 H4 V27 Z M29 12 L17 22 H49 L43 12 Z"/>
                            <circle cx="16" cy="34" r="5"/>
                            <circle cx="47" cy="34" r="5"/>
                        </svg>
                    </div>
                    Coupe
                </div>

                <div class="category" data-category="SUV">
                    <div class="category-icon">
                        <svg viewBox="0 0 64 40">
                            <path d="M7 22 L12 9 H47 L54 21 L60 24 V34 H54 A7 7 0 0 1 40 34 H23 A7 7 0 0 1 9 34 H4 V26 Z M17 12 L13 22 H49 L43 12 Z"/>
                            <circle cx="16" cy="34" r="5"/>
                            <circle cx="47" cy="34" r="5"/>
                        </svg>
                    </div>
                    SUV
                </div>

                <div class="category" data-category="Hatchback">
                    <div class="category-icon">
                        <svg viewBox="0 0 64 40">
                            <path d="M6 23 L14 12 H43 L54 20 L59 24 V34 H53 A7 7 0 0 1 39 34 H23 A7 7 0 0 1 9 34 H4 V26 Z M17 15 L12 22 H49 L42 15 Z"/>
                            <circle cx="16" cy="34" r="5"/>
                            <circle cx="46" cy="34" r="5"/>
                        </svg>
                    </div>
                    Hatchback
                </div>

{{--                 <div class="category" data-category="Convertible">
                    <div class="category-icon">
                        <svg viewBox="0 0 64 40">
                            <path d="M5 25 L15 19 H45 L55 24 L60 27 V34 H53 A7 7 0 0 1 39 34 H23 A7 7 0 0 1 9 34 H4 V27 Z M19 19 L28 13 H42 L48 19 Z"/>
                            <circle cx="16" cy="34" r="5"/>
                            <circle cx="46" cy="34" r="5"/>
                        </svg>
                    </div>
                    Convertible
                </div> --}}

            </div>

        </div>
    </section>

    <!-- FEATURED CARS -->

    <section class="featured">

        <div class="featured-header">

            <div>
                <div class="featured-subtitle"></div>
                <img src="{{ asset('theme/assets/media/logos/jetvan.png') }}"><h2>Unidades Disponibles</h2>
            </div>


        </div>

        <div class="cars-grid" style="margin-top: 10px;">

            <div class="car-card" data-status="new">
                <img style="width: 100%;" src="{{ asset('img/seminuevos/car1.jpg') }}" alt="Automóvil">
                <div class="car-info">
                    <h3>Toyota Corolla 2026</h3>
                    <p>2026 | Automático | Gasolina</p>
                    <div class="car-price">$420,000</div>
                    <a href="{{ route('unidadventa', 1) }}"><button>Ver vehículo</button></a>
                    
                </div>
            </div>
            
            <div class="car-card" data-status="used">
                <img style="width: 100%;" src="{{ asset('img/seminuevos/car2.jpg') }}" alt="Automóvil">
                <div class="car-info">
                    <h3>Ford Mustang 2023</h3>
                    <p>2023 | Automático | Gasolina</p>
                    <div class="car-price">$850,000</div>
                    <a href="{{ route('unidadventa', 2) }}"><button>Ver vehículo</button></a>
                </div>
            </div>

            <div class="car-card" data-status="new">
                <img style="width: 100%;" src="{{ asset('img/seminuevos/car4.jpg') }}" alt="Automóvil">
                <div class="car-info">
                    <h3>BMW X5 2026</h3>
                    <p>2026 | Automático | Gasolina</p>
                    <div class="car-price">$1,250,000</div>
                    <a href="{{ route('unidadventa', 3) }}"><button>Ver vehículo</button></a>
                </div>
            </div>

        </div>

        <div class="cars-grid"  style="margin-top: 10px;">

            <div class="car-card" data-status="new">
                <img style="width: 80%;" src="{{ asset('img/seminuevos/no-foto.jpg') }}" alt="Automóvil">
                <div class="car-info">
                    <h3>Toyota Corolla 2026</h3>
                    <p>2026 | Automático | Gasolina</p>
                    <div class="car-price">$420,000</div>
                    <button>Ver vehículo</button>
                </div>
            </div>

            <div class="car-card" data-status="used">
                <img style="width: 80%;" src="{{ asset('img/seminuevos/no-foto.jpg') }}" alt="Automóvil">
                <div class="car-info">
                    <h3>Ford Mustang 2023</h3>
                    <p>2023 | Automático | Gasolina</p>
                    <div class="car-price">$850,000</div>
                    <button>Ver vehículo</button>
                </div>
            </div>

            <div class="car-card" data-status="new">
                <img style="width: 80%;" src="{{ asset('img/seminuevos/no-foto.jpg') }}" alt="Automóvil">
                <div class="car-info">
                    <h3>BMW X5 2026</h3>
                    <p>2026 | Automático | Gasolina</p>
                    <div class="car-price">$1,250,000</div>
                    <button>Ver vehículo</button>
                </div>
            </div>

        </div>

        <div class="cars-grid" style="margin-top: 10px;">

            <div class="car-card" data-status="new">
                <img style="width: 80%;" src="{{ asset('img/seminuevos/no-foto.jpg') }}" alt="Automóvil">
                <div class="car-info">
                    <h3>Toyota Corolla 2026</h3>
                    <p>2026 | Automático | Gasolina</p>
                    <div class="car-price">$420,000</div>
                    <button>Ver vehículo</button>
                </div>
            </div>

            <div class="car-card" data-status="used">
                <img style="width: 80%;" src="{{ asset('img/seminuevos/no-foto.jpg') }}" alt="Automóvil">
                <div class="car-info">
                    <h3>Ford Mustang 2023</h3>
                    <p>2023 | Automático | Gasolina</p>
                    <div class="car-price">$850,000</div>
                    <button>Ver vehículo</button>
                </div>
            </div>

            <div class="car-card" data-status="new">
                <img style="width: 80%;" src="{{ asset('img/seminuevos/no-foto.jpg') }}" alt="Automóvil">
                <div class="car-info">
                    <h3>BMW X5 2026</h3>
                    <p>2026 | Automático | Gasolina</p>
                    <div class="car-price">$1,250,000</div>
                    <button>Ver vehículo</button>
                </div>
            </div>

        </div>
    </section>

<section class="features-section">
    <div class="container">
      
      <!-- Encabezado de la sección -->
      <header class="section-header">
        <div class="top-icon">
          <i class="fa-solid fa-car"></i>
        </div>
        <h2>Acerca de nosotros</h2>
        <p class="subtitle">
          <span class="highlight">Servicio de venta</span>
        </p>
      </header>

      <!-- Cuadrícula de 2 columnas -->
      <div class="features-grid">
        
        <!-- Elemento 1 -->
        <div class="feature-item">
          <div class="icon-circle">
            <i class="fa-solid fa-trophy"></i>
          </div>
          <div class="feature-content">
            <h3>AUTOS UTILITARIOS</h3>
            <p>Cualquier marca, tipo, segmento y gama de unidades.</p>
          </div>
        </div>

        <!-- Elemento 2 -->
        <div class="feature-item">
          <div class="icon-circle">
            <i class="fa-solid fa-gem"></i>
          </div>
          <div class="feature-content">
            <h3>VEHÍCULOS ESPECIALES</h3>
            <p>Conforme a especificación del cliente, inclusive requerimientos de patrullas a municipios y gobiernos estatales.</p>
          </div>
        </div>

        <!-- Elemento 3 -->
        <div class="feature-item">
          <div class="icon-circle">
            <i class="fa-solid fa-user-gear"></i>
          </div>
          <div class="feature-content">
            <h3>VENTA DE VEHÍCULOS USADOS</h3>
            <p>Garantizados y en funcionamientos, todos los impuestos al corriente y con planes de financiamiento.</p>
          </div>
        </div>


      </div>
    </div>
  </section>


<footer class="site-footer">
  <div class="footer-container">
    
    <!-- Fila superior: 4 columnas -->
    <div class="footer-grid">
      
      <!-- Columna 1: Marca y descripción -->
      <div class="footer-brand">
        <a href="#" class="footer-logo">
          <!-- Puedes reemplazar este span por tu <img> del logo en blanco -->
          <i class="fa-solid fa-car-side"></i>
          <span>Jet Van</span>
        </a>
        <p class="footer-desc">
          Compra, vende o financia tu próximo auto con total seguridad, garantía mecánica y atención personalizada en cada paso.
        </p>
        <div class="social-links">
          <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
          <a href="#" aria-label="X / Twitter"><i class="fa-brands fa-x-twitter"></i></a>
          <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
          <a href="#" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
        </div>
      </div>

      <!-- Columna 2: Navegación -->
      <div class="footer-col">
        <h3>Explorar</h3>
        <ul>
          <li><a href="#">Catálogo de autos</a></li>
          <li><a href="#">Seminuevos certificados</a></li>
          <li><a href="#">Vende o cambia tu auto</a></li>
          <li><a href="#">Simulador de crédito</a></li>
          <li><a href="#">Agendar servicio</a></li>
        </ul>
      </div>

      <!-- Columna 3: Empresa -->
      <div class="footer-col">
        <h3>Empresa</h3>
        <ul>
          <li><a href="#">Sobre nosotros</a></li>
          <li><a href="#">Sucursales y sedes</a></li>
          <li><a href="#">Preguntas frecuentes</a></li>
          <li><a href="#">Blog automotriz</a></li>
          <li><a href="#">Contacto</a></li>
        </ul>
      </div>

      <!-- Columna 4: Contacto y Horarios -->
      <div class="footer-col">
        <h3>Contacto</h3>
        <ul class="contact-list">
          <li>
            <i class="fa-solid fa-location-dot"></i>
            <span>Av. Vallarta 4520, Guadalajara, Jal.</span>
          </li>
          <li>
            <i class="fa-solid fa-phone"></i>
            <span>33 1234 5678</span>
          </li>
          <li>
            <i class="fa-solid fa-envelope"></i>
            <span>contacto@jetvan.com.mx</span>
          </li>
          <li>
            <i class="fa-regular fa-clock"></i>
            <span>Lun - Sáb: 9:00 AM - 7:00 PM</span>
          </li>
        </ul>
      </div>

    </div>

    <!-- Línea divisoria -->
    <hr class="footer-divider">

    <!-- Barra inferior: Copyright y legales -->
    <div class="footer-bottom">
      <p class="copyright">© 2026 Jet Van. Todos los derechos reservados.</p>
      <div class="legal-links">
        <a href="#">Aviso de privacidad</a>
        <a href="#">Términos y condiciones</a>
        <a href="#">Política de cookies</a>
      </div>
    </div>

  </div>
</footer>

    <script>

        // Seleccionar categoría de vehículo

        document.querySelectorAll('.category').forEach(category => {

            category.addEventListener('click', function() {

                document.querySelectorAll('.category').forEach(item => {
                    item.classList.remove('selected');
                });

                this.classList.add('selected');

                document.getElementById('modelo').value =
                    this.dataset.category;

            });

        });


        // Filtro New / Used de la sección de vehículos

        document.querySelectorAll('.featured-tabs button').forEach(button => {

            button.addEventListener('click', function() {

                document.querySelectorAll('.featured-tabs button')
                    .forEach(item => item.classList.remove('active'));

                this.classList.add('active');

                const filter = this.dataset.filter;

                document.querySelectorAll('.car-card').forEach(car => {

                    car.classList.toggle(
                        'hidden',
                        car.dataset.status !== filter
                    );

                });

            });

        });


        // Pestañas superiores

        document.querySelectorAll('.vehicle-tabs button').forEach(button => {

            button.addEventListener('click', function() {

                document.querySelectorAll('.vehicle-tabs button')
                    .forEach(item => item.classList.remove('active'));

                this.classList.add('active');

            });

        });


        // Buscador

        function buscarAutos() {

            const marca = document.getElementById('marca').value;
            const modelo = document.getElementById('modelo').value;
            const precio = document.getElementById('precio').value;

            console.log({
                marca: marca,
                modelo: modelo,
                precio: precio
            });

            alert('Filtros seleccionados:\n' +
                'Marca: ' + (marca || 'Todas') + '\n' +
                'Modelo: ' + (modelo || 'Todos') + '\n' +
                'Precio máximo: ' + (precio || 'Sin límite'));

        }

    </script>

</body>
</html>
