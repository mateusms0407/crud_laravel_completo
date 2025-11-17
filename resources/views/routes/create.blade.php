<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Criar rotas</h1>

    <form action="{{ route('routes.store') }}" method="post">
        @csrf
        <label for="">nome</label>
        <input type="text" name="name">
        <label for="">cidade de origem</label>
        <input type="text" name="origin">
        <label for="">cidade de destino</label>
        <input type="text" name="destination">
        <input type="submit" value="enviar">
    </form>
</body>
</html>