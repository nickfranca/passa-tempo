<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Instituto Indoor')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <style>
        /* Color palette */
        :root {
            --primary-color: #DF2222;   /* Red main */
            --secondary-color: #B92C2C; /* Darker red */
            --accent-color: #630D0D;    /* Very dark red */
            --dark-bg: #3B0C0C;         /* Dark background */
            --white: #FFFFFF;
        }

        body {
            font-family: 'Arial', sans-serif;
            color: var(--dark-bg);
            background-color: var(--white);
        }

        a {
            color: var(--primary-color);
        }

        a:hover {
            color: var(--secondary-color);
            text-decoration: none;
        }

        /* Navbar customization */
        .navbar {
            background-color: var(--white);
        }
        .navbar-nav .nav-link {
            color: var(--primary-color);
            font-weight: 500;
            margin-right: 1rem;
        }
        .navbar-nav .nav-link:hover {
            color: var(--secondary-color);
        }

        /* Footer */
        footer {
            background-color: var(--accent-color);
            color: var(--white);
            padding: 2rem 0;
        }
        footer a {
            color: var(--white);
        }
        footer a:hover {
            color: var(--primary-color);
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Instituto Indoor</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Serviços</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Equipe</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contato</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-5">
        <div class="container text-center">
            <p>© {{ date('Y') }} Instituto Indoor - Palmas, TO</p>
            <p>
                <a href="https://www.instagram.com/instituto.indoor/">Instagram</a> | 
                <a href="https://www.facebook.com/instituto.indoor">Facebook</a> |
                <a href="mailto:instituto.indoor@gmail.com.br">Email</a>
            </p>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
