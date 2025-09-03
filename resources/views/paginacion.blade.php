<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>Document</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
{{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous"> --}}
</head>
<body>
  {{-- usuarios --}}
  <ul>
    @foreach ($users as $user)
        <li>{{$user->name}}</li>
    @endforeach
  </ul>
  <h2>paginacion de usuarios</h2>
  {{-- método para retornar una vista de paginación --}}
  {{$users->links()}}

  {{-- publicaciones --}}
  <ul>
    @foreach ($posts as $post)
        <li>{{$post->title}}</li>
    @endforeach
  </ul>
    <h2>paginacion de posts</h2>
    {{-- método para retornar una vista de paginación --}}
  {{$posts->links()}}

  {{-- Si queremos darle un estilo personalizado a la paginación por defecto  
    de laravel, tenemos que publicar esa vista para poder tener acceso 
    con el siguiente comando : 
    php artisan vendor:publish --tag=laravel-pagination
    luego en la carpeta views de la carpeta resources se creara otra carpeta vendor  con otra carpeta llamada igual que el componente de paginacion
  --}}
</body>
</html>