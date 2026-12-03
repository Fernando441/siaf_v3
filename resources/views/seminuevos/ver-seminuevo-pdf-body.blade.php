<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <style type="text/css">

        div {
                            /*border: 1px solid #000000;*/
        }
        body {
            font-family:'Helvetica, Arial, sans-serif; font-size: 12px;';
            font-size: 12px;
            /*               border: 1px solid black;*/
        }



        #divDatos div {
            padding-bottom: 7px;
        }
        #div-pie p {
            margin: 0px auto auto 200px;
            text-align: right;
            font-size: 70%;
        }

        .table {
            /*width: 100%;*/
            margin-bottom: 0.9rem;
            background-color: rgba(0,0,0,0);
        }
        table {
            border-collapse: collapse;
            page-break-inside: avoid;
        }
        thead {
            display: table-header-group;
            vertical-align: middle;
            /*border-color: inherit;*/
        }

        .table thead th {
            vertical-align: bottom;
            border-bottom: 2px solid #f4f5f8;
        }

        .table th {
            font-weight: 500;
        }

        .table th, .table td {
            padding: .75rem;
            vertical-align: top;
            border-top: 1px solid #f4f5f8;
        }


        .borde_gris {
            background: white;
            border: 1px solid #e7e7ea;
            padding: 20px;
        }

        thead th {
            background: #C4C4C4;
            color: #000000;
            border-bottom: 0;
            border-top: 0;
        }

        .table thead th {
            vertical-align: bottom;
            border-bottom: 2px solid #f4f5f8;
        }
        .table th {
            font-weight: 500;
        }
        .table th, .table td {
            padding: .75rem;
            vertical-align: top;
            border-top: 1px solid #e7e7ea;
        }
        table tr {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>

        <div class="izquierdab borde_gris row" style="text-align:justify; text-justify:inter-word; margin-top: 100px;">
            <table width="100%" style="vertical-align: top; border: 1px;">
                <tr>
                    <td   align="left" style="text-align: center;font-weight: bold;"> 
                        <p  style="font-size: 13px;" >NO. FOLIO:</p><br>

                    </td>
                    <td   align="right" style="text-align: center;font-weight: bold;">
                        @if($unidad->op_apartado != 1)
                            <p  style="font-size: 13px;" >PRECIO: ${{  number_format($unidad->precio_cliente, 2, '.', ',') }}</p><br>
                        @else
                            <p  style="font-size: 13px;" >PRECIO:  ${{  number_format($unidad->precio_publico, 2, '.', ',') }}</p><br>
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        <br>

        <table class="table" cellpadding="8" style="page-break-inside: avoid;">
            <thead>
                <tr>
                    <th class="table_header" width="33%" colspan="2" style="text-align: center;" ><p style="font-size: 19px; font-weight: bold;" >DATOS DE LA UNIDAD</p></th>
                </tr>
            </thead>
            <tbody>


                <tr>
                    <td ><p style="font-size: 15px; font-weight: bold;" >SERIE: {{ $unidad->serie }}</p></td>
                    <td ><p style="font-size: 15px; font-weight: bold;" >VEHICULO: {{ $unidad->vehiculo }}</p>
                    </td>
                </tr>
                <tr>
                    <td ><p style="font-size: 15px; font-weight: bold;" >MODELO: {{ $unidad->modelo }}</p> </td>
                    <td ><p style="font-size: 15px; font-weight: bold;" >PLACAS: {{ $unidad->placas }}</p>
                    </td>
                </tr>
                <tr>
                    <td ><p style="font-size: 15px; font-weight: bold;" >TRANSMISION: {{ $unidad->transmision }}</p>
                    </td>
                    <td ><p style="font-size: 15px; font-weight: bold;" >ESTADO: {{ $unidad->estado }}</p>
                    </td>
                </tr>
                <tr>
                    <td ><p style="font-size: 15px; font-weight: bold;" >CONTRATO: {{ $unidad->contrato }}</p>
                    </td>
                    <td ><p style="font-size: 15px; font-weight: bold;" >CONTRATO ATC.: {{ $unidad->contrato_act }}</p>
                    </td>

                </tr>    

 

            </tbody>
        </table>

        
        <table class="table" cellpadding="8" style="overflow:wrap">
            <thead>
                <tr>
                    <th class="table_header" width="33%" colspan="8" style="text-align: center;" ><strong>DATOS DEL CLIENTE</strong></th>
                </tr>
                
            </thead>
            <tbody>
                <tr>
                    <td><strong>NOMBRE</strong></td>
                    <td><strong>CORREO</strong></td>
                    <td><strong>TELEFONO</strong></td>
                    <td><strong>FECHA DE APARTADO</strong></td>
                    {{-- <td><strong>Modelo</strong></td> --}}
                </tr>

             
            </tbody>
        </table>





 


</body>


</html>
