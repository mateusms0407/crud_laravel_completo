<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>motoristas</h1>
    <ul>
        @foreach ($drivers as $driver)
            <li>nome: {{$driver->name}} | cidade de origem: {{$driver->CNH}} | <a href="{{ driver('drivers.edit' , $driver->id) }}">Editar</a> | 
                <form action="{{ driver('routes.destroy', $driver->id) }}" method="post">
                    @method("delete") 
                    @csrf 
                    <input class="button" type="submit" value="Excluir">
                </form>
        @endforeach
    </ul>
    <a href="{{ route('drivers.create') }}">criar motorista</a>
    
</body>
</html>