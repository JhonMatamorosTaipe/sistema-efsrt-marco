<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Constancia de Prácticas</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; font-size: 11pt; line-height: 1.5; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { font-size: 18pt; font-weight: bold; color: #1e40af; }
        .title { font-size: 16pt; font-weight: bold; margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; }
        .footer { margin-top: 50px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <p><strong>INSTITUTO DE EDUCACIÓN SUPERIOR TECNOLÓGICO PÚBLICO MARCO</strong></p>
        <p>Programa de Estudios de Arquitectura de Plataformas y Servicios de Tecnologías de la Información</p>
    </div>

    <p>EL QUE SUSCRIBE: JEFE DEL PROGRAMA DE ESTUDIOS...</p>

    <h2 class="title">CONSTANCIA DE EXPERIENCIAS FORMATIVAS EN SITUACIONES REALES DE TRABAJO</h2>

    <p>Que, don(ña) <strong>{{ $practica->estudiante->nombres }} {{ $practica->estudiante->apellidos }}</strong>, alumno(a) del programa de estudios...</p>

    <p>ha realizado sus prácticas de experiencias formativas en situaciones reales de trabajo tal como sigue:</p>

    <table>
        <thead>
            <tr>
                <th>MÓDULOS</th>
                <th>INSTITUCIÓN</th>
                <th>PERIODO DE EJECUCIÓN</th>
                <th>PROMEDIO</th>
                <th>CONDICIÓN</th>
                <th>HORAS</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $practica->modulos->pluck('nombre')->join(', ') }}</td>
                <td>{{ $practica->empresa->razon_social }}</td>
                <td>{{ $practica->fecha_inicio }} al {{ $practica->fecha_fin }}</td>
                <td>{{ $practica->nota_final }}</td>
                <td>{{ ucfirst($practica->condicion) }}</td>
                <td>{{ $practica->horas_realizadas }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>Marzo, {{ now()->format('d \d\e F \d\e Y') }}</p>
        <p>Se expide la presente a solicitud de la parte interesada...</p>
    </div>
</body>
</html>