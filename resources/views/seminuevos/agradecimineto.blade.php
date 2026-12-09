<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacto | JetVan</title>
    <style>
        :root {
            --green: #54ed46;
            --green-dark: #39ce31;
            --dark: #101317;
            --gray: #777;
            --light: #f5f6f7;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f6f7;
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
            padding: 12px 20px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
        }

        /* TITULO */
        .contact-hero {
            background: var(--dark);
            padding: 65px 20px;
            text-align: center;
        }

        .contact-hero p {
            color: var(--green);
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 15px;
        }

        .contact-hero h1 {
            color: white;
            font-size: 42px;
            margin-bottom: 15px;
        }

        .contact-hero h1 span {
            color: var(--green);
        }

        .contact-hero h3 {
            color: #aaa;
            font-size: 14px;
            font-weight: normal;
        }

        /* CONTENEDOR */
        .contact-container {
            max-width: 1100px;
            width: 90%;
            margin: 60px auto;
            display: grid;
            grid-template-columns: 1fr 1.5fr;
            gap: 30px;
        }

        /* INFORMACION */
        .contact-info {
            background: var(--dark);
            color: white;
            padding: 35px;
            border-radius: 12px;
        }

        .contact-info h2 {
            font-size: 23px;
            margin-bottom: 15px;
        }

        .contact-info>p {
            color: #aaa;
            font-size: 13px;
            line-height: 1.8;
            margin-bottom: 35px;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 28px;
        }

        .info-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: rgba(84, 237, 70, .12);
            color: var(--green);
            border-radius: 8px;
            font-size: 20px;
        }

        .info-item h3 {
            font-size: 14px;
            margin-bottom: 7px;
        }

        .info-item p,
        .info-item a {
            color: #aaa;
            font-size: 13px;
            line-height: 1.6;
        }

        .info-item a:hover {
            color: var(--green);
        }

        /* WHATSAPP */
        .whatsapp-button {
            display: block;
            text-align: center;
            padding: 14px;
            background: var(--green);
            color: var(--dark);
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            margin-top: 35px;
            transition: .3s;
        }

        .whatsapp-button:hover {
            background: var(--green-dark);
        }

        /* FORMULARIO */
        .contact-form {
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, .05);
        }

        .contact-form h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .contact-form>p {
            color: var(--gray);
            font-size: 13px;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 13px;
            outline: none;
            font-family: inherit;
            transition: .3s;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            border-color: var(--green-dark);
        }

        .form-group textarea {
            height: 130px;
            resize: vertical;
        }

        .submit-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 7px;
            background: var(--green);
            color: var(--dark);
            font-weight: bold;
            cursor: pointer;
            transition: .3s;
        }

        .submit-button:hover {
            background: var(--green-dark);
        }

        /* FOOTER */
        .footer {
            background: var(--dark);
            padding: 25px;
            text-align: center;
            color: #888;
            font-size: 12px;
        }

        /* RESPONSIVE */
        @media(max-width: 750px) {
            .navbar {
                width: 92%;
            }

            .nav-links {
                display: none;
            }

            .contact-container {
                grid-template-columns: 1fr;
                margin: 35px auto;
            }

            .contact-hero h1 {
                font-size: 32px;
            }
        }

        @media(max-width: 450px) {

            .contact-info,
            .contact-form {
                padding: 25px 20px;
            }

            .logo {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>
    <!-- NAVBAR -->
    <header class="header">
        <nav class="navbar">
            <a class="logo">
                Jet<span>Van</span>
            </a>
            <ul class="nav-links">

            </ul>
            <a href="{{ route('seminuevos.inicio', ['id' => $tipo]) }}" class="btn-green">
                Inicio
            </a>
        </nav>
    </header>

    <!-- TITULO -->
    <section class="contact-hero">
        <input type="hidden" name="id" value="">
        <h1>
            Su vehiculo a sido apartado correctamente<span><br>
                Gracias por utilizar la pagina de seminuevos de JetVan</span>
        </h1>
        <p>Uno de nuestros ejecutivos se pondra en contacto con Ustd pronto!</p>
    </section>

    <!-- CONTACTO -->
    <main class="contact-container" id="contacto">
        <!-- INFORMACION DE CONTACTO -->
        <section class="contact-info">
            <h2>Información de cliente</h2>
            <p>
                Datos:
            </p>
            <div class="info-item">
                <div class="info-icon">⌖</div>
                <div>
                    <h3>Nombre:</h3>
                    <p>{{$ver_datos->nombre_cliente}}</p>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon">✉</div>
                <div>
                    <h3>Correo electrónico</h3>
                    <p>{{$ver_datos->correo_cliente}}</p>
                </div>
            </div>
            <div class="info-item">
                <div class="info-icon">☎</div>
                <div>
                    <h3>Telefono</h3>
                    <p>{{$ver_datos->telefono_cliente}}</p>
                </div>
            </div>
        </section>

        <!-- FORMULARIO -->
        <section class="contact-form">
            <h2>Informacion de la unidad</h2>
            <p>
                Datos:
            </p>
            <form>
                <input type="hidden" name="id" value="">
                <div class="form-group">
                    <label for="nombre">Vehiculo</label>
                    <p>{{$ver_datos->vehiculo}}</p>
                </div>
                <div class="form-group">
                    <label for="correo">Modelo</label>
                    <p>{{$ver_datos->modelo}}</p>
                </div>
                <div class="form-group">
                    <label for="telefono">Transmision</label>
                    <p>{{$ver_datos->transmision}}</p>
                </div>
                <a class="submit-button" href="{{ route('seminuevos.inicio', ['id' => $tipo]) }}" class="btn-green">
                Volver al inicio
            </a>
            </form>
        </section>
    </main>
    <!-- FOOTER -->
    <footer class="footer">
        <p>
            © 2026 JetVan. Todos los derechos reservados.
        </p>
    </footer>
</body>

</html>