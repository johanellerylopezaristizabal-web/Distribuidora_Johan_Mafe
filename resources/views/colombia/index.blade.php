<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departamentos de Colombia</title>
</head>
<body>

    <h1>Distribuidora Johan Mafe</h1>

    <h2>Departamentos de Colombia</h2>

    @if($departamentos)
        <ul>
            @foreach($departamentos as $departamento)
                <li>{{ $departamento['name'] }}</li>
            @endforeach
        </ul>
    @else
        <p>
            No pudimos consultar el servicio.
            Intenta más tarde.
        </p>
    @endif

</body>
</html>