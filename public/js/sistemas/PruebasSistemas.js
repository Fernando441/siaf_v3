$('.btnEnviarCorreo').click(function () {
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
  }).then(function (result) {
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
