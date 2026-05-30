<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitud de Inspección</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.3;
            padding: 15px;
        }
        
        .header {
            display: table;
            width: 100%;
            border: 2px solid #000;
            margin-bottom: 10px;
        }
        
        .header-row {
            display: table-row;
        }
        
        .header-cell {
            display: table-cell;
            padding: 5px;
            vertical-align: middle;
            border: 1px solid #000;
        }
        
        /* .logo-ema {
            width: 15%;
            background-color: #2d5f3f;
            text-align: center;
            color: white;
            font-weight: bold;
            font-size: 24px;
        } */
        
        .title-section {
            width: 55%;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
        }
        
        .logo-prexi {
            width: 15%;
            text-align: center;
        }
        
        .code-section {
            width: 15%;
            font-size: 8px;
            text-align: center;
        }
        
        .contact-info {
            background-color: #2d5f3f;
            color: white;
            padding: 3px 5px;
            text-align: center;
            font-size: 9px;
            margin-bottom: 5px;
        }
        
        .form-section {
            border: 2px solid #000;
            margin-bottom: 5px;
        }
        
        .form-row {
            display: table;
            width: 100%;
            border-bottom: 1px solid #000;
        }
        
        .form-row:last-child {
            border-bottom: none;
        }
        
        .form-cell {
            display: table-cell;
            padding: 4px;
            border-right: 1px solid #000;
            vertical-align: top;
        }
        
        .form-cell:last-child {
            border-right: none;
        }
        
        .form-label {
            font-size: 8px;
            font-weight: bold;
        }
        
        .form-value {
            font-size: 10px;
            margin-top: 2px;
            border-bottom: 1px solid #000;
            min-height: 14px;
        }
        
        .checkbox-section {
            display: table;
            width: 100%;
            margin: 5px 0;
        }
        
        .checkbox-row {
            display: table-row;
        }
        
        .checkbox-cell {
            display: table-cell;
            padding: 5px;
            border: 1px solid #000;
            text-align: center;
            vertical-align: middle;
        }
        
        .checkbox {
            width: 15px;
            height: 15px;
            border: 2px solid #000;
            display: inline-block;
            position: relative;
            vertical-align: middle;
        }
        
        .checkbox.checked::after {
            content: 'X';
            position: absolute;
            top: -3px;
            left: 2px;
            font-size: 16px;
            font-weight: bold;
        }
        
        .table-header {
            background-color: #2d5f3f;
            color: white;
            padding: 5px;
            text-align: center;
            font-weight: bold;
            font-size: 9px;
            margin-top: 5px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }
        
        table th, table td {
            border: 1px solid #000;
            padding: 4px;
            text-align: center;
            font-size: 9px;
        }
        
        table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        
        .comments-section {
            border: 1px solid #000;
            padding: 5px;
            min-height: 40px;
            margin-bottom: 5px;
        }
        
        .terms-section {
            font-size: 7px;
            text-align: justify;
            line-height: 1.2;
            margin-bottom: 5px;
            padding: 5px;
            border: 1px solid #000;
        }
        
        .signature-section {
            display: table;
            width: 100%;
            margin-top: 10px;
        }
        
        .signature-cell {
            display: table-cell;
            width: 50%;
            text-align: center;
            padding: 10px;
        }
        
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 10px;
            padding-top: 5px;
            font-size: 9px;
        }
        
        .small-text {
            font-size: 7px;
        }

        .footer {
            position: absolute;
            bottom: 20px;
            right: 30px;
            font-size: 12px;
        }
        .page {
            position: relative;
            min-height: 100%;
        }
    </style>
