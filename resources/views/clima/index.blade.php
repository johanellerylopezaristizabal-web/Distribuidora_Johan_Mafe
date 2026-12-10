<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Clima - Distribuidora Johan Mafe</title>
</head>
<body>

    <h1>Distribuidora Johan Mafe</h1>
    <h2>Clima actual de Bogotá</h2>

    @if($datos)
        <p>Temperatura: {{ $datos['temperature'] }} °C</p>
        <p>Velocidad del viento: {{ $datos['windspeed'] }}</p>
    @else
        <p>No pudimos consultar el servicio. Intenta más tarde.</p>
    @endif

</body>
</html>