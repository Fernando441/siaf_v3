// "use strict";
// var Modulo = function() {

//     var validacion = function() {
//         //validacion de formulario
//         const form = document.getElementById('submit_proposicion');
//         var validador = FormValidation.formValidation(
//             form,
//             {
//                 locale: 'es_ES',
//                 localization: FormValidation.locales.es_ES,
//                 fields: {
//                     codigo_postal: {
//                         validators: {
//                             notEmpty: {
//                             },
//                             regexp: {
//                                 regexp: CP_MX_REGEXP,
//                                 message: CP_MX_MESSAGE,
//                             },
//                         }
//                     },
//                 },
//                 plugins: {
//                     trigger: new FormValidation.plugins.Trigger(),
//                     submitButton: new FormValidation.plugins.SubmitButton(),
//                     declarative: new FormValidation.plugins.Declarative({
//                         html5Input: true,
//                     }),
//                     bootstrap: new FormValidation.plugins.Bootstrap({
//                         //  eleInvalidClass: '', // Repace with uncomment to hide bootstrap validation icons
//                         //  eleValidClass: '',   // Repace with uncomment to hide bootstrap validation icons
//                     }),
//                 }
//             }
//         ).on('core.form.valid', function() {
//             toastr.success("Guardando, Por favor Espere...");
//         }).on('core.form.invalid', function() {
//             toastr.warning("Por favor, Ingrese la información marcada en rojo.");
//             KTUtil.scrollTop();
//         });

        
//         const dataTable = $("#kdatatable_proposicion_economica").DataTable({
//             language: {
//                 'lengthMenu': 'Display _MENU_',
//                 "url": $('#datatable_i18n').val(),
        
//             },
//             lengthMenu: [
//                 [100],
//                 [100],
//             ],
        
        
//             "dom":
//             "<'row'" +
//             "<'col-sm-6 d-flex align-items-center justify-conten-start'l>" +
//             "<'col-sm-6 d-flex align-items-center justify-content-end'f>" +
//             ">" +
        
//             "<'table-responsive'tr>" +
        
//             "<'row'" +
//             "<'col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start'i>" +
//             "<'col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end'p>" +
//             ">"
//         });
        
//         $( "#btnGuardar" ).click(function( e ) {
//             e.preventDefault();
            
//             validador.validate().then(function(status) {
//                 if (status === 'Valid'){
//                     var btnGuardar = document.getElementById('btnGuardar');
//                     KTUtil.btnWait( btnGuardar, 'spinner spinner-right spinner-white pr-15', 'Espere...', true);
//                     dataTable.search('').draw();
//                     form.submit();
//                 }
//             });
//         });
//     };

//     var initEvents = function() {

//     };

//     return {

//         //main function to initiate the module
//         init: function() {
//             initEvents();
//             validacion();
//         },

//     };

// }();

// jQuery(document).ready(function() {
//     Modulo.init();
// });




// $("#pre_diario").click(function(){
//     // alert("Precio iario");
//     $("#div_precio_mensual").hide();
//     $("#div_precio_anual").hide();
//     $("#div_precio_diario").show();
// });

// $("#pre_mensual").click(function(){
//     // alert("Precio iario");
//     $("#div_precio_diario").hide();
//     $("#div_precio_anual").hide();
//     $("#div_precio_mensual").show();
// });

// $("#pre_anual").click(function(){
//     // alert("Precio iario");
//     $("#div_precio_mensual").hide();
//     $("#div_precio_diario").hide();
//     $("#div_precio_anual").show();
// });




"use strict";

