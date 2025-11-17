
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar veiculos</h1>

    <form action="{{ route('vehicles.update', $vehicle->id) }}" method="post">
        @method("put")
        @csrf
        <input type="text" name="plate" value="{{$vehicle->plate}}">
        <input type="text" name="model" value="{{$vehicle->model}}">
        <input type="text" name="capacity" value="{{$vehicle->capacity}}">
        <input type="text" name="type" value="{{$vehicle->type}}">
        <input type="submit" value="enviar">
    </form>
</body>
</html>