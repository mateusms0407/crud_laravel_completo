<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Criar motorista</h1>

    <form action="{{ route('drivers.store') }}" method="post">
        @csrf
        <label for="">nome</label>
        <input type="text" name="name">
        <label for="">cnh</label>
        <input type="text" name="CNH">
        <input type="submit" value="enviar">
    </form>
</body>
</html>