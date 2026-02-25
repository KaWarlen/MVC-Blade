<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Mini Sistema</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        nav ul { list-style: none; padding: 0; }
        nav ul li { display: inline; margin-right: 15px; }
    </style>
</head>
<body>
    
    @include('partials.menu')

    <div class="conteudo">
        @yield('content')
    </div>

</body>
</html>