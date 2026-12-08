
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vehículo apartado</title>
</head>
<body style="margin:0; padding:0; background-color:#f1f4f8; font-family:Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" border="0"
       style="background-color:#f1f4f8; padding:30px 10px;">
    <tr>
        <td align="center">

            <table width="600" cellpadding="0" cellspacing="0" border="0"
                   style="max-width:600px; width:100%; background:#ffffff; border-radius:10px; overflow:hidden;">

                <!-- ENCABEZADO Y LOGO -->
                <tr>
                    <td align="center" style="background:#70FF75; padding:30px 20px;">

                        <img src="{{ $logo }}"
                             alt=""
                             width="170"
                             style="display:block; max-width:170px; height:auto; margin-bottom:20px;">

                        <h2 style="color:#ffffff; margin:0; font-size:22px;">
                            Confirmación de apartado
                        </h2>

                    </td>
                </tr>

                <!-- CONTENIDO -->
                <tr>
                    <td style="padding:40px 35px; color:#404b5a;">

                        <h2 style="text-align:center; color:#70FF75; font-size:24px;">
                            ¡Gracias por tu preferencia!
                        </h2>

                        <p style="text-align:center; margin:20px 0;">
                            <span style="background:#e5f7ed; color:#16834a;
                                         padding:9px 18px; border-radius:20px;
                                         font-size:13px; font-weight:bold;">
                                VEHÍCULO APARTADO
                            </span>
                        </p>

                        <p style="font-size:15px; line-height:1.8;">
                            Estimado(a) cliente:
                        </p>

                        <p style="font-size:15px; line-height:1.8;">
                            Nos complace informarle que hemos recibido
                            correctamente su solicitud y que el vehículo
                            <span style="font-weight: bold;">{{ $unidad->vehiculo }}</span> ha sido apartado.
                        </p>

                        <p style="font-size:15px; line-height:1.8;">
                            Nuestro equipo de asesores se pondrá en contacto
                            con usted en breve para dar seguimiento a su
                            solicitud y proporcionarle información sobre
                            los siguientes pasos del proceso.
                        </p>

                        <p style="font-size:15px; line-height:1.8;">
                            Agradecemos su confianza y preferencia.
                            Será un placer atenderle.
                        </p>

                        <p style="font-size:15px; line-height:1.8; margin-top:30px;">
                            Saludos cordiales,<br>
                            <strong style="color:#172B4D;">
                                Departamento de Ventas
                            </strong>
                        </p>

                    </td>
                </tr>

                <!-- PIE -->
                <tr>
                    <td align="center"
                        style="background:#f1f4f8; padding:22px;">

                        <p style="font-size:12px; color:#64748b; margin:0;">
                            Gracias por confiar en nosotros.
                        </p>

                        <p style="font-size:11px; color:#94a3b8; margin-top:10px;">
                            JETVAN SEMINUEVOS | Todos los derechos reservados
                        </p>

                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>
