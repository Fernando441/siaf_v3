$("#kdatatable_vehiculos_disponibles").DataTable({
    processing: true,

    deferRender: true,

    pageLength: 25,

    lengthMenu: [10, 25, 50, 100],

    searchDelay: 500,

    stateSave: true,

    language: {
        lengthMenu: 'Mostrar _MENU_',
        url: $('#datatable_i18n').val()
    },

    dom:
        "<'row'" +
            "<'col-sm-6 d-flex align-items-center justify-content-start'l>" +
            "<'col-sm-6 d-flex align-items-center justify-content-end'f>" +
        ">" +
        "<'table-responsive'tr>" +
        "<'row'" +
            "<'col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start'i>" +
            "<'col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end'p>" +
        ">"
});
// $("#kdatatable_vehiculos_disponibles").DataTable({
//     lengthMenu: [10, 25, 50, 100],
//     pageLength: 25,

//     scrollX: true,
//     // scrollY: '500px',
//     scrollCollapse: false,

//     fixedColumns: {
//         leftColumns: 3
//     },

//     language: {
//         lengthMenu: 'Display _MENU_',
//         url: $('#datatable_i18n').val()
//     },

//     dom:
//         "<'row'" +
//         "<'col-sm-6 d-flex align-items-center justify-content-start'l>" +
//         "<'col-sm-6 d-flex align-items-center justify-content-end'f>" +
//         ">" +

//         "<'table-responsive'tr>" +

//         "<'row'" +
//         "<'col-sm-12 col-md-5 d-flex align-items-center justify-content-center justify-content-md-start'i>" +
//         "<'col-sm-12 col-md-7 d-flex align-items-center justify-content-center justify-content-md-end'p>" +
//         ">"
// });


$("#carga_masiva_cli").click(function(){

  var num_carga = document.getElementById("num_carga").value;
    if(num_carga == 0){
      document.getElementById("num_carga").value= 1;
      $("#div_cargamasiva").show();
    }

    if(num_carga == 1){
      var op = 0;
      document.getElementById("num_carga").value=0;
      $("#div_cargamasiva").hide();
    }

});


  $("#send_carga").click(function(){

    var file_carga = document.getElementById("file_carga").value;

     if(file_carga == ""){
         Swal.fire("Para continuar debes agregar un archivo .csv");
     }else{
         Swal.fire({
             position: "top-center",
             icon: "success",
             title: "Espere un momento, la información esta siendo procesada",
             showConfirmButton: false
         });
         document.getElementById("submit_carga").submit();
     }

});

$('#btnEnviarCorreo').click(function () {
  var id = $(this).data('id');
  Swal.fire({
    title: "Estas seguro de notificar al cliente",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Si, Notificar!",
    cancelButtonText: "No, Cancelar!",
    reverseButtons: true,
      confirmButtonColor: "#73ab17",
      cancelButtonColor: "#cc0c73",
  }).then(function(result) {
    if (result.value) {
      document.getElementById("id_email").value = id;
        Swal.fire({
          position: "top-center",
          icon: "success",
          title: "Espere un momento, la información esta siendo procesada",
          showConfirmButton: false
      });
      document.getElementById("send_mail").submit();
    } else if (result.dismiss === "cancel") {
      Swal.fire(
         "Cancelada",
        "La acción fue cancelada",
        "error"
      )
    }
  });





});