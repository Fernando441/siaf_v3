<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <style type="text/css">
        * {
          margin: 0;
          padding: 0;
          box-sizing: border-box;
          /* Fuente limpia y estándar para PDF; evita sustituciones raras en servidores */
          font-family: Arial, "Helvetica Neue", Helvetica, sans-serif;
        }

        body {
          background-color: #f3f4f6;
          color: #0f172a;
          padding: 24px;
          -webkit-print-color-adjust: exact;
          print-color-adjust: exact;
        }

        .layout-root {
          width: 100%;
          max-width: 1120px;
          margin: 0 auto;
          border-collapse: collapse;
        }

        .top-cell {
          vertical-align: top;
        }

        .top-gap {
          width: 20px;
        }

        .row-spacer {
          height: 20px;
        }

        /* Tarjetas base */
        .card-table {
          width: 100%;
          border-collapse: separate;
          border-spacing: 0;
          background-color: #ffffff;
          border: 1px solid #d1d5db;
          border-radius: 10px;
        }

        /* Estatus */
        .status-table th {
          text-align: left;
          font-size: 13px;
          font-weight: 600;
          color: #374151; /* Más oscuro y legible */
          padding: 18px 22px 12px 22px;
        }

        .status-table td.status-item {
          padding: 4px 14px 18px 22px;
          font-size: 13px;
          color: #4b5563; /* Oscuro en lugar de gris claro */
          white-space: nowrap;
        }

        .status-table td.status-item + td.status-item {
          padding-left: 6px;
        }

        .status-table td.status-item.is-active {
          color: #0f172a;
          font-weight: 700;
        }

        .dot {
          display: inline-block;
          width: 8px;
          height: 8px;
          border-radius: 50%;
          margin-right: 7px;
          vertical-align: middle;
        }

        .dot-muted {
          background-color: #9ca3af;
        }

        .dot-active {
          background-color: #16a34a; /* Verde más sólido para mejor contraste en PDF */
        }

        /* Precios */
        .price-table th {
          text-align: left;
          font-size: 13px;
          font-weight: 600;
          color: #374151;
          padding: 18px 22px 10px 22px;
        }

        .price-table td.price-value {
          padding: 0 22px 18px 22px;
          font-size: 22px;
          font-weight: 700;
          color: #090d16;
          white-space: nowrap;
        }

        /* Tabla de datos en 4 columnas */
        .specs-table {
          table-layout: fixed;
        }

        .specs-table thead th {
          text-align: left;
          font-size: 14px;
          font-weight: 700;
          color: #111827;
          padding: 18px 24px 12px 24px;
          border-bottom: 1px solid #e5e7eb;
        }

        .specs-table tbody td {
          width: 25%;
          vertical-align: top;
          padding: 18px 24px;
          border-bottom: 1px solid #e5e7eb;
        }

        .specs-table tbody tr:last-child td {
          border-bottom: none;
          padding-bottom: 22px;
        }

        .spec-label {
          display: block;
          font-size: 12.5px;
          font-weight: 600;
          color: #374151; /* Antes era gris claro (#8b92a0) */
          margin-bottom: 6px;
        }

        .spec-value {
          display: block;
          font-size: 14px;
          font-weight: 700;
          color: #090d16; /* Negro profundo */
          line-height: 1.35;
          overflow-wrap: anywhere;
        }


    </style>
</head>

<body>

  <table class="layout-root" role="presentation">
    <tbody>
      <!-- FILA SUPERIOR: Estatus + Precios -->
      <tr>
        <td class="top-cell">

        </td>

        <td class="top-cell top-gap"></td>

        <td class="top-cell">

        </td>

        <td class="top-cell top-gap"></td>

        <td class="top-cell">
          <table class="card-table price-table">
            <thead>
              <tr>
                <th>Precio unidad</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                
                <td class="price-value">$182,790.00</td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>

      <!-- SEPARADOR VERTICAL -->
      <tr>
        <td colspan="5" class="row-spacer"></td>
      </tr>

      <!-- BLOQUE PRINCIPAL: 4 COLUMNAS A ANCHO COMPLETO -->
      <tr>
        <td colspan="5">
          <table class="card-table specs-table">
            <thead>
              <tr>
                <th colspan="4">Datos generales del vehículo</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td>
                  <span class="spec-label">Contrato</span>
                  <span class="spec-value">801103376</span>
                </td>
                <td>
                  <span class="spec-label">Contrato actual</span>
                  <span class="spec-value">CFE</span>
                </td>
                <td>
                  <span class="spec-label">Económico</span>
                  <span class="spec-value">2248045</span>
                </td>
                <td>
                  <span class="spec-label">Serie / VIN</span>
                  <span class="spec-value">3N1CN8AE0RL864234</span>
                </td>
              </tr>

              <tr>
                <td>
                  <span class="spec-label">Vehículo</span>
                  <span class="spec-value">VERSA SENSE TM</span>
                </td>
                <td>
                  <span class="spec-label">Modelo</span>
                  <span class="spec-value">2024</span>
                </td>
                <td>
                  <span class="spec-label">Placas</span>
                  <span class="spec-value">MGL590A</span>
                </td>
                <td>
                  <span class="spec-label">Estado</span>
                  <span class="spec-value">Baja California</span>
                </td>
              </tr>

              <tr>
                <td>
                  <span class="spec-label">Transmisión</span>
                  <span class="spec-value">MANUAL</span>
                </td>
                <td>
                  <span class="spec-label">Kilometraje</span>
                  <span class="spec-value">—</span>
                </td>
                <td>
                  <span class="spec-label">Color</span>
                  <span class="spec-value">—</span>
                </td>
                <td>
                  <span class="spec-label">Pasajeros</span>
                  <span class="spec-value">—</span>
                </td>
              </tr>

              <tr>
                <td>
                  <span class="spec-label">Puertas</span>
                  <span class="spec-value">—</span>
                </td>
                <td></td>
                <td></td>
                <td></td>
              </tr>
            </tbody>
          </table>
        </td>
      </tr>
    </tbody>
  </table>




</body>


</html>
