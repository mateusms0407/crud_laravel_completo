<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>veiculos</h1>
    <ul>
        @foreach ($vehicles as $vehicle)
            <li>placa: {{$vehicle->plate}} | modelo: {{$vehicle->model}} | capacidade: {{$vehicle->capacity}} | tipo: {{$vehicle->type}} | <a href="{{ route('vehicles.edit' , $vehicle->id) }}">Editar</a> | 
                <form action="{{ route('vehicles.destroy', $vehicle->id) }}" method="post">
                    @method("delete") 
                    @csrf 
                    <input class="button" type="submit" value="Excluir">
                </form>
        @endforeach
    </ul>
    <a href="{{ route('vehicles.create') }}">criar veiculo</a>
    
</body>
</html>
