<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Movies List')</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>

<body class="container d-flex flex-column min-vh-100">

    <!-- CABECERA -->
    <header class="mt-3 mb-4 pb-3 border-bottom">
        @section('header')
            <h2>CABECERA DE LA WEB (MASTER)</h2>
            <img src="{{ asset('img/header.jpg') }}" alt="Cabecera" class="img-fluid rounded" style="max-height: 150px;">
        @show
    </header>

    <!-- CONTENIDO -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- PIE DE PÁGINA -->
    <footer class="mt-5 pt-3 pb-3 border-top text-center">
        @section('footer')
            <h4>PIE DE PÁGINA (MASTER)</h4>
            <img src="{{ asset('img/footer.jpg') }}" alt="Pie de página" class="img-fluid rounded" style="max-height: 120px;">
        @show
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>

</html>