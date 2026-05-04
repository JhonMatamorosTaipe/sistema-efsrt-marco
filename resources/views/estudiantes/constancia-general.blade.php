<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Constancia General</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 45px; font-size: 11.5pt; line-height: 1.6; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo-container { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .title { font-size: 15pt; font-weight: bold; margin: 25px 0 15px; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin: 25px 0; }
        th, td { border: 1px solid #000; padding: 8px 10px; text-align: center; }
        th { background-color: #1e3a8a; color: white; }
        .footer { margin-top: 60px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo-container">
            <div> <!-- Logo izquierda -->
                <img src="https://es.wikipedia.org/wiki/Archivo:Logo_del_Ministerio_de_Educaci%C3%B3n_del_Per%C3%BA_-_MINEDU.png" width="80" alt="Minedu">
            </div>
            <div class="logo"> <!-- Logo derecho -->
                <strong>{{ asset('images/logo.png') }}</strong>
            </div>
        </div>

        <p><strong>INSTITUTO DE EDUCACIÓN SUPERIOR TECNOLÓGICO PÚBLICO</strong></p>
        <h4>MARCO</h4>
        <p>"AÑO DE LA ESPERANZA Y EL FORTALECIMIENTO DE LA DEMOCRACIA"</p>
    </div>

    <p>EL QUE SUSCRIBE; JEFE DEL PROGRAMA DE ESTUDIOS ARQUITECTURA DE PLATAFORMAS Y SERVICIOS DE TECNOLOGÍAS DE LA INFORMACIÓN DEL INSTITUTO DE EDUCACIÓN SUPERIOR TECNOLÓGICO PUBLICO MARCO, PROVINCIA DE JAUJA, OTORGA LA PRESENTE.</p>

    <h2 class="title">CONSTANCIA DE EXPERIENCIAS FORMATIVAS EN SITUACIONES REALES DE TRABAJO</h2>

    <p>Que, don(ña) <strong>{{ $estudiante->nombres }} {{ $estudiante->apellidos }}</strong>, ex alumno(a) del programa de estudios Arquitectura de Plataformas y Servicios de Tecnologías de Información quine ha realizado sus practicas de experiencias formativas en situaciones reales de trabajo tal como sigue:</p>

    <table>
        <thead>
            <tr>
                <th>MÓDULOS</th>
                <th>INSTITUCIÓN</th>
                <th>PERIODO</th>
                <th>PROMEDIO</th>
                <th>CONDICIÓN</th>
                <th>HORAS</th>
            </tr>
        </thead>
        <tbody>
            @foreach($estudiante->practicas as $practica)
            <tr>
                <td>{{ $practica->modulos->pluck('nombre')->join(', ') }}</td>
                <td>{{ $practica->empresa->razon_social }}</td>
                <td>{{ $practica->fecha_inicio }} al {{ $practica->fecha_fin }}</td>
                <td>{{ $practica->nota_final ?? '—' }}</td>
                <td>{{ strtoupper($practica->condicion) }}</td>
                <td>{{ $practica->horas_realizadas }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="font-weight: bold; background-color: #f0f0f0;">
                <td colspan="3">PROMEDIO GENERAL</td>
                <td>{{ number_format($estudiante->practicas->avg('nota_final'), 2) }}</td>
                <td>APROBADO</td>
                <td>{{ $estudiante->practicas->sum('horas_realizadas') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Se expide la presente a solicitud de la parte interesada para los fines que estime conveniente.</p>
        <p><strong>Marco, {{ now()->format('d \d\e F \d\e Y') }}</strong></p>
    </div>
</body>
</html>