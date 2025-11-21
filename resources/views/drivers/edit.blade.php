<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar motorista</h1>

    <form action="{{ route('drivers.update', $driver->id) }}" method="post">
        @method("put")
        @csrf
        <label for="">nome</label>
        <input type="text" name="name" value="{{$driver->name}}">
        <label for="">cnh</label>
        <input type="text" name="CNH" value="{{$driver->CNH}}">
        <input type="submit" value="enviar">
    </form>
</body>
</html>