var Modulo = function() {

    var validacion = function() {

        const form = document.getElementById('submit_proposicion');
        const tabla = $('#kdatatable_proposicion_economica');
        const btnGuardar = document.getElementById('btnGuardar');

        console.log("Iniciando módulo...");
        console.log("Formulario:", form);
        console.log("Tabla:", tabla.length);
        console.log("Botón:", btnGuardar);

        if (!form || tabla.length === 0 || !btnGuardar) {
            console.error("No se encontraron los elementos necesarios.");
            return;
        }

        // Selecciones iniciales
        let seleccionados = new Set(
            (window.segmentosIniciales || []).map(id => String(id))
        );

        // Validación
        const validador = FormValidation.formValidation(form, {

            locale: 'es_ES',
            localization: FormValidation.locales.es_ES,

            fields: {
                codigo_postal: {
                    validators: {
                        notEmpty: {},
                        regexp: {
                            regexp: CP_MX_REGEXP,
                            message: CP_MX_MESSAGE,
                        },
                    }
                }
            },

            plugins: {
                trigger: new FormValidation.plugins.Trigger(),
                submitButton: new FormValidation.plugins.SubmitButton(),
                declarative: new FormValidation.plugins.Declarative({
                    html5Input: true,
                }),
                bootstrap: new FormValidation.plugins.Bootstrap({})
            }

        });

        // DataTable
const dataTable = tabla.DataTable({

    destroy: true,
    processing: true,

    paging: true,
    pagingType: "full_numbers",

    pageLength: 25,
    lengthMenu: [25, 50, 100],

    searching: true,
    ordering: true,
    info: true,

    language: {
        url: $('#datatable_i18n').val()
    }
});

console.log("Paginación:", dataTable.page.info());

        // Restaurar checkboxes
        function restaurarSeleccion() {

            tabla.find('.checkbox-segmento').each(function() {

                this.checked = seleccionados.has(String(this.value));

            });

        }

        // Registrar selección
        tabla.on('change', '.checkbox-segmento', function() {

            const id = String(this.value);

            if (this.checked) {
                seleccionados.add(id);
            } else {
                seleccionados.delete(id);
            }

            console.log("IDs seleccionados:", Array.from(seleccionados));

        });

        // Al cambiar de página o buscar
        dataTable.on('draw.dt', function() {
            restaurarSeleccion();
        });

        // Primera restauración
        restaurarSeleccion();

        // Crear inputs ocultos
        function agregarSegmentosFormulario() {

            $(form).find('.segmentos-hidden').remove();

            seleccionados.forEach(function(id) {

                $('<input>', {
                    type: 'hidden',
                    name: 'segmento[]',
                    value: id,
                    class: 'segmentos-hidden'
                }).appendTo(form);

            });

        }

        // Guardar
        btnGuardar.addEventListener('click', function(e) {

            e.preventDefault();

            console.log("Clic en guardar");

            validador.validate().then(function(status) {

                console.log("Resultado validación:", status);

                if (status === 'Valid') {

                    agregarSegmentosFormulario();

                    console.log("Datos preparados:");
                    console.log("Segmentos:", Array.from(seleccionados));

                    KTUtil.btnWait(
                        btnGuardar,
                        'spinner spinner-right spinner-white pr-15',
                        'Espere...',
                        true
                    );

                    // Envío nativo del formulario
                    HTMLFormElement.prototype.submit.call(form);

                } else {

                    console.warn("El formulario tiene campos inválidos.");

                    KTUtil.scrollTop();

                }

            }).catch(function(error) {

                console.error("Error de validación:", error);

            });

        });

    };

    return {

        init: function() {
            validacion();
        }

    };

}();

jQuery(document).ready(function() {
    Modulo.init();
});



// Selección de tipo de precio
$("#pre_diario").click(function() {
    $("#div_precio_mensual").hide();
    $("#div_precio_anual").hide();
    $("#div_precio_diario").show();
});

$("#pre_mensual").click(function() {
    $("#div_precio_diario").hide();
    $("#div_precio_anual").hide();
    $("#div_precio_mensual").show();
});

$("#pre_anual").click(function() {
    $("#div_precio_mensual").hide();
    $("#div_precio_diario").hide();
    $("#div_precio_anual").show();
});
