<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amaniax Cafe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg" style="background-color: #F7C8E0;">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Amaniax Cafe</a>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>
    <style>

    body {
        background-color: #F7C8E0;
    }

    .navbar {
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }

    .navbar-brand {
        font-weight: 700;
        color: #5D4037;
    }

    .navbar a.nav-link {
        color: #5D4037;
        font-weight: 500;
        transition: color 0.3s ease;
    }

    .navbar a.nav-link:hover {
        color: #E75480;
    }
    </style>
</body>
</html>
