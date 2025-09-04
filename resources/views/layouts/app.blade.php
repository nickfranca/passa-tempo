<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Instituto Indoor')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --indoor-blue-light: #a8e4f2;
            --indoor-blue: #5fbfe2;
            --indoor-blue-dark: #1a6f91;
            --indoor-dark: #0D1117;
            --indoor-light: #f5fafd;
        }

        body {
            Font-family: Consolas, monaco, monospace;
            background-color: var(--indoor-light);
            font-family: "Segoe UI", Roboto, sans-serif;
            scroll-behavior: smooth;
        }

        .navbar {
            height: 9%;
            background-color: rgba(200, 197, 197, 0.2); 
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px); 
        }
        .navbar-brand, .nav-link {
            font-size: 20px;
            color: #2c2c2c; 
        }

        .hero {
            background: linear-gradient(135deg, var(--indoor-blue-dark), var(--indoor-blue));
            color: #fff;
            padding: 15rem 1rem;
            text-align: center;
        }

        .contato{
            
        }

        section {
            padding: 5rem 0;
        }

        footer {
            background: linear-gradient(90deg, var(--indoor-blue-dark), var(--indoor-blue));
            color: #fff;
            padding: 1.5rem 0;
            margin-top: 2rem;
            text-align: center;
        }

        .btn-indoor {
            background-color: var(--indoor-blue-dark);
            color: #fff;
            border: none;
        }
        .btn-indoor:hover {
            background-color: var(--indoor-blue);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand " href="#hero" style="font-size: 28px;">Instituto Indoor</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#sobre">Sobre</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tratamentos">Tratamentos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contato">Contato</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main style="margin-top:4%">
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Instituto Indoor. Todos os direitos reservados.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
