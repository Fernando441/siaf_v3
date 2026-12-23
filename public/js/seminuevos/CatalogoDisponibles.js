"use strict";
var Tabla = function() {

    $.fn.dataTable.Api.register('column().title()', function() {
        return $(this.header()).text().trim();
    });

    var initTable1 = function() {
        // begin first table
        var table = $('#kdatatable_disponibles').DataTable({
            responsive: true,
            // Pagination settings
            dom: `<'row'<'col-sm-12'tr>>
                    <'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7 dataTables_pager'lp>>`,
            // read more: https://datatables.net/examples/basic_init/dom.html

            lengthMenu: [5, 10, 25, 50],

            pageLength: 10,

            order: [[ 0, "desc" ]], //ordenamiento default
            language: {
                'lengthMenu': 'Display _MENU_',
                "url": $('#datatable_i18n').val()
            },

            processing: true,
            serverSide: true,
            ajax: {
                url:$('#disponiblesdatatable').val(),
                type:"POST",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: {
                    columnsDef: [
                       'id', 'no_serie', 'economico', 'vehiculo', 'modelo' ,'placas', 'estado', 'contrato', 'contrato_act', 'precio_publico', 'precio_cliente', 'permisos','acciones'],
                },

            },
            columns: [
                { data: 'acciones', responsivePriority: -1},
                { data: 'no_serie', orderable: true},
                { data: 'economico', orderable: true },
                { data: 'vehiculo', orderable: true },
                { data: 'modelo', orderable: true },
                { data: 'placas', orderable: true },
                { data: 'estado', orderable: true },
                { data: 'contrato', orderable: true },
                { data: 'contrato_act', orderable: true },
                { data: 'precio_publico', orderable: true },
                { data: 'precio_cliente', orderable: true },
                
                
            ],

            columnDefs: [
                {

                    width: '100px',
                    targets: -11,
                    title: 'opciones',
                    orderable: false,
                    render: function(data, type, full, meta) {

                        if (full.permisos.includes(397) && full.permisos.includes(395) ){
                           return `
                                <a href="/seminuevos/ver-vehiculo-disponible/`+full.id+`" class="btn btn-sm btn-clean btn-hover-icon-success btn-icon" title="Ver vehiculo" data-theme="dark" data-toggle="tooltip" data-placement="top">
                                    <span class="svg-icon svg-icon-md">
                                        <i class="flaticon-eye"></i>
                                    </span>
                                </a>
                                <a href="/seminuevos/editar-vehiculo-disponible/`+full.id+`" class="btn btn-sm btn-clean btn-hover-icon-success btn-icon" title="Editar vehiculo" data-theme="dark" data-toggle="tooltip" data-placement="top">
                                    <span class="svg-icon svg-icon-md">
                                        <i class="flaticon-edit"></i>
                                    </span>
                                </a>
                            `;
                        }

                       if (full.permisos.includes(395)){
                           return `
                                <a href="/seminuevos/ver-vehiculo-disponible/`+full.id+`" class="btn btn-sm btn-clean btn-hover-icon-success btn-icon" title="Ver vehiculo" data-theme="dark" data-toggle="tooltip" data-placement="top">
                                    <span class="svg-icon svg-icon-md">
                                        <i class="flaticon-eye"></i>
                                    </span>
                                </a>
                            `;
                        }

                    },
                }

            ],

            error: function(xhr, error, thrown) {

                console.error("Error DataTables:", error);
                console.error("Detalle:", thrown);
                console.error("Código HTTP:", xhr.status);
                console.error("Respuesta Laravel:", xhr.responseText);

            },

            buttons: [
                {extend: "excel", className: "invisible"},
                {extend: "pdf", className: "invisible"},
                {extend: "csv", className: "invisible"},
                {extend: "print", className: "invisible"},

            ],

            "drawCallback": function(settings, json) {
                KTApp.initTooltips();
            }


        }).on( 'init.dt', function () {
        });

        $('#export-excel').on('click', function () {
            table.button(0).trigger();
        });
        $('#export-pdf').on('click', function () {
            table.button(1).trigger();
        });
        $('#export-csv').on('click', function () {
            table.button(2).trigger();
        });
        $('#export-print').on('click', function () {
            table.button(3).trigger();
        });

        var filter = function() {
            var val = $.fn.dataTable.util.escapeRegex($(this).val());
            table.column($(this).data('col-index')).search(val ? val : '', false, false).draw();
        };

        $('#kt_search').on('click', function(e) {
            e.preventDefault();
            var params = {};
            $('.datatable-input').each(function() {
                var i = $(this).data('col-index');
                if (params[i]) {
                    params[i] += '|' + $(this).val();
                }
                else {
                    params[i] = $(this).val();
                }
            });
            $.each(params, function(i, val) {
                table.column(i).search(val ? val : '', false, false);
            });
            table.table().draw();
        });

        $('#kt_reset').on('click', function(e) {
            e.preventDefault();
            $('.datatable-input').each(function() {
                $(this).val('');
                table.column($(this).data('col-index')).search('', false, false);
            });
            table.table().draw();
        });

    };

    return {

        //main function to initiate the module
        init: function() {
            initTable1();
        },

    };

}();

jQuery(document).ready(function() {
    Tabla.init();
});