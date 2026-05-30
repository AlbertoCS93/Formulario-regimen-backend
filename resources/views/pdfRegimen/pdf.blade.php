<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dictamen de Inspección</title>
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
            border: 4px solid #000;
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
            padding: 0;
            margin: 0;
            
            /* border-right: 1px solid #000;  */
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
            width: 35px;
            height: 35px;
            border: 2px solid #000;
            display: inline-block;
            position: relative;
            vertical-align: middle;
        }
        
        .checkbox.checked::after {
            content: 'X';
            position: absolute;
            bottom: -5px;
            left: 6px;
            font-size: 35px;
            font-weight: bold;
        }
        
        .checkbox p {
            position: absolute;
            top: 5px;         /* ahora sí funciona porque p está posicionado */
            left: 50%;
            transform: translateX(-50%);
            margin: 0;
            font-size: 20px;
            /* font-weight: bold; */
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
            padding: 5px;
            border: 1px solid #000;
            margin-top: 0;
            margin-bottom: 0;
            padding-top: 0;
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






        .bloque-inferior table {
    margin: 0;
    padding: 0;
    border-collapse: collapse;
}

.bloque-inferior td,
.bloque-inferior th {
    padding: 2px 4px;
    margin: 0;
}

.bloque-inferior .form-row {
    margin: 0;
    padding: 0;
}

.bloque-inferior .form-cell {
    margin: 0;
    padding: 0;
}


.tabla-compacta td,
.tabla-compacta th {
    padding: 2px 4px;
    line-height: 1;
    vertical-align: middle;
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
                    DICTAMEN DE INSPECCIÓN DE BÁSCULAS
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
                
                </div>
                <div class="form-cell" style="width: 30%;">
                    <div class="form-label">Fecha:</div>
                    <div class="form-value">{{ $data->date }}</div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-cell" style="width: 50%;">
                    <div class="form-label">Nombre/ Razón Social:</div>
                    <div class="form-value">{{ $data->company_name }}</div>
                </div>
                <div class="form-cell" style="width: 25%;">
                    <div class="form-label">R.F.C.</div>
                    <div class="form-value">{{ $data->rfc }}</div>
                </div>
                <div class="form-cell" style="width: 25%;">
                    <div class="form-label">Giro:</div>
                    <div class="form-value">{{ $data->business_line }}</div>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-cell" style="width: 50%;">
                    <div class="form-label">Domicilio:</div>
                    <div class="form-value">{{ $data->company_address }}</div>
                </div>
                <div class="form-cell" style="width: 25%;">
                    <div class="form-label">C.P.</div>
                    <div class="form-value">{{ $data->company_zip_code }}</div>
                </div>
                <div class="form-cell" style="width: 25%;">
                    <div class="form-label">Municipio/Edo.:</div>
                    <div class="form-value">{{ $data->company_municipality }}, {{ $data->company_state }}</div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-cell" style="width: 30%;">
                    <div class="form-label">Teléfono:</div>
                    <div class="form-value">{{ $data->phone }}</div>
                </div>
                <div class="form-cell" style="width: 30%;">
                    <div class="form-label">Correo Elec.</div>
                    <div class="form-value">{{ $data->email }}</div>
                </div>
                <div class="form-cell" style="width: 20%;">
                    <div class="form-label">Latitud.</div>
                    <div class="form-value">{{ $data->latitude }}</div>
                </div>
                <div class="form-cell" style="width: 20%;">
                    <div class="form-label">Longitud.</div>
                    <div class="form-value">{{ $data->longitude }}</div>
                </div>
            </div>
        </div>
    
        <!-- Inspection Type -->
        {{-- <div class="form-section">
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
        </div> --}}
    
        <!-- Instruments Table -->
        <div class="table-header" style="margin-top: 0; ">
            DATOS DE LOS INSTRUMENTOS PARA PESAR DE FUNCIONAMIENTO NO AUTOMÁTICO
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width: 2%;">No.</th>
                    <th style="width: 10%;">Marca</th>
                    <th style="width: 10%;">Modelo</th>
                    <th style="width: 10%;">Número de serie</th>
                    <th style="width: 10%;">Modelo prototipo (DGN)</th>
                    <th style="width: 8%;">Tipo</th>
                    <th style="width: 10%;">Alcance Máximo KG</th>
                    <th style="width: 10%;">División Mínima KG</th>
                    <th style="width: 10%;">Clase de Exactitud</th>
                    <th style="width: 10%;">UIA</th>
                    <th style="width: 10%;">Holograma PROFECO</th>
                </tr>
            </thead>
            <tbody>
                {{-- @foreach($data->regimenInstruments as $instrumento) --}}
                @foreach($instruments as $instrumento)
                <tr>
                    <td>{{ ($pageIndex * 5) + $loop->iteration }}</td>
                    <td>{{ $instrumento['brand'] }}</td>
                    <td>{{ $instrumento['model'] }}</td>
                    <td>{{ $instrumento['serial_number'] }}</td>
                    <td>{{ $instrumento['model_prototype'] }}</td>
                    <td>{{ $instrumento['type_instrument'] }}</td>
                    <td>{{ $instrumento['maximum_range'] }}</td>
                    <td>{{ $instrumento['minimum_division'] }}</td>
                    <td>{{ $instrumento['accuracy_class'] }}</td>
                    <td>{{ $instrumento['uia'] }}</td>
                    <td>{{ $instrumento['hologram'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    
        <div class="small-text" style="margin-bottom: 5px;">
            Tipo de instrumento: E= Electrónico; M= Mecánico; H= Híbrido o Electromecánico
        </div>
        <div class="form-row" style="width: 100%; margin-bottom: 5px; border-bottom: none;  bloque-inferior">
            {{-- Hora y unidad de transporte --}}
            <div class="form-cell" style="width: 19%; display: inline-block; vertical-align: top; ">
                <table class="tabla-compacta" style="width: 100%; border-collapse: collapse;">
                    <tbody>
                        <tr>
                            <td colspan="2"><strong>HORA</strong></td>
                        </tr>
                        <tr>
                            <td>Inicio</td>
                            <td>{{ $data->time_start }}</td>
                        </tr>
                        <tr>
                            <td>Término</td>
                            <td>{{ $data->time_end }}</td>
                        </tr>
                    </tbody>
                </table>
                <table class="tabla-compacta" style="width: 100%; border-collapse: collapse;">
                    <tbody>
                        <tr>
                            <td><strong>Unidad de transporte</strong></td>
                        </tr>
                        <tr>
                            <td>{{ $data->transport_unit }}</td>
                        </tr>
                        <tr>
                            <td><strong>Placas</strong></td>
                        </tr>
                        <tr>
                            <td>{{ $data->placa }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            {{-- Equipo patron utilizado --}}
            <div class="form-cell" style="width: 20%; display: inline-block; vertical-align: top; ">
                <table class="tabla-compacta" style="width: 100%; border-collapse: collapse;">
                    <tbody>
                        <tr>
                            <td colspan="2"><strong>Equipo patrón utilizado</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Identificación</strong></td>
                            <td><strong>Inf. de Calibración</strong></td>
                        </tr>
                        <tr>
                            <td>&nbsp;{!! $identificado[0] ?? '' !!}</td>
                            <td>&nbsp;{!! $calibracion[0] ?? '' !!}</td>
                        </tr>
                        <tr>
                            <td>&nbsp;{!! $identificado[1] ?? '' !!}</td>
                            <td>&nbsp;{!! $calibracion[1] ?? '' !!}</td>
                        </tr>
                        <tr>
                            <td>&nbsp;{!! $identificado[2] ?? '' !!}</td>
                            <td>&nbsp;{!! $calibracion[2] ?? '' !!}</td>
                        </tr>
                        <tr>
                            <td>&nbsp;{!! $identificado[3] ?? '' !!}</td>
                            <td>&nbsp;{!! $calibracion[3] ?? '' !!}</td>
                        </tr>
                        <tr>
                            <td>&nbsp;{!! $identificado[4] ?? '' !!}</td>
                            <td>&nbsp;{!! $calibracion[4] ?? '' !!}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            {{-- Cumple norma --}}
            <div class="form-cell" style="width: 20%; display: inline-block; vertical-align: top; ">
                <table style="width: 100%; border-collapse: collapse;">
                    <tbody>
                        <tr>
                            <td colspan="2"><strong>Cumple con la norma NOM 010-SCFI-1994 instrumentos de medición para de funcionamiento no automático - Requisitos técnicos y metrológicos</strong></td>
                        </tr>
                        <tr>
                            <td style="width: 50%;">
                                <div class="checkbox {{ $data->meets_standards == '1' ? 'checked' : '' }}"><p>SI</p></div>
                            </td>
                            <td style="width: 50%;">
                                <div class="checkbox {{ $data->meets_standards == '0' ? 'checked' : '' }}"><p>NO</p></div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            {{-- Equipo periodo --}}
            <div class="form-cell" style="width: 20%; display: inline-block; vertical-align: top; ">
                <table class="tabla-compacta" style="width: 100%; border-collapse: collapse;">
                    <tbody>
                        <tr>
                            <td><strong>No. equipo</strong></td>
                            <td><strong>Periodo</strong></td>
                        </tr>
                        @foreach($instruments as $instrumento)
                            <tr>
                                <td>{{ $data->RegimenEquipos[($pageIndex * 5) + $loop->index]->numero_equipo }}</td>
                                <td>{{ $data->RegimenEquipos[($pageIndex * 5) + $loop->index]->periodo }}</td>
                            </tr>
                        @endforeach
                        <tr style="margin-top: 0; ">
                            <td style="border: none; text-align: left;" class="small-text">I=Inicial<br>P=Periódica<br>E=Extraordinaria</td>
                            <td style="border: none; text-align: left;" class="small-text">S1=1er Semestre<br>S2=2do Semestre</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            {{-- Solicitud --}}
            <div class="form-cell" style="width: 15%; display: inline-block; vertical-align: top; ">
                <table class="tabla-compacta" style="width: 100%; border-collapse: collapse;">
                    <tbody>
                        <tr>
                            <td colspan="2"><strong>Solicitud</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Folio</strong></td>
                            <td><strong>{{ $data->application }}</strong></td>
                        </tr>
                        <tr>
                            <td><strong>Fecha</strong></td>
                            <td><strong>{{ $data->application_date }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    
        <!-- Terms and Conditions -->
        <div class="terms-section" style="margin-top: 0; ">
            1.- Este dictamen es intransferible; Los datos asentados son proporcionados por el solicitante y/o su representante legal, por lo que está de acuerdo que en caso de que algún dato resulte incorrecto o falso, no se le dará trámite ni prestará el servicio de inspección, quedando sin efectos dicha solicitud. Se le presentara el servicio de inspeccion, quedando sin efecto solo el dictamen.
            2.- Únicamente se inspeccionarán los instrumentos relacionados en esta solicitud relacionada con esté dictamen, en estricto apego a las disposiciones en la Norma Oficial Mexicana NOM-010-SCFI-1994,.
            3.- Los instrumentos de medición, se inspeccionarán en el domicilio asentado en la presente dictamen.
            4.- En apego a las disposiciones contenidas en la Norma Oficial Mexicana NOM-010-SCFI-1994 y normatividad establecida por la Secretaria de Economia en la lista de instrumentos de medicion cuya inspección será obligatoria, el solicitante manifiesta sujetarse voluntariamente a dichos ordenamientos jurídicos, obligándose a permitir lo siguiente:
            Cuando el resultado de la inspección, se determine que algún(a) bascula, no satisfacen los requisitos establecidos en la Norma Oficial Mexicana NOM-010-SCFI-1994, el inspector procederá a colocar una calcomanía de INSTRUMENTO NO APTO PARA TRANSACCIONES COMERCIALES y se le entregara al cliente el "Dictamen del servicio de inspección" F-UI-35 este no podrá utilizar el equipo para fines de transacciones comerciales sino hasta que haya sido ajustado y/o reparado e inspeccionado nuevamente.
            5.- La condición del instrumento inspeccionado se pierde por las siguientes causas:
            a).-Ruptura, remoción, violación o cualquier forma de inutilización de la calcomania, aún por caso fortuito o por reparación del instrumento inspeccionado.
            b) Alteración por cualquier medio los mecanismos de medición del tiempo en el sistema, simpre y cuando produzca que el sistema para medir se desajuste.
            6.- Conforme a lo dispuesto en la Ley de Infraestructura y Calidad (LIC), TITULO SEXTO DE LA EVALUACIÓN DE LA CONFORMIDAD, Capítulo I Mecanismos y reglas para la Evaluación de la Conformidad, Art. 62 referente a: Las autoridades normalizadoras o los Organismos de Evaluación de la Conformidad podrán evaluar la conformidad a petición de la parte, para fines particulares, oficiales, de importación o de exportación. Los resultados de la Evaluación de la Conformidad se harán constar por escrito.
            Me permito solicitar a PREXI VERIFICACIONES S.A. de C.V con acreditación UVIM 219, el servicio de inspección.<br><br>
            <strong>CONFIDENCIALIDAD:</strong> La UVIM 219 se compromete a mantener la confidencialidad y a salvaguardar toda la información y documentación que le es proporcionada y/o presentada por los poseedores de los instrumentos de medición. La presente solicitud no se reproducirá sin omitir información alguna sin la aprobación del usuario y/o la unidad de inspección.<br><br>

            <strong>IMPARCIALIDAD:</strong> El cliente al realizar la firma de este documento confirma que no cuenta con alguna relación con la UVIM 219 que comprometa la imparcialidad de la actividad de inspección tales como: propiedad, la gobernabilidad, la dirección, el personal, los recursos compartidos, las finanzas, los contratos, el marketing, ni paga de comisión por ventas u otros incentivos para remisión de nuevos clientes.
        </div>
            
        <!-- Signatures -->
        <div class="signature-section">
            <div class="signature-cell">
                <div style="margin-bottom: 0;">{{ $data->inspector ?? 'Oscar Alejandro Padilla Michel'}}</div>
                <div class="signature-line">
                    <strong>Nombre y firma de inspector acreditado</strong>
                </div>
            </div>
            <div class="signature-cell">
                <div style="margin-bottom: 0;">José Esparza</div>
                <div class="signature-line">
                    <strong>Nombre y firma del personal de apoyo</strong>
                </div>
            </div>
            <div class="signature-cell">
                <div style="margin-bottom: 0;">
                    {{-- {{ $data->user_instrument ?? ''}} --}}
                    @if(!empty($data->user_instrument))
                        {{ $data->user_instrument }}
                    @else
                        &nbsp;
                    @endif
                </div>
                <div class="signature-line">
                    {{-- <div style="margin-bottom: 5px;">{{ $personal_nombre }}</div> --}}
                    <strong>Nombre y firma de aceptación del usuario del instrumento</strong>
                </div>
            </div>
        </div>
        <div style="text-align: right; margin-top: 20px;" class="footer">
            Página {{ $pageIndex + 1 }} de {{ $totalPages }}
        </div>
    </div>
     @if(!$loop->last)
        <div style="page-break-after: always;"></div>
    @endif

    @endforeach
</body>
</html>
