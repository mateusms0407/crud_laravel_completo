<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .button{
            all: unset; 
            cursor: pointer; 
            display: inline-block; 
        }
    </style>
</head>
<body>
    <h1>Encomendas</h1>
    <ul>
        @foreach ($packages as $package)
            <li>{{$package->name}} | <a href="{{ route('packages.edit' , $package->id) }}">Editar</a> | <form action="{{ route('packages.destroy', $package->id) }}" method="post">@method("delete") @csrf <input class="button" type="submit" value="Excluir"></form></li>
        @endforeach
    </ul>
    <a href="{{ route('packages.create') }}">criar encomenda</a>
    
</body>
</html>