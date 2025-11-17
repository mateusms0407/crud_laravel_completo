<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Criar veiculos</h1>

    <form action="{{ route('vehicles.store') }}" method="post">
        @csrf
        <label for="">placa</label>
        <input type="text" name="plate">
        <label for="">modelo</label>
        <input type="text" name="model">
        <label for="">capacidade</label>
        <input type="text" name="capacity">
        <label for="">tipo</label>
        <input type="text" name="type">
        <input type="submit" value="enviar">
    </form>
</body>
</html>