</head>
<body>
    @foreach($chunks as $pageIndex => $instruments)

    <div class="page">
        <!-- Header -->
        <div class="header">
            <div class="header-row">
                {{-- <div class="header-cell logo-ema"> --}}
                <div class="header-cell">
                    <img src="/storage/app/public/ema.jpeg" alt="ema" style="height: 50px; width: 120px; display: block; margin: 0 auto;">
                </div>
                <div class="header-cell title-section">
                    SOLICITUD DE INSPECCIÓN DE BÁSCULAS DE<br>
                    BAJO, MEDIANO Y ALTO ALCANCE
                </div>
                <div class="header-cell logo-prexi">
                    <img src="/storage/app/public/prexi.jpeg" alt="ema" style="height: 50px; width: 80px; display: block; margin: 0 auto;">
                </div>
                <div class="header-cell code-section">
                    <div><strong>Código:</strong></div>
                    <div>F-UI-01</div>
                    <div><strong>Rev. 02</strong></div>
                    <div>Fecha: Sept. 2023</div>
                </div>
            </div>
        </div>
    
        <!-- Contact Info -->
        <div class="contact-info">
            Línea de atención al cliente: 449.655.0069 / Correo: calidad@inspeccionprexi.com
            <span style="float: right; background: white; color: #000; padding: 2px 5px;">FOLIO {{ $data->folio }}</span>
        </div>
        
        <!-- Client Information -->
        <div class="form-section">
            <div class="form-row">
                <div class="form-cell" style="width: 70%;">
                    <div class="form-label">Nombre/ Razón Social:</div>
                    <div class="form-value">{{ $data->company_name }}</div>
                </div>
                <div class="form-cell" style="width: 30%;">
                    <div class="form-label">Fecha:</div>
                    <div class="form-value">{{ $data->date }}</div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-cell" style="width: 50%;">
                    <div class="form-label">R.F.C.</div>
                    <div class="form-value">{{ $data->rfc }}</div>
                </div>
                <div class="form-cell" style="width: 50%;">
                    <div class="form-label">Giro:</div>
                    <div class="form-value">{{ $data->business_line }}</div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-cell" style="width: 50%;">
                    <div class="form-label">Domicilio:</div>
                    <div class="form-value">{{ $data->company_address }}</div>
                </div>
                <div class="form-cell" style="width: 50%;">
                    <div class="form-label">C.P.</div>
                    <div class="form-value">{{ $data->company_zip_code }}</div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-cell" style="width: 40%;">
                    <div class="form-label">Municipio/Edo.:</div>
                    <div class="form-value">{{ $data->company_municipality }}, {{ $data->company_state }}</div>
                </div>
                <div class="form-cell" style="width: 30%;">
                    <div class="form-label">Teléfono:</div>
                    <div class="form-value">{{ $data->phone }}</div>
                </div>
                <div class="form-cell" style="width: 30%;">
                    <div class="form-label">Correo Elec.</div>
                    <div class="form-value">{{ $data->email }}</div>
                </div>
            </div>
        </div>
        
        <!-- Inspection Type -->
        <div class="form-section">
            <div class="form-row">
                <div class="form-cell" style="width: 20%;">
                    <div class="form-label">Tipo de Inspección</div>
                    <div class="small-text">(Marca con "X")</div>
                </div>
                <div class="form-cell checkbox-cell" style="width: 10%;">
                    <div class="form-label">INICIAL</div>
                </div>
                <div class="form-cell checkbox-cell" style="width: 5%;">
                    <div class="checkbox {{ $data->type_inspection == 'inicial' ? 'checked' : '' }}"></div>
                </div>

                <div class="form-cell checkbox-cell" style="width: 10%;">
                    <div class="form-label">PERIÓDICA</div>
                </div>
                <div class="form-cell checkbox-cell" style="width: 5%;">
                    <div class="form-label">1er Sem</div>
                    <div class="checkbox {{ $data->type_inspection == 'semestre1'  ? 'checked' : '' }}"></div>
                </div>
                <div class="form-cell checkbox-cell" style="width: 5%;">
                    <div class="form-label">2do Sem</div>
                    <div class="checkbox {{ $data->type_inspection == 'semestre2'  ? 'checked' : '' }}"></div>
                </div>
                <div class="form-cell checkbox-cell" style="width: 10%;">
                    <div class="form-label">EXTRAORDINARIA</div>
                </div>
                <div class="form-cell checkbox-cell" style="width: 5%;">
                    <div class="checkbox {{ $data->type_inspection == 'extraordinaria' ? 'checked' : '' }}"></div>
                </div>
            </div>
        </div>
        
        <!-- Instruments Table -->
        <div class="table-header">
            DATOS DE LOS INSTRUMENTOS PARA PESAR DE FUNCIONAMIENTO NO AUTOMÁTICO
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No.</th>
                    <th style="width: 15%;">Marca</th>
                    <th style="width: 20%;">Modelo</th>
                    <th style="width: 15%;">Número de serie</th>
                    <th style="width: 15%;">Tipo de instrumento</th>
                    <th style="width: 10%;">Alcance Máximo</th>
                    <th style="width: 10%;">División Mínima</th>
                    <th style="width: 10%;">Clase de Exactitud</th>
                </tr>
            </thead>
            <tbody>
                {{-- @foreach($data->applicationInstruments as $instrumento) --}}
                @foreach($instruments as $instrumento)
                <tr>
                    <td>{{ ($pageIndex * 5) + $loop->iteration }}</td>
                    <td>{{ $instrumento['brand'] }}</td>
                    <td>{{ $instrumento['model'] }}</td>
                    <td>{{ $instrumento['serial_number'] }}</td>
                    <td>{{ $instrumento['type_instrument'] }}</td>
                    <td>{{ $instrumento['maximum_range'] }}</td>
                    <td>{{ $instrumento['minimum_division'] }}</td>
                    <td>{{ $instrumento['accuracy_class'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="small-text" style="margin-bottom: 5px;">
            Tipo de instrumento: E= Electrónico; M= Mecánico; H= Híbrido o Electromecánico
        </div>
        
        <!-- Comments -->
        <div class="comments-section">
            <div class="form-label">Comentarios:</div>
            <div style="margin-top: 5px;">{{ $data->comments ?? 'Ninguno' }}</div>
        </div>
        
        <!-- Terms and Conditions -->
        <div class="terms-section">
            Conforme a lo dispuesto en la Ley de Infraestructura y Calidad (LIC), TÍTULO SEXTO DE LA EVALUACIÓN DE LA CONFORMIDAD, Capítulo I Mecanismos y reglas para la Evaluación de la Conformidad, Art. 62 referente a: Las autoridades normalizadoras o los Organismos de Evaluación de la Conformidad podrán evaluar la conformidad a petición de la parte, para fines particulares, oficiales, de importación o de exportación. Los resultados de la Evaluación de la Conformidad se harán constar por escrito. Me permito solicitar a PREXI verificaciones S.A. de C.V. con acreditación UVIM219, el servicio de inspección, con los datos asentados en la presente solicitud y de conformidad con las cláusulas siguientes:<br><br>

            1. Esta solicitud es intransferible; Los datos asentados son proporcionados por el solicitante y/o su representante legal, por lo que está de acuerdo que en caso de que algún dato resulte inexacto o falso, no se dará trámite ni se le prestará el servicio de inspección, quedando sin efectos y a favor de esta unidad de inspección el pago que se haya efectuado.<br><br>

            2. Únicamente se inspeccionarán los instrumentos relacionados en esta solicitud, en estricto apego a las disposiciones establecidas en la Norma Oficial Mexicana NOM-010-SCFI-1994, publicada en el Diario Oficial de la Federación el 9 de Junio de 1999.<br><br>

            3. Los instrumentos de medición, se inspeccionarán en el domicilio asentado en la presente solicitud.<br><br>

            4. En apego a las disposiciones contenidas en la NOM-010-SCFI-1994, publicada en el Diario Oficial de la Federación el 9 de Junio de 1999 y la normativa vigente por la secretaría de comercio y fomento industrial en la lista de instrumentos de medida cuya inspección será obligatoria, el solicitante manifiesta sujetarse voluntariamente a dichos ordenamientos jurídicos, obligándose a permitir lo siguiente:<br><br>

            a) Cuando el resultado de la inspección, se determine que algún(os) instrumento(s) de medición, no satisfacen los requisitos establecidos en la NOM-010-SCFI-1994, el inspector procederá a colocar una calcomanía de INSTRUMENTO NO APTO PARA TRANSACCIONES COMERCIALES y el solicitante no podrá utilizar el equipo para fines de transacciones comerciales sino hasta que haya sido ajustado y/o reparado e inspeccionado nuevamente.<br><br>

            5. La condición del instrumento inspeccionado se pierde por las siguientes causas:<br>
            a) Se destruya, remueva, viole u altere de cualquier forma el holograma correspondiente a la inspección o el dispositivo de inviolabilidad, aun cuando esto hubiere ocurrido por caso fortuito o por reparación del instrumento de medición.<br>
            b) Se alteren por cualquier medio los mecanismos de funcionamiento y uso del instrumento de medición en detrimento de sus características metrológicas y condiciones de funcionamiento asignadas.<br><br>

            <strong>CONFIDENCIALIDAD:</strong> La UVIM 219 se compromete a mantener la confidencialidad y a salvaguardar toda la información y documentación que le es proporcionada y/o presentada por los poseedores de los instrumentos de medición. La presente solicitud no se reproducirá sin omitir información alguna sin la aprobación del usuario y/o la unidad de inspección.<br><br>

            <strong>IMPARCIALIDAD:</strong> El cliente al realizar la firma de este documento confirma que no cuenta con alguna relación con la UVIM 219 que comprometa la imparcialidad de la actividad de inspección tales como: propiedad, la gobernabilidad, la dirección, el personal, los recursos compartidos, las finanzas, los contratos, el marketing, ni paga de comisión por ventas u otros incentivos para remisión de nuevos clientes.
        </div>
        
        <!-- Signatures -->
        <div class="signature-section">
            <div class="signature-cell">
                <div style="margin-bottom: 0;">
                    @if(!empty($data->user_instrument))
                        {{ $data->user_instrument }}
                    @else
                        &nbsp;
                    @endif
                </div>
                <div class="signature-line">
                    <strong>Nombre y firma del usuario del instrumento</strong>
                </div>
            </div>
            <div class="signature-cell">
                <div style="margin-bottom: 0;">&nbsp;</div>
                <div class="signature-line">
                    {{-- <div style="margin-bottom: 5px;">{{ $personal_nombre }}</div> --}}
                    <strong>Nombre y firma del personal de la UVA</strong>
                </div>
            </div>
        </div>
        {{-- Número de página --}}
        <div style="text-align: right; margin-top: 20px;" class="footer">
            Página {{ $pageIndex + 1 }} de {{ $totalPages }}
        </div>
    </div>
    {{-- Salto de página excepto en la última --}}
    @if(!$loop->last)
        <div style="page-break-after: always;"></div>
    @endif

@endforeach

</body>
</html>
