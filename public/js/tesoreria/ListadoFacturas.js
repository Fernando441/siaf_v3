"use strict";
$(document).ready(function () {
    obtenerFolios();
    function obtenerFolios() {
        let url = $('#obtenerFoliosUrl').val();
        // Mensaje mientras se obtienen los datos
        $('#tablaFacturasVoBo tbody').html(`
            <tr>
                <td>Consultando folios...</td>
            </tr>
        `);
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                let tbody = $('#tablaFacturasVoBo tbody');
                tbody.empty();

                if (response.success && response.folios.length > 0) {
                    $.each(response.folios, function (index, folio) {
                        let fila = $('<tr>');
                        let columna = $('<td>').text(folio);

                        fila.append(columna);
                        tbody.append(fila);
                    });
                } else {
                    tbody.html(`
            <tr>
                <td>No se encontraron folios.</td>
            </tr>
        `);
                }

                // Mostrar total directamente en la vista
                $('#totalFolios').text(response.total);
            },
            error: function (xhr) {
                console.error('Error al obtener los folios:', xhr.responseText);
                $('#tablaFacturasVoBo tbody').html(`
                    <tr>
                        <td>Error al consultar los folios.</td>
                    </tr>
                `);
            }
        });
    }
});