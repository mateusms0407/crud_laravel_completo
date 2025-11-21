
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Editar encomendas</h1>

    <form action="{{ route('packages.update', $package->id) }}" method="post">
        @method("put")
        @csrf
        <label for="">Nome</label>
        <input type="text" name="name" value="{{$package->name}}">
        <label for="">Descrição</label>
        <input type="text" name="description" value="{{$package->description}}">
        <input type="submit" value="enviar">
    </form>
</body>
</html>
