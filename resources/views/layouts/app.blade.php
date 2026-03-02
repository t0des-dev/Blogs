<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css">
    <title> @yield('title') </title>

</head>
<body class="bg-light">
    <div class="container mt-4">
        <nav class="mb-3">
        <a class="btn btn-primary" href="/">home</a>
        <a class="btn btn-success" href="/about">about</a>
        <a href="/contact">Contact</a>
    </nav>
    <div class="card p-4 shadow-sm">
        @yield('content')
    </div>
    

    
    <footer class="text-center mt-4 text-muted">
         © {{ date('Y') }} - Tous droits réservés
    </footer>

    </div>
    
</body>
</html>