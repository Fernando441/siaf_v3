<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>JetVan | Vehículos Seminuevos</title>

  <style>
    :root {
      --green: #54ed46;
      --green-dark: #39ce31;
      --dark: #101317;
      --dark-soft: #191e24;
      --gray: #aeb4bc;
      --light: #f4f5f6;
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
      color: #242831;
      background: #fff;
    }

    a {
      text-decoration: none;
    }

    button {
      font-family: inherit;
    }

    /* NAVEGACION */

    .header {
      width: 100%;
      height: 72px;
      background: var(--dark);
      position: relative;
      z-index: 100;
    }

    .navbar {
      max-width: 1250px;
      width: 88%;
      height: 100%;
      margin: auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 25px;
    }

    .logo {
      color: white;
      font-size: 28px;
      font-weight: 900;
      letter-spacing: -1.5px;
    }

    .logo span {
      color: var(--green);
    }

    .nav-links {
      display: flex;
      align-items: center;
      list-style: none;
      gap: 32px;
    }

    .nav-links a {
      color: #ddd;
      font-size: 13px;
      transition: .3s;
    }

    .nav-links a:hover {
      color: var(--green);
    }

    .btn {
      display: inline-flex;
      justify-content: center;
      align-items: center;
      padding: 13px 22px;
      border-radius: 7px;
      font-size: 13px;
      font-weight: bold;
      cursor: pointer;
      transition: .3s;
      border: none;
    }

    .btn-green {
      background: var(--green);
      color: #101317;
    }

    .btn-green:hover {
      background: var(--green-dark);
      transform: translateY(-2px);
    }

    .btn-outline {
      color: white;
      border: 1px solid #aaa;
      background: transparent;
    }

    .btn-outline:hover {
      background: white;
      color: var(--dark);
    }

    /* HERO PRINCIPAL */

    .hero {
      position: relative;
      min-height: 570px;
      display: flex;
      align-items: center;
      overflow: hidden;
      background: #101317;
      padding: 70px 8%;
    }

    .hero-gallery {
      position: absolute;
      inset: 0;
      display: grid;
      grid-template-columns: repeat(5, 1fr);
      grid-template-rows: repeat(2, 1fr);
      gap: 3px;
      opacity: .55;
    }

    .hero-gallery img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .hero::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(90deg,
          rgba(5, 8, 10, .97) 0%,
          rgba(5, 8, 10, .85) 40%,
          rgba(5, 8, 10, .35) 100%);
    }

    .hero-content {
      position: relative;
      z-index: 2;
      max-width: 650px;
      width: 100%;
    }

    .hero-label {
      color: var(--green);
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 3px;
      margin-bottom: 20px;
    }

    .hero h1 {
      color: white;
      font-size: clamp(38px, 5.5vw, 65px);
      line-height: 1.08;
      font-weight: 900;
      letter-spacing: -2px;
      margin-bottom: 22px;
    }

    .hero h1 span {
      color: var(--green);
    }

    .hero-description {
      color: #d0d2d4;
      font-size: 15px;
      line-height: 1.8;
      max-width: 490px;
      margin-bottom: 28px;
    }

    .hero-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
    }

    .hero-bottom {
      position: absolute;
      bottom: 0;
      left: 8%;
      right: 8%;
      z-index: 3;
      border-top: 1px solid rgba(255, 255, 255, .25);
      display: flex;
      justify-content: space-between;
      padding: 18px 0;
      color: white;
      font-size: 10px;
      letter-spacing: 3px;
      font-weight: bold;
    }

    /* CATALOGO DE VEHICULOS */

    .featured {
      padding: 75px 6%;
      max-width: 1400px;
      margin: auto;
    }

    .featured-header {
      display: flex;
      justify-content: space-between;
      align-items: end;
      flex-wrap: wrap;
      gap: 20px;
      margin-bottom: 35px;
    }

    .featured-subtitle {
      color: #42c936;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 2px;
      margin-bottom: 10px;
    }

    .featured-header h2 {
      color: #15191e;
      font-size: clamp(27px, 4vw, 36px);
      font-weight: 900;
    }

    .featured-description {
      color: #777;
      font-size: 14px;
      margin-top: 10px;
    }

    .inventory-count {
      color: #777;
      font-size: 13px;
    }

    .inventory-count strong {
      color: #222;
    }

    /* BUSCADOR */

    .search-panel {
      display: flex;
      align-items: center;
      gap: 12px;
      background: #f5f6f7;
      border: 1px solid #e5e7e9;
      border-radius: 10px;
      padding: 14px;
      margin-bottom: 35px;
    }

    .search-panel input {
      flex: 1;
      min-width: 0;
      height: 44px;
      padding: 0 15px;
      border: 1px solid #ddd;
      border-radius: 7px;
      background: white;
      outline: none;
      font-size: 14px;
    }

    .search-panel input:focus {
      border-color: var(--green-dark);
    }

    .search-panel button {
      height: 44px;
      padding: 0 25px;
      border: none;
      border-radius: 7px;
      background: var(--green);
      color: #101317;
      font-weight: bold;
      cursor: pointer;
      transition: .3s;
    }

    .search-panel button:hover {
      background: var(--green-dark);
    }

    /* TARJETAS DE VEHICULOS */

    .cars-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 25px;
    }

    .car-card {
      background: white;
      border: 1px solid #e9eaec;
      border-radius: 12px;
      overflow: hidden;
      transition: .3s;
    }

    .car-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, .10);
      border-color: #d7d7d7;
    }

    .car-image {
      width: 100%;
      height: 230px;
      background: #eceeef;
      overflow: hidden;
      position: relative;
    }

    .car-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
      transition: .4s;
    }

    .car-card:hover .car-image img {
      transform: scale(1.05);
    }

    .car-tag {
      position: absolute;
      top: 14px;
      left: 14px;
      background: var(--green);
      color: #101317;
      padding: 7px 12px;
      border-radius: 5px;
      font-size: 10px;
      font-weight: 800;
      text-transform: uppercase;
    }

    .car-info {
      padding: 20px;
    }

    .car-info h3 {
      color: #171b20;
      font-size: 19px;
      margin-bottom: 12px;
    }

    .car-details {
      display: flex;
      flex-wrap: wrap;
      gap: 9px;
      color: #777;
      font-size: 12px;
      padding-bottom: 15px;
      border-bottom: 1px solid #eee;
    }

    .car-prices {
      color: #20252b;
      font-size: 23px;
      font-weight: 900;
      margin-top: 15px;
    }

    .car-info .car-button {
      display: flex;
      justify-content: center;
      align-items: center;
      width: 100%;
      padding: 13px;
      margin-top: 17px;
      border: none;
      border-radius: 7px;
      background: var(--dark);
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: .3s;
    }

    .car-info .car-button:hover {
      background: var(--green);
      color: #101317;
    }

    /* PAGINACION */

    .pagination-container {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 15px;
      margin-top: 45px;
    }

    .pagination {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }

    .pagination button {
      min-width: 42px;
      height: 42px;
      padding: 0 12px;
      border: 1px solid #ddd;
      border-radius: 7px;
      background: white;
      color: #333;
      font-size: 14px;
      cursor: pointer;
      transition: .3s;
    }

    .pagination button:hover:not(:disabled) {
      border-color: var(--green);
      background: #edffeb;
    }

    .pagination button.active {
      background: var(--green);
      border-color: var(--green);
      color: #101317;
      font-weight: bold;
    }

    .pagination button:disabled {
      opacity: .35;
      cursor: not-allowed;
    }

    .pagination-info {
      color: #888;
      font-size: 12px;
    }

    .no-results {
      display: none;
      text-align: center;
      padding: 55px 20px;
      background: #f6f7f8;
      border-radius: 10px;
      color: #777;
      grid-column: 1 / -1;
    }

    .no-results h3 {
      color: #222;
      margin-bottom: 10px;
    }

    /* RESPONSIVE */

    @media (max-width: 900px) {

      .nav-links {
        gap: 15px;
      }

      .cars-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }

      .hero {
        min-height: 520px;
      }
    }

    @media (max-width: 650px) {

      .header {
        height: auto;
      }

      .navbar {
        width: 92%;
        min-height: 70px;
        flex-wrap: wrap;
        justify-content: space-between;
        padding: 12px 0;
      }

      .logo {
        font-size: 24px;
      }

      .nav-links {
        order: 3;
        width: 100%;
        justify-content: space-between;
        gap: 8px;
        padding: 12px 0 5px;
        overflow-x: auto;
      }

      .nav-links a {
        font-size: 11px;
        white-space: nowrap;
      }

      .navbar>.btn {
        padding: 10px 13px;
        font-size: 11px;
      }

      .hero {
        min-height: 530px;
        padding: 55px 6% 80px;
      }

      .hero h1 {
        font-size: 42px;
        letter-spacing: -1.5px;
      }

      .hero-description {
        font-size: 13px;
      }

      .hero-bottom {
        left: 6%;
        right: 6%;
        font-size: 8px;
        letter-spacing: 1px;
      }

      .featured {
        padding: 50px 5%;
      }

      .featured-header {
        align-items: start;
      }

      .cars-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .car-image {
        height: 230px;
      }

      .search-panel {
        flex-direction: column;
        align-items: stretch;
      }

      .search-panel input,
      .search-panel button {
        width: 100%;
      }

      .footer-content {
        grid-template-columns: 1fr;
        gap: 35px;
      }
    }

    @media (max-width: 380px) {

      .hero h1 {
        font-size: 35px;
      }

      .hero-gallery {
        grid-template-columns: repeat(3, 1fr);
      }

      .hero-gallery img:nth-child(n+7) {
        display: none;
      }
    }

    /* FOOTER */

    .footer {
      background: var(--dark);
      color: white;
      padding-top: 60px;
    }

    .footer-content {
      width: 88%;
      max-width: 1250px;
      margin: auto;
      display: grid;
      grid-template-columns: 2fr 1fr 1fr;
      gap: 50px;
      padding-bottom: 50px;
    }

    .footer-brand p {
      max-width: 350px;
      color: #aaa;
      font-size: 13px;
      line-height: 1.9;
      margin-top: 18px;
    }

    .footer-links {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .footer-links h3 {
      font-size: 15px;
      margin-bottom: 8px;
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
      padding: 22px;
      text-align: center;
      color: #888;
      font-size: 12px;
    }

    /* ===== CATÁLOGO JETVAN ===== */

    .catalog-section {
      padding: 65px 7%;
      background: #f4f6f4;
      font-family: 'Poppins', sans-serif;
    }

    /* ENCABEZADO */

    .catalog-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 35px;
      gap: 20px;
    }

    .section-label {
      color: #35d936;
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 3px;
    }

    .catalog-header h2 {
      color: #15191c;
      font-size: 32px;
      font-weight: 800;
      margin: 10px 0;
    }

    .catalog-header p {
      color: #737a7d;
      font-size: 14px;
      margin: 0;
    }

    .catalog-counter {
      background: #15191c;
      color: white;
      padding: 15px 25px;
      border-radius: 12px;
      display: flex;
      flex-direction: column;
      border-left: 4px solid #43e83f;
    }

    .catalog-counter strong {
      color: #43e83f;
      font-size: 27px;
    }

    .catalog-counter span {
      font-size: 11px;
      color: #c6caca;
    }

    /* GRID */

    .cars-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 25px;
    }

    /* TARJETAS */

    .car-cards {
      background: #ffffff;
      border-radius: 15px;
      overflow: hidden;
      border: 1px solid #e7eae7;
      box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
      transition: all .3s ease;
    }

    .car-cards:hover {
      transform: translateY(-7px);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
      border-color: #43e83f;
    }

    /* IMAGEN */

    .car-image {
      height: 210px;
      position: relative;
      overflow: hidden;
      background: #e9ece9;
    }

    .car-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform .5s ease;
    }

    .car-cards:hover .car-image img {
      transform: scale(1.07);
    }

    /* ETIQUETA DE MARCA */

    .car-tag {
      position: absolute;
      top: 15px;
      left: 15px;
      background: #43e83f;
      color: #101510;
      font-size: 10px;
      font-weight: 900;
      letter-spacing: 1px;
      padding: 8px 13px;
      border-radius: 5px;
    }

    /* INFORMACIÓN */

    .car-info {
      padding: 22px;
    }

    .car-category {
      color: #39d83a;
      font-size: 10px;
      font-weight: 800;
      letter-spacing: 2px;
    }

    .car-info h3 {
      color: #171b1e;
      font-size: 19px;
      font-weight: 800;
      margin: 8px 0 18px;
    }

    /* MODELOS */

    .car-details {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 13px 0;
      border-top: 1px solid #edf0ed;
      border-bottom: 1px solid #edf0ed;
    }

    .car-details span {
      color: #858b8d;
      font-size: 11px;
      font-weight: 600;
    }

    .car-details strong {
      color: #242a2c;
      font-size: 13px;
    }

    /* PRECIO */

    .car-price {
      background: #171c1f;
      padding: 16px;
      margin-top: 17px;
      border-radius: 9px;
      border-left: 4px solid #43e83f;
    }

    .car-price span {
      display: block;
      color: #b7c0bc;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 1px;
      margin-bottom: 7px;
    }

    .car-price strong {
      display: block;
      color: #43e83f;
      font-size: 23px;
      font-weight: 800;
    }

    .car-price small {
      font-size: 11px;
      color: white;
    }

    .car-price p {
      color: #d2d7d3;
      font-size: 11px;
      margin: 5px 0 0;
    }

    /* RESPONSIVE */

    @media (max-width: 992px) {
      .cars-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 600px) {
      .catalog-section {
        padding: 40px 5%;
      }

      .catalog-header {
        flex-direction: column;
        align-items: flex-start;
      }

      .catalog-header h2 {
        font-size: 25px;
      }

      .cars-grid {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .car-image {
        height: 220px;
      }

      .catalog-counter {
        width: 100%;
        box-sizing: border-box;
      }
    }
  </style>
</head>

<body>
  <!-- NAVEGACION -->
  <header class="header">
    <nav class="navbar">
      <a class="logo">
        Jet<span>Van</span>
      </a>
      <ul class="nav-links">
        <li><a href="{{ route('seminuevos.inicio', ['id' => $id]) }}">Inicio</a></li>
        <li><a href="{{ route('seminuevos.nosotros', ['id' => $id]) }}">Nosotros</a></li>
        <!-- <li><a href="#beneficios">Beneficios</a></li>
        <li><a href="#vehiculos">Vehículos</a></li> -->
        <li><a href="{{ route('seminuevos.contacto', ['id' => $id]) }}">Contacto</a></li>
      </ul>
      <a href="{{ route('seminuevos.contacto', ['id' => $id]) }}" class="btn btn-green">
        Escribenos
      </a>
    </nav>
    <!-- HERO PRINCIPAL -->
    <section class="hero" id="inicio">
      <div class="hero-gallery">
        <img src="{{ asset('img/seminuevos/aveo.jpg') }}" alt="">
        @if ($id == 2472087)
          <img src="{{ asset('img/seminuevos/moto.jpg') }}" alt="">
        @else
          <img src="{{ asset('img/seminuevos/Np300.png') }}" alt="">
        @endif
        <img src="{{ asset('img/seminuevos/car3.jpg') }}" alt="">
        <img src="{{ asset('img/seminuevos/car4.jpg') }}" alt="">
        <img src="{{ asset('img/seminuevos/Urvan.jpg') }}" alt="">
        <img src="{{ asset('img/seminuevos/car6.jpg') }}" alt="">
        @if ($id == 2472087)
          <img src="{{ asset('img/seminuevos/Cuatrimoto.png') }}" alt="">
        @else
          <img src="{{ asset('img/seminuevos/car7.jpg') }}" alt="">
        @endif

        <img src="{{ asset('img/seminuevos/Frontier.jpg') }}" alt="">
        <img src="{{ asset('img/seminuevos/Duty.jpg') }}" alt="">
        @if ($id == 2472087)
          <img src="{{ asset('img/seminuevos/FlotaMotos.png') }}" alt="">
        @else
          <img src="{{ asset('img/seminuevos/car10.jpg') }}" alt="">
        @endif

      </div>
      <div class="hero-content">
        <div class="hero-label">
          CATALOGO DE JETVAN
        </div>
        <h1>
          Encuentra el vehículo
          <span>que va contigo.</span>
        </h1>
        <p class="hero-description">
          Descubre nuestra selección de vehículos seminuevos.
          Calidad, confianza y opciones para cada estilo de vida.
        </p>
        <div class="hero-actions">
          <a href="{{ route('seminuevos.nosotros', ['id' => $id]) }}" class="btn btn-green">
            Conócenos
          </a>
        </div>
      </div>
    </section>
    <!-- CATALOGO DE VEHICULOS -->
    <main>
      <section class="featured" id="vehiculos">
        <div class="featured-header">
          <div>
            <div class="featured-subtitle">
              CONSULTA NUESTRO INVENTARIO..
            </div>
            <h2>Vehículos disponibles</h2>
            <p class="featured-description">
              Encuentra el vehículo ideal para ti.
            </p>
          </div>
        </div>

        <!-- BUSCADOR POR NUMERO DE SERIE -->
        <div class="search-panel">
          <input type="text" id="busqueda" placeholder="Buscar por número de serie...">
          <button type="button" onclick="buscarAutos()">
            Buscar vehículo
          </button>

          <!-- <img src="{{ asset('img/seminuevos/Mantenimiento.png') }}"> -->
        </div>
        <!-- TARJETAS DE VEHICULOS -->
        <div class="cars-grid" id="carsGrid">
          @forelse($catalogo_unidades as $unidad)
            <div class="car-card" data-serie="{{ $unidad->serie }}">

              <div class="car-image">

                @if ($unidad->vehiculo == 'VERSA SENSE TM' || $unidad->vehiculo == 'VERSA SENSE CVT' || $unidad->vehiculo == ' VERSA SENSE TM')
                  <img src="{{ asset('img/seminuevos/versa.jpg') }}">
                  <span class="car-tag">DISPONIBLE</span>

                @elseif (
                    in_array($unidad->vehiculo, [
                      'AVEO 4 PTAS PAQ D LS',
                      'AVEO LS PAQ A TM',
                      'AVEO LS PAQ B AT',
                      'AVEO LS PAQ K TM',
                      ' AVEO 4 PUERTAS LS PAQ A',
                      'AVEO LS MANUAL A'
                    ])
                  )
                  <img src="{{ asset('img/seminuevos/aveo.jpg') }}">
                  <span class="car-tag">DISPONIBLE</span>

                @elseif ($unidad->vehiculo == 'LOGAN INTENS TM')
                  <img src="{{ asset('img/seminuevos/logan.png') }}">
                  <span class="car-tag">DISPONIBLE</span>

                @elseif (
                    in_array($unidad->vehiculo, [
                      'MG5 SEDAN COM EXCITE 1.5 LTS',
                      'MG5 SEDAN COM EXCITE 1.5 LTS AT'
                    ])
                  )
                  <img src="{{ asset('img/seminuevos/mg5.png') }}">
                  <span class="car-tag">DISPONIBLE</span>

                @elseif ($unidad->vehiculo == 'ONIX LS PAQ A')
                  <img src="{{ asset('img/seminuevos/onix.png') }}">
                  <span class="car-tag">DISPONIBLE</span>
                @endif

              </div>

              <div class="car-info">
                <h3>
                  {{ $unidad->vehiculo }}
                  {{ $unidad->modelo }}
                </h3>
                <div class="car-details">
                  <!-- <span>{{ $unidad->transmision }}</span> -->
                  <span>{{ $unidad->transmision }}</span>
                  <!-- <span>{{ $unidad->estado }}</span> -->
                </div>
                <div class="car-prices">
                  ${{ number_format($unidad->precio_publico, 2) }} MX
                </div>
                <a href="{{ route('seminuevos.ver-unidad', ['tipo' => $id, 'id' => $unidad->id]) }}" class="car-button">
                  Ver vehículo
                </a>
              </div>
            </div>
          @empty
          @endforelse
          <div class="no-results" id="noResults" style="display: none;">
            <h3>Unidad no disponible.</h3>
            <p>
              Favor de ingresar otro número de serie para consultar disponibilidad.
            </p>
          </div>
        </div>

        <!-- PAGINACION -->
        <div class="pagination-container" id="paginationContainer">
          <div class="pagination" id="pagination"></div>
          <p class="pagination-info" id="paginationInfo"></p>
        </div>
      </section>
    </main>
    <!-- CATÁLOGO INFORMATIVO DE VEHÍCULOS -->
    <section class="catalog-section" id="cars">
      <div class="cars-grid">
        @if ($id == 2472087)
          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/aveo.jpg') }}" alt="Chevrolet Aveo">
              <span class="car-tag">CHEVROLET</span>
            </div>
            <div class="car-info">
              <span class="car-category">SEDÁN</span>
              <h3>CHEVROLET AVEO</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2020 - 2021</strong>
              </div>
              <div class="car-price">
                <span>RANGO DE PRECIOS</span>
                <strong>$0 <small>MXN</small></strong>
                <p>Hasta $0 MXN</p>
              </div>
            </div>
          </div>

          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/RAM 1500.png') }}" alt="Chevrolet Onix">
              <span class="car-tag">RAM</span>
            </div>
            <div class="car-info">
              <span class="car-category">PICKUP</span>
              <h3>RAM 1500</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2021</strong>
              </div>
              <div class="car-price">
                <span>RANGO DE PRECIOS</span>
                <strong>$0 <small>MXN</small></strong>
                <p>Hasta $0 MXN</p>
              </div>
            </div>
          </div>

          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/CHEVROLET SILVERADO.png') }}" alt="MG 5">
              <span class="car-tag">CHEVROLET</span>
            </div>
            <div class="car-info">
              <span class="car-category">PICKUP</span>
              <h3>CHEVROLET SILVERADO</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2020</strong>
              </div>
              <div class="car-price">
                <span>RANGO DE PRECIOS</span>
                <strong>$0 <small>MXN</small></strong>
                <p>Hasta $0 MXN</p>
              </div>
            </div>
          </div>

          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/NISSAN NP300.jpg') }}" alt="Nissan Versa">
              <span class="car-tag">NISSAN</span>
            </div>
            <div class="car-info">
              <span class="car-category">PICKUP</span>
              <h3>NISSAN NP300</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2020</strong>
              </div>
              <div class="car-price">
                <span>RANGO DE PRECIOS</span>
                <strong>$0 <small>MXN</small></strong>
                <p>Hasta $0 MXN</p>
              </div>
            </div>
          </div>

          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/NISSAN FRONTIER.jpg') }}" alt="Nissan Sentra">
              <span class="car-tag">NISSAN</span>
            </div>
            <div class="car-info">
              <span class="car-category">PICKUP</span>
              <h3>NISSAN FRONTIER</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2021 - 2023</strong>
              </div>
              <div class="car-price">
                <span>PRECIO DISPONIBLE</span>
                <strong>$0 <small>MXN</small></strong>
                <p>Hasta $0 MXN</p>
              </div>
            </div>
          </div>

          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/KYMCO 300 R.png') }}" alt="Renault Logan">
              <span class="car-tag">KYMCO</span>
            </div>
            <div class="car-info">
              <span class="car-category">CUATRIMOTO</span>
              <h3>KYMCO 300 R</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2021 - 2026</strong>
              </div>
              <div class="car-price">
                <span>RANGO DE PRECIOS</span>
                <strong>$0 <small>MXN</small></strong>
                <p>Hasta $0 MXN</p>
              </div>
            </div>
          </div>

          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/YAMAHA FZ25.jpg') }}" alt="Renault Logan">
              <span class="car-tag">YAMAHA</span>
            </div>
            <div class="car-info">
              <span class="car-category">MOTOCICLETA</span>
              <h3>YAMAHA FZ25</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2021</strong>
              </div>
              <div class="car-price">
                <span>RANGO DE PRECIOS</span>
                <strong>$0 <small>MXN</small></strong>
                <p>Hasta $0 MXN</p>
              </div>
            </div>
          </div>

          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/FORD F-350.jpg') }}" alt="Renault Logan">
              <span class="car-tag">FORD</span>
            </div>
            <div class="car-info">
              <span class="car-category">PICKUP</span>
              <h3>FORD F-350</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2020</strong>
              </div>
              <div class="car-price">
                <span>RANGO DE PRECIOS</span>
                <strong>$0 <small>MXN</small></strong>
                <p>Hasta $0 MXN</p>
              </div>
            </div>
          </div>

          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/NISSAN URVAN.jpg') }}" alt="Renault Logan">
              <span class="car-tag">NISSAN</span>
            </div>
            <div class="car-info">
              <span class="car-category">VAGONETA</span>
              <h3>NISSAN URVAN</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2021</strong>
              </div>
              <div class="car-price">
                <span>RANGO DE PRECIOS</span>
                <strong>$0 <small>MXN</small></strong>
                <p>Hasta $0 MXN</p>
              </div>
            </div>
          </div>
        @else
          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/aveo.jpg') }}" alt="Chevrolet Aveo">
              <span class="car-tag">CHEVROLET</span>
            </div>
            <div class="car-info">
              <span class="car-category">SEDÁN</span>
              <h3>CHEVROLET AVEO</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2020 - 2024</strong>
              </div>
              <div class="car-price">
                <span>RANGO DE PRECIOS</span>
                <strong>$99,630 <small>MXN</small></strong>
                <p>Hasta $164,160 MXN</p>
              </div>
            </div>
          </div>

          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/onix.png') }}" alt="Chevrolet Onix">
              <span class="car-tag">CHEVROLET</span>
            </div>
            <div class="car-info">
              <span class="car-category">SEDÁN</span>
              <h3>CHEVROLET ONIX</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2023</strong>
              </div>
              <div class="car-price">
                <span>RANGO DE PRECIOS</span>
                <strong>$199,000 <small>MXN</small></strong>
                <p>Hasta $210,000 MXN</p>
              </div>
            </div>
          </div>

          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/mg5.png') }}" alt="MG 5">
              <span class="car-tag">MG</span>
            </div>
            <div class="car-info">
              <span class="car-category">SEDÁN</span>
              <h3>MG 5</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2022 - 2024</strong>
              </div>
              <div class="car-price">
                <span>RANGO DE PRECIOS</span>
                <strong>$125,460 <small>MXN</small></strong>
                <p>Hasta $194,000 MXN</p>
              </div>
            </div>
          </div>

          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/versa.jpg') }}" alt="Nissan Versa">
              <span class="car-tag">NISSAN</span>
            </div>
            <div class="car-info">
              <span class="car-category">SEDÁN</span>
              <h3>NISSAN VERSA</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2020 - 2024</strong>
              </div>
              <div class="car-price">
                <span>RANGO DE PRECIOS</span>
                <strong>$131,220 <small>MXN</small></strong>
                <p>Hasta $235,000 MXN</p>
              </div>
            </div>
          </div>

          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/sentra.png') }}" alt="Nissan Sentra">
              <span class="car-tag">NISSAN</span>
            </div>
            <div class="car-info">
              <span class="car-category">SEDÁN</span>
              <h3>NISSAN SENTRA</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2023</strong>
              </div>
              <div class="car-price">
                <span>PRECIO DISPONIBLE</span>
                <strong>$290,000 <small>MXN</small></strong>
                <p>Precio de referencia</p>
              </div>
            </div>
          </div>

          <div class="car-cards">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/logan.png') }}" alt="Renault Logan">
              <span class="car-tag">RENAULT</span>
            </div>
            <div class="car-info">
              <span class="car-category">SEDÁN</span>
              <h3>RENAULT LOGAN</h3>
              <div class="car-details">
                <span>MODELOS</span>
                <strong>2023 - 2024</strong>
              </div>
              <div class="car-price">
                <span>RANGO DE PRECIOS</span>
                <strong>$185,000 <small>MXN</small></strong>
                <p>Hasta $195,000 MXN</p>
              </div>
            </div>
          </div>
        @endif
      </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer" id="contacto">
      <div class="footer-content">
        <div class="footer-brand">
          <a href="#inicio" class="logo">
            Jet<span>Van</span>
          </a>
          <p>
            Conoce nuestras opciones de vehículos seminuevos.
            Calidad, confianza y experiencia para encontrar
            el vehículo que estás buscando.
          </p>
        </div>
        <div class="footer-links">
          <h3>Navegación</h3>
          <a href="{{ route('seminuevos.inicio', ['id' => $id]) }}">Inicio</a>
          <a href="{{ route('seminuevos.nosotros', ['id' => $id]) }}">Nosotros</a>
        </div>
        <div class="footer-links">
          <h3>Contacto</h3>
          <a href="{{ route('seminuevos.contacto', ['id' => $id]) }}">Contáctanos</a>
        </div>
      </div>
      <div class="footer-bottom">
        <p>
          © 2026 JetVan. Todos los derechos reservados.
        </p>
      </div>
    </footer>
  </header>
  <!-- JAVASCRIPT: PAGINACION Y BUSQUEDA -->



  <script>
    // OBTENER TODAS LAS TARJETAS
    const tarjetas = Array.from(
      document.querySelectorAll('.car-card')
    );

    // ELEMENTOS DEL HTML
    const buscador = document.getElementById('busqueda');
    const totalAutos = document.getElementById('totalAutos');
    const noResults = document.getElementById('noResults');
    const paginationContainer = document.getElementById('paginationContainer');
    const paginationInfo = document.getElementById('paginationInfo');

    // INICIALIZAR CATÁLOGO OCULTO
    tarjetas.forEach(auto => {
      auto.style.display = 'none';
    });

    if (totalAutos) totalAutos.textContent = '0';
    if (noResults) noResults.style.display = 'none';
    if (paginationContainer) paginationContainer.style.display = 'none';
    if (paginationInfo) paginationInfo.textContent = '';

    // =========================
    // BUSCADOR POR NÚMERO DE SERIE EXACTO
    // =========================
    function buscarAutos() {

      const texto = buscador.value.trim().toLowerCase();

      // OCULTAR TODOS LOS VEHÍCULOS
      tarjetas.forEach(auto => {
        auto.style.display = 'none';
      });

      // SI NO ESCRIBE NADA, NO MOSTRAR VEHÍCULOS
      if (texto === '') {
        if (totalAutos) totalAutos.textContent = '0';
        if (noResults) noResults.style.display = 'none';
        if (paginationInfo) paginationInfo.textContent = '';
        return;
      }

      // BUSCAR POR NÚMERO DE SERIE EXACTO
      const autosEncontrados = tarjetas.filter(auto => {

        const serie = (
          auto.getAttribute('data-serie') || ''
        ).trim().toLowerCase();

        return serie === texto;
      });

      // MOSTRAR VEHÍCULOS ENCONTRADOS
      autosEncontrados.forEach(auto => {
        auto.style.display = '';
      });

      // ACTUALIZAR CONTADOR
      if (totalAutos) {
        totalAutos.textContent = autosEncontrados.length;
      }

      // MOSTRAR MENSAJE SI NO HAY RESULTADOS
      if (noResults) {
        noResults.style.display =
          autosEncontrados.length === 0 ? 'block' : 'none';
      }

      // INFORMACIÓN DE RESULTADOS
      if (paginationInfo) {
        paginationInfo.textContent =
          autosEncontrados.length > 0
            ? `Se encontraron ${autosEncontrados.length} vehículos`
            : 'No se encontraron vehículos';
      }
    }

    // =========================
    // BUSCAR AL PRESIONAR ENTER
    // =========================
    if (buscador) {
      buscador.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
          buscarAutos();
        }
      });
    }

    // =========================
    // LIMPIAR BÚSQUEDA
    // =========================
    if (buscador) {
      buscador.addEventListener('input', function () {
        if (this.value.trim() === '') {

          tarjetas.forEach(auto => {
            auto.style.display = 'none';
          });

          if (totalAutos) totalAutos.textContent = '0';
          if (noResults) noResults.style.display = 'none';
          if (paginationInfo) paginationInfo.textContent = '';
        }
      });
    }
  </script>



</body>

</html>