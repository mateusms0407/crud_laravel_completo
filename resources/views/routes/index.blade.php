<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>rotas</h1>
    <ul>
        @foreach ($routes as $route)
            <li>nome: {{$route->name}} | cidade de origem: {{$route->origin}} | cidade de destino: {{$route->destination}} | <a href="{{ route('routes.edit' , $route->id) }}">Editar</a> | 
                <form action="{{ route('routes.destroy', $route->id) }}" method="post">
                    @method("delete") 
                    @csrf 
                    <input class="button" type="submit" value="Excluir">
                </form>
        @endforeach
    </ul>
    <a href="{{ route('routes.create') }}">criar rota</a>
    
</body>
</html>

