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

    .car-price {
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
  </style>
</head>

<body>
  <!-- NAVEGACION -->
  <header class="header">
    <nav class="navbar">
      <a href="{{ route('seminuevos.inicio') }}" class="logo">
        Jet<span>Van</span>
      </a>
      <ul class="nav-links">
        <li><a href="{{ route('seminuevos.inicio') }}">Inicio</a></li>
        <li><a href="{{ route('seminuevos.nosotros') }}">Nosotros</a></li>
        <!-- <li><a href="#beneficios">Beneficios</a></li>
        <li><a href="#vehiculos">Vehículos</a></li> -->
        <li><a href="{{ route('seminuevos.contacto') }}">Contacto</a></li>
      </ul>
      <a href="{{ route('seminuevos.contacto') }}" class="btn btn-green">
        Escribenos
      </a>
    </nav>
    <!-- HERO PRINCIPAL -->
    <section class="hero" id="inicio">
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
          <a href="{{ route('seminuevos.nosotros') }}" class="btn btn-green">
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
              NUESTRO INVENTARIO
            </div>
            <h2>Vehículos disponibles</h2>
            <p class="featured-description">
              Encuentra el vehículo ideal para ti.
            </p>
          </div>
          <div class="inventory-count">
            Vehículos encontrados:
            <strong id="totalAutos">0</strong>
          </div>
        </div>
        <!-- BUSCADOR POR NUMERO DE SERIE -->
        <div class="search-panel">
          <input type="text" id="busqueda" placeholder="Buscar por número de serie...">
          <button type="button" onclick="buscarAutos()">
            Buscar vehículo
          </button>
        </div>
        <!-- TARJETAS DE VEHICULOS -->
        <div class="cars-grid" id="carsGrid">
          <!-- VEHICULO 1 -->
          <div class="car-card" data-serie="VIN-REEMPLAZAR-001">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/car1.jpg') }}" alt="Toyota Corolla">
              <span class="car-tag">Disponible</span>
            </div>
            <div class="car-info">
              <h3>Toyota Corolla 2026</h3>
              <div class="car-details">
                <span>2026</span>
                <span>Automático</span>
                <span>Gasolina</span>
              </div>
              <div class="car-price">$420,000 MXN</div>
              <a href="{{ route('unidadventa', 1) }}" class="car-button">
                Ver vehículo
              </a>
            </div>
          </div>
          <!-- VEHICULO 2 -->
          <div class="car-card" data-serie="VIN-REEMPLAZAR-002">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/car2.jpg') }}" alt="Ford Mustang">
              <span class="car-tag">Disponible</span>
            </div>
            <div class="car-info">
              <h3>Ford Mustang 2023</h3>
              <div class="car-details">
                <span>2023</span>
                <span>Automático</span>
                <span>Gasolina</span>
              </div>
              <div class="car-price">$850,000 MXN</div>
              <a href="{{ route('unidadventa', 2) }}" class="car-button">
                Ver vehículo
              </a>
            </div>
          </div>
          <!-- VEHICULO 3 -->
          <div class="car-card" data-serie="VIN-REEMPLAZAR-003">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/car4.jpg') }}" alt="BMW X5">
              <span class="car-tag">Disponible</span>
            </div>
            <div class="car-info">
              <h3>BMW X5 2026</h3>
              <div class="car-details">
                <span>2026</span>
                <span>Automático</span>
                <span>Gasolina</span>
              </div>
              <div class="car-price">$1,250,000 MXN</div>
              <a href="{{ route('unidadventa', 3) }}" class="car-button">
                Ver vehículo
              </a>
            </div>
          </div>
          <!-- VEHICULO 4 -->
          <div class="car-card" data-serie="VIN-REEMPLAZAR-004">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/no-foto.jpg') }}" alt="Toyota Corolla">
              <span class="car-tag">Disponible</span>
            </div>
            <div class="car-info">
              <h3>Toyota Corolla 2026</h3>
              <div class="car-details">
                <span>2026</span>
                <span>Automático</span>
                <span>Gasolina</span>
              </div>
              <div class="car-price">$420,000 MXN</div>
              <a href="{{ route('unidadventa', 1) }}" class="car-button">
                Ver vehículo
              </a>
            </div>
          </div>
          <!-- VEHICULO 5 -->
          <div class="car-card" data-serie="VIN-REEMPLAZAR-005">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/no-foto.jpg') }}" alt="Ford Mustang">
              <span class="car-tag">Disponible</span>
            </div>
            <div class="car-info">
              <h3>Ford Mustang 2023</h3>
              <div class="car-details">
                <span>2023</span>
                <span>Automático</span>
                <span>Gasolina</span>
              </div>
              <div class="car-price">$850,000 MXN</div>
              <a href="{{ route('unidadventa', 2) }}" class="car-button">
                Ver vehículo
              </a>
            </div>
          </div>
          <!-- VEHICULO 6 -->
          <div class="car-card" data-serie="VIN-REEMPLAZAR-006">
            <div class="car-image">
              <img src="{{ asset('img/seminuevos/no-foto.jpg') }}" alt="BMW X5">
              <span class="car-tag">Disponible</span>
            </div>
            <div class="car-info">
              <h3>BMW X5 2026</h3>
              <div class="car-details">
                <span>2026</span>
                <span>Automático</span>
                <span>Gasolina</span>
              </div>
              <div class="car-price">$1,250,000 MXN</div>
              <a href="{{ route('unidadventa', 3) }}" class="car-button">
                Ver vehículo
              </a>
            </div>
          </div>
          <!-- MENSAJE SIN RESULTADOS -->
          <div class="no-results" id="noResults">
            <h3>No encontramos vehículos</h3>
            <p>
              Verifica el número de serie e intenta nuevamente.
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
          <a href="{{ route('seminuevos.inicio') }}">Inicio</a>
          <a href="{{ route('seminuevos.nosotros') }}">Nosotros</a>
        </div>
        <div class="footer-links">
          <h3>Contacto</h3>
          <a href="{{ route('seminuevos.contacto') }}">Contáctanos</a>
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
    // CONFIGURACION
    const autosPorPagina = 6;
    let paginaActual = 1;
    // OBTENER TODAS LAS TARJETAS
    const tarjetas = Array.from(
      document.querySelectorAll('.car-card')
    );
    // ELEMENTOS DEL HTML
    const paginacion = document.getElementById('pagination');
    const paginationInfo = document.getElementById('paginationInfo');
    const totalAutos = document.getElementById('totalAutos');
    const noResults = document.getElementById('noResults');
    const paginationContainer = document.getElementById('paginationContainer');
    const buscador = document.getElementById('busqueda');
    // VEHICULOS FILTRADOS
    let autosFiltrados = [...tarjetas];
    // =========================
    // MOSTRAR VEHICULOS
    // =========================
    function mostrarAutos() {
      const totalPaginas = Math.ceil(
        autosFiltrados.length / autosPorPagina
      );
      // CORREGIR PAGINA ACTUAL
      if (paginaActual > totalPaginas) {
        paginaActual = Math.max(1, totalPaginas);
      }
      const inicio = (paginaActual - 1) * autosPorPagina;
      const fin = inicio + autosPorPagina;
      // OCULTAR TODAS LAS TARJETAS
      tarjetas.forEach(auto => {
        auto.style.display = 'none';
      });
      // MOSTRAR VEHICULOS DE LA PAGINA ACTUAL
      autosFiltrados.slice(inicio, fin).forEach(auto => {
        auto.style.display = 'block';
      });
      // ACTUALIZAR CONTADOR
      totalAutos.textContent = autosFiltrados.length;
      // MENSAJE SIN RESULTADOS
      if (autosFiltrados.length === 0) {
        noResults.style.display = 'block';
        paginationContainer.style.display = 'none';
      } else {
        noResults.style.display = 'none';
        paginationContainer.style.display = 'flex';
      }
      // CREAR PAGINACION
      crearPaginacion(totalPaginas);
      // ACTUALIZAR INFORMACION
      const mostrandoHasta = Math.min(
        fin,
        autosFiltrados.length
      );
      paginationInfo.textContent = autosFiltrados.length > 0
        ? `Mostrando ${inicio + 1} - ${mostrandoHasta} de ${autosFiltrados.length} vehículos`
        : 'No hay vehículos para mostrar';
    }
    // =========================
    // CREAR PAGINACION
    // =========================
    function crearPaginacion(totalPaginas) {
      paginacion.innerHTML = '';
      if (totalPaginas <= 1) {
        return;
      }
      // BOTON ANTERIOR
      const anterior = document.createElement('button');
      anterior.textContent = '‹';
      anterior.disabled = paginaActual === 1;
      anterior.setAttribute('aria-label', 'Página anterior');
      anterior.addEventListener('click', () => {
        cambiarPagina(paginaActual - 1);
      });
      paginacion.appendChild(anterior);
      // NUMEROS DE PAGINA
      for (let i = 1; i <= totalPaginas; i++) {
        const boton = document.createElement('button');
        boton.textContent = i;
        if (i === paginaActual) {
          boton.classList.add('active');
          boton.setAttribute('aria-current', 'page');
        }
        boton.addEventListener('click', () => {
          cambiarPagina(i);
        });
        paginacion.appendChild(boton);
      }
      // BOTON SIGUIENTE
      const siguiente = document.createElement('button');
      siguiente.textContent = '›';
      siguiente.disabled = paginaActual === totalPaginas;
      siguiente.setAttribute('aria-label', 'Página siguiente');
      siguiente.addEventListener('click', () => {
        cambiarPagina(paginaActual + 1);
      });
      paginacion.appendChild(siguiente);
    }
    // =========================
    // CAMBIAR DE PAGINA
    // =========================
    function cambiarPagina(numero) {
      const totalPaginas = Math.ceil(
        autosFiltrados.length / autosPorPagina
      );
      if (numero < 1 || numero > totalPaginas) {
        return;
      }
      paginaActual = numero;
      mostrarAutos();
      // SUBIR AL CATALOGO
      document.getElementById('vehiculos').scrollIntoView({
        behavior: 'smooth',
        block: 'start'
      });
    }
    // =========================
    // BUSCADOR POR NUMERO DE SERIE
    // =========================
    function buscarAutos() {
      const texto = buscador.value
        .trim()
        .toLowerCase();
      autosFiltrados = tarjetas.filter(auto => {
        const serie = (
          auto.getAttribute('data-serie') || ''
        ).toLowerCase();
        return serie.includes(texto);
      });
      // REINICIAR PAGINACION
      paginaActual = 1;
      mostrarAutos();
    }
    // BUSCAR AL PRESIONAR ENTER
    buscador.addEventListener('keydown', function (event) {
      if (event.key === 'Enter') {
        buscarAutos();
      }
    });
    // INICIAR CATALOGO
    mostrarAutos();
  </script>
</body>

</html>