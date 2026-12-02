<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Unidad Venta</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="detalle-auto.css">
</head>

<body>

  <style>
    /* detalle-auto.css */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: #ffffff;
      color: #1c1e21;
      padding: 20px;
    }

    html,
    body {
      margin: 0;
      padding: 0;
      width: 100%;
      min-height: 100vh;
      overflow-x: hidden;
    }


    .vehicle-container {
      max-width: 1280px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1.75fr 1fr;
      gap: 24px;
      align-items: start;
    }

    /* --- GALERÍA --- */
    .gallery-column {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

    .main-image-wrapper {
      position: relative;
      width: 100%;
      aspect-ratio: 16 / 10;
      border-radius: 12px;
      overflow: hidden;
      background-color: #f3f4f6;
    }

    .main-image-wrapper img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .nav-arrow {
      position: absolute;
      right: 0;
      top: 50%;
      transform: translateY(-50%);
      width: 34px;
      height: 44px;
      background-color: #ffffff;
      border: 1px solid #e5e7eb;
      border-right: none;
      border-radius: 8px 0 0 8px;
      color: #1f2937;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
    }

    .image-counter {
      position: absolute;
      right: 14px;
      bottom: 14px;
      background-color: rgba(24, 24, 27, 0.8);
      color: #ffffff;
      font-size: 0.75rem;
      font-weight: 600;
      padding: 4px 10px;
      border-radius: 6px;
    }

    .thumbnails-row {
      display: grid;
      grid-template-columns: repeat(6, 1fr);
      gap: 10px;
    }

    .thumb-item {
      border: 2px solid transparent;
      border-radius: 8px;
      overflow: hidden;
      padding: 0;
      background: #f3f4f6;
      cursor: pointer;
      aspect-ratio: 16 / 10;
      transition: border-color 0.2s ease;
    }

    .thumb-item.active,
    .thumb-item:hover {
      border-color: #2563eb;
    }

    .thumb-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    /* --- COLUMNA DERECHA --- */
    .info-card {
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      padding: 20px;
      background-color: #ffffff;
    }

    .title-row {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 12px;
      margin-bottom: 18px;
    }

    .title-row h1 {
      font-size: 0.98rem;
      font-weight: 700;
      line-height: 1.35;
      color: #111827;
      margin-bottom: 4px;
    }

    .subtitle {
      font-size: 0.8rem;
      color: #6b7280;
    }

    .action-icons {
      display: flex;
      gap: 12px;
      padding-top: 2px;
    }

    .action-icons button {
      background: none;
      border: none;
      color: #2563eb;
      font-size: 1rem;
      cursor: pointer;
    }

    /* Cajas de precios */
    .price-box {
      border: 1px solid #e5e7eb;
      border-radius: 10px;
      padding: 14px 16px;
      margin-bottom: 12px;
    }

    .price-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .price-amount {
      font-size: 1.35rem;
      font-weight: 700;
      color: #111827;
      display: flex;
      align-items: baseline;
    }

    .currency {
      font-size: 0.95rem;
      margin-right: 1px;
    }

    .asterisk {
      font-size: 0.65rem;
      margin-left: 2px;
    }

    .info-icon {
      font-size: 0.85rem;
      color: #2563eb;
      margin-left: 6px;
      align-self: center;
      cursor: pointer;
    }

    .price-label {
      font-size: 0.78rem;
      font-weight: 600;
      color: #374151;
    }

    .right-align {
      text-align: right;
      line-height: 1.3;
    }

    .monthly-detail {
      font-size: 0.8rem;
      color: #4b5563;
      margin-top: 6px;
    }

    .monthly-detail strong {
      color: #111827;
    }

    .edit-icon {
      color: #2563eb;
      font-size: 0.72rem;
      margin-left: 4px;
      cursor: pointer;
    }

    .box-divider {
      border: none;
      border-top: 1px solid #f3f4f6;
      margin: 12px 0;
    }

    .simulate-btn {
      width: 100%;
      background: none;
      border: none;
      display: flex;
      justify-content: space-between;
      align-items: center;
      font-size: 0.82rem;
      font-weight: 500;
      color: #374151;
      cursor: pointer;
    }

    .simulate-left {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .coin-icon {
      width: 18px;
      height: 18px;
      border: 1.5px solid #2563eb;
      color: #2563eb;
      border-radius: 50%;
      font-size: 0.65rem;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    /* Caja Trade-in */
    .trade-box {
      background-color: #f8fafc;
      border: 1px solid #eef2f6;
      border-radius: 10px;
      padding: 14px 16px;
      margin-bottom: 16px;
    }

    .trade-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 6px;
    }

    .trade-title {
      font-size: 0.82rem;
      font-weight: 600;
      color: #1f2937;
    }

    .quote-btn {
      background-color: #eef4ff;
      color: #2563eb;
      border: none;
      border-radius: 6px;
      padding: 5px 10px;
      font-size: 0.75rem;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 5px;
    }

    .trade-desc {
      font-size: 0.76rem;
      color: #6b7280;
    }

    /* Botón Principal */
    .back-btn {
      width: 10%;
      background-color: #60ff49;
      color: #ffffff;
      border: none;
      border-radius: 8px;
      padding: 13px;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.2s ease;
      margin-bottom: 14px;
    }

    .cta-btn {
      width: 100%;
      background-color: #60ff49;
      color: #ffffff;
      border: none;
      border-radius: 8px;
      padding: 13px;
      font-size: 0.9rem;
      font-weight: 600;
      cursor: pointer;
      transition: background-color 0.2s ease;
      margin-bottom: 14px;
    }

    .cta-btn:hover {
      background-color: #1d4ed8;
    }

    .disclaimer {
      font-size: 0.72rem;
      color: #6b7280;
    }

    .disclaimer a {
      color: #2563eb;
      text-decoration: underline;
    }

    /* Pie de ficha técnica */
    .specs-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 16px 4px 0;
    }

    .spec-item {
      display: flex;
      flex-direction: column;
      gap: 2px;
    }

    .spec-label {
      font-size: 0.75rem;
      color: #6b7280;
    }

    .spec-value {
      font-size: 0.88rem;
      font-weight: 700;
      color: #111827;
    }

    .more-specs-btn {
      background: none;
      border: none;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 0.82rem;
      font-weight: 600;
      color: #374151;
      cursor: pointer;
    }

    .more-specs-btn i {
      color: #2563eb;
    }

    /* Responsivo */
    @media (max-width: 960px) {
      .vehicle-container {
        grid-template-columns: 1fr;
      }
    }

    .specs-footer {
      padding: 16px 4px 0;
    }

    .specs-summary {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 14px;
    }

    .spec-item {
      display: flex;
      flex-direction: column;
      gap: 2px;
    }

    .spec-label {
      font-size: 0.75rem;
      color: #6b7280;
    }

    .spec-value {
      font-size: 0.86rem;
      font-weight: 700;
      color: #111827;
    }

    .more-specs-btn {
      background: none;
      border: none;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 0.82rem;
      font-weight: 600;
      color: #374151;
      cursor: pointer;
    }

    .more-specs-btn i {
      color: #2563eb;
      transition: transform 0.2s ease;
    }

    .more-specs-btn.open i {
      transform: rotate(180deg);
    }

    .specs-extra {
      display: none;
      margin-top: 16px;
      padding-top: 16px;
      border-top: 1px solid #e5e7eb;
    }

    .specs-extra.active {
      display: block;
    }

    .car-description {
      font-size: 0.8rem;
      line-height: 1.55;
      color: #4b5563;
      margin-bottom: 16px;
    }

    .specs-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 12px 16px;
    }

    /* --- MODAL ME INTERESA --- */
    .modal-overlay {
      position: fixed;
      inset: 0;
      background-color: rgba(17, 24, 39, 0.55);
      backdrop-filter: blur(2px);
      display: none;
      align-items: center;
      justify-content: center;
      padding: 20px;
      z-index: 1000;
    }

    .modal-overlay.is-open {
      display: flex;
    }

    .modal-card {
      width: 100%;
      max-width: 460px;
      background-color: #ffffff;
      border-radius: 14px;
      padding: 24px;
      box-shadow: 0 20px 45px rgba(0, 0, 0, 0.18);
      animation: modalFadeIn 0.18s ease-out;
    }

    @keyframes modalFadeIn {
      from {
        opacity: 0;
        transform: translateY(8px) scale(0.98);
      }

      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      gap: 12px;
      margin-bottom: 20px;
    }

    .modal-header h2 {
      font-size: 1.15rem;
      font-weight: 700;
      color: #111827;
      margin-bottom: 4px;
    }

    .modal-subtitle {
      font-size: 0.8rem;
      color: #6b7280;
    }

    .modal-close {
      background: #f3f4f6;
      border: none;
      width: 32px;
      height: 32px;
      border-radius: 8px;
      color: #374151;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }

    .modal-close:hover {
      background: #e5e7eb;
    }

    .interest-form {
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 6px;
    }

    .form-group label {
      font-size: 0.8rem;
      font-weight: 600;
      color: #374151;
    }

    .form-group input,
    .form-group textarea {
      width: 100%;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      padding: 10px 12px;
      font-family: inherit;
      font-size: 0.86rem;
      color: #111827;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-group input:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }

    .modal-actions {
      display: flex;
      gap: 10px;
      margin-top: 6px;
    }

    .btn-secondary {
      background-color: #f3f4f6;
      color: #374151;
      border: none;
      border-radius: 8px;
      padding: 12px 16px;
      font-size: 0.86rem;
      font-weight: 600;
      cursor: pointer;
    }

    .btn-secondary:hover {
      background-color: #e5e7eb;
    }

    .modal-submit {
      margin-bottom: 0;
      flex: 1;
    }

    .form-success {
      text-align: center;
      padding: 10px 0 4px;
    }

    .success-icon {
      font-size: 2.4rem;
      color: #16a34a;
      margin-bottom: 10px;
    }

    .form-success h3 {
      font-size: 1.1rem;
      font-weight: 700;
      color: #111827;
      margin-bottom: 6px;
    }

    .form-success p {
      font-size: 0.84rem;
      color: #4b5563;
      margin-bottom: 18px;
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

    .btn-regresar {
      background-color: #e8e8e8;
      /* Verde similar al de tu captura */
      color: black;
      text-decoration: none;
      font-size: 0.88rem;
      font-weight: 600;
      padding: 10px 18px;
      border-radius: 10px;
      white-space: nowrap;
      /* Evita que el texto se parta en dos líneas */
      transition: background-color 0.2s ease;
    }

    .btn-regresar:hover {
      background-color: #3ed11e;
    }
  </style>


  <main class="vehicle-container" style="margin-top:20px;">

    <!-- Columna Izquierda: Galería de imágenes -->
    <div class="gallery-column">
      <div class="main-image-wrapper">
        <img src="{{ asset('img/seminuevos/car1.jpg') }}">

        <button class="nav-arrow next-btn" aria-label="Siguiente imagen">
          <i class="fa-solid fa-chevron-right"></i>
        </button>

        <span class="image-counter">1 / 9</span>
      </div>

      <!-- Miniaturas -->
      <div class="thumbnails-row">
        <button class="thumb-item active">
          <img src="{{ asset('img/seminuevos/car1.jpg') }}">
        </button>
        <button class="thumb-item">
          <img src="{{ asset('img/seminuevos/car1.jpg') }}">
        </button>
        <button class="thumb-item">
          <img src="{{ asset('img/seminuevos/car1.jpg') }}">
        </button>
        <button class="thumb-item">
          <img src="{{ asset('img/seminuevos/car1.jpg') }}">
        </button>
        <button class="thumb-item">
          <img src="{{ asset('img/seminuevos/car1.jpg') }}">
        </button>
        <button class="thumb-item">
          <img src="{{ asset('img/seminuevos/car1.jpg') }}">
        </button>
      </div>
    </div>

    <!-- Columna Derecha: Panel de información y precios -->

    <aside class="info-column">
      <div class="info-card">
        <div>
          <img src="{{ asset('theme/assets/media/logos/jetvan.png') }}">
          {{-- <a href="{{ route('busquedaseminuevos') }}" class="back-btn">Regresar</a> --}}
          <a href="{{ route('seminuevos.catalogo-unidades') }}" class="btn-regresar">Regresar</a>
        </div>
        <!-- Título y acciones -->
        <div class="title-row" style="margin-top: 20px;">
          <div>
            <h1>{{$ver_unidad->vehiculo}}</h1>
            <p class="subtitle">{{$ver_unidad->kilometraje}}</p>
            <p class="subtitle">{{$ver_unidad->estado}}</p>
          </div>
          <div class="action-icons">
            {{-- <button aria-label="Compartir"><i class="fa-solid fa-share-nodes"></i></button> --}}
            {{-- <button aria-label="Guardar en favoritos"><i class="fa-regular fa-heart"></i></button> --}}
          </div>
        </div>

        <!-- Caja de Precio a Meses -->


        <!-- Caja de Precio de Contado -->
        <div class="price-box cash-box">
          <div class="price-header">
            <div class="price-amount">
              <span class="currency">$</span>{{$ver_unidad->precio_publico}}<sup class="asterisk"></sup>
              {{-- <i class="fa-solid fa-circle-info info-icon"></i> --}}
            </div>
            <span class="price-label">Precio de contado</span>
          </div>
        </div>



        <!-- Botón principal CTA -->
        <button class="cta-btn" id="openInterestModal" type="button">Me interesa</button>

        <!-- Nota legal -->
        <p class="disclaimer">
          <sup>El vehiculo se vende en las condiciones que se encuentra</sup>
        </p>

        <div class="specs-footer">
          <!-- Resumen rápido visible -->
          <div class="specs-summary">
            <div class="spec-item">
              <span class="spec-label">Año</span>
              <strong class="spec-value">{{ $ver_unidad->modelo }}</strong>
            </div>
            <div class="spec-item">
              <span class="spec-label">Modelo</span>
              <strong class="spec-value">{{ $ver_unidad->vehiculo }}</strong>
            </div>
            <div class="spec-item">
              <span class="spec-label">Transmisión</span>
              <strong class="spec-value">{{ $ver_unidad->transmision }}</strong>
            </div>

            <button class="more-specs-btn" type="button" onclick="toggleSpecs()">
              <span>Ver Mas</span>
              <i class="fa-solid fa-chevron-down"></i>
            </button>
          </div>

          <!-- Especificaciones adicionales -->
          <div class="specs-extra" id="extraSpecs">
            <div class="specs-grid">
              <div class="spec-item">
                <span class="spec-label">Marca</span>
                <strong class="spec-value">{{ $ver_unidad->vehiculo }}</strong>
              </div>
              <div class="spec-item">
                <span class="spec-label">Motor</span>
                <strong class="spec-value">2.0 V4</strong>
              </div>
              <div class="spec-item">
                <span class="spec-label">Combustible</span>
                <strong class="spec-value">Gasolina</strong>
              </div>
              <div class="spec-item">
                <span class="spec-label">Color exterior</span>
                <strong class="spec-value">Blanco</strong>
              </div>
              <div class="spec-item">
                <span class="spec-label">Color interior</span>
                <strong class="spec-value">Negro</strong>
              </div>
              <div class="spec-item">
                <span class="spec-label">Puertas</span>
                <strong class="spec-value">5</strong>
              </div>
              <div class="spec-item">
                <span class="spec-label">Pasajeros</span>
                <strong class="spec-value">5</strong>
              </div>
              <div class="spec-item">
                <span class="spec-label">Tracción</span>
                <strong class="spec-value">Delantera</strong>
              </div>
              <div class="spec-item">
                <span class="spec-label">Kilometraje</span>
                <strong class="spec-value">{{ $ver_unidad->kilometraje }}</strong>
              </div>
              <div class="spec-item">
                <span class="spec-label">Ubicación</span>
                <strong class="spec-value">{{ $ver_unidad->estado }}</strong>
              </div>
            </div>
          </div>
        </div>


      </div>
    </aside>


  </main>



  <!-- Modal "Me interesa" -->
  <div class="modal-overlay" id="interestModal" aria-hidden="true" role="dialog" aria-labelledby="modalTitle">
    <div class="modal-card">
      <div class="modal-header">
        <div>
          <h2 id="modalTitle">Me interesa este vehículo</h2>
          {{-- <p class="modal-subtitle">Jeep Wrangler 3.6 UNLIMITED SAHARA 4X4 ATX Suv 2017</p> --}}
        </div>
        <button class="modal-close" id="closeInterestModal" type="button" aria-label="Cerrar ventana">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <form class="interest-form" id="interestForm" action="{{ route('seminuevos.guardarFormulario') }}" method="post">
        @csrf
        <input type="hidden" name="id" value="{{$ver_unidad->id}}">
        <div class="form-group">
          <label for="leadName">Nombre completo</label>
          <input type="text" id="nombreCompleto" name="nombreCompleto" placeholder="Ej. Ana Martínez" required>
        </div>

        <div class="form-group">
          <label for="leadEmail">Correo electrónico</label>
          <input type="email" id="correoElectronico" name="correoElectronico" placeholder="ana@correo.com" required>
        </div>

        <div class="form-group">
          <label for="leadPhone">Teléfono</label>
          <input type="tel" id="telefono" name="telefono" placeholder="Ej. 33 1234 5678" required>
        </div>

        <div class="modal-actions">
          <button type="button" class="btn-secondary" id="cancelInterestModal">Cancelar</button>
          <button type="submit" class="cta-btn modal-submit">Enviar solicitud</button>
        </div>
      </form>


    </div>
  </div>


</body>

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
          Compra, vende o financia tu próximo auto con total seguridad, garantía mecánica y atención personalizada en
          cada paso.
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
  function toggleSpecs() {
    const extra = document.getElementById('extraSpecs');
    const btn = document.querySelector('.more-specs-btn');
    extra.classList.toggle('active');
    btn.classList.toggle('open');
  }
</script>

<script>
  const modal = document.getElementById('interestModal');
  const openBtn = document.getElementById('openInterestModal');
  const closeBtn = document.getElementById('closeInterestModal');
  const cancelBtn = document.getElementById('cancelInterestModal');
  const doneBtn = document.getElementById('doneInterestModal');
  const form = document.getElementById('interestForm');
  const successBox = document.getElementById('formSuccess');

  function openModal() {
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.getElementById('leadName').focus();
  }

  function closeModal() {
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
  }

  openBtn.addEventListener('click', openModal);
  closeBtn.addEventListener('click', closeModal);
  cancelBtn.addEventListener('click', closeModal);
  doneBtn.addEventListener('click', () => {
    closeModal();
    form.reset();
    form.hidden = false;
    successBox.hidden = true;
  });

  modal.addEventListener('click', (e) => {
    if (e.target === modal) closeModal();
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && modal.classList.contains('is-open')) {
      closeModal();
    }
  });

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const data = Object.fromEntries(new FormData(form).entries());
    console.log('Datos enviados:', data); // Aquí puedes conectar tu fetch() o API

    form.hidden = true;
    successBox.hidden = false;
  });
</script>

</html>