<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>École La Plume</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .navbar-brand img {
            width: 40px;
        }

        .nav-link.active {
            font-weight: bold;
            text-decoration: underline;
        }

        .hero-banner {
            position: relative;
            width: 100%;
            height: 350px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-banner img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 1;
        }

        .hero-banner::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.3);
            z-index: 2;
        }

        .hero-banner .hero-text {
            position: relative;
            z-index: 3;
            color: white;
            font-size: 3rem;
            font-weight: 700;
            text-align: center;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.8);
            letter-spacing: 1px;
        }

        .hero-banner .hero-text {
            position: absolute;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 2rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.6);
            white-space: nowrap;
        }

        footer {
            background-color: #f8f9fa;
            padding: 20px 0;
            margin-top: 40px;
            font-size: 0.9rem;
        }

        footer a {
            text-decoration: none;
            color: #333;
            display: block;
        }

        footer a:hover {
            text-decoration: underline;
        }

        footer .copyright {
            text-align: center;
            margin-top: 10px;
            color: #666;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="{{ route('accueil') }}">
                <img src="https://img.icons8.com/color/48/000000/school.png" alt="Logo École">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('accueil') ? 'active' : '' }}"
                            href="{{ route('accueil') }}">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('presentation') ? 'active' : '' }}"
                            href="{{ route('presentation') }}">Présentation</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('resultats') ? 'active' : '' }}"
                            href="{{ route('resultats') }}">Résultat</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                            href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>
                <form class="d-flex" action="{{ route('resultats') }}" method="GET">
                    <input class="form-control me-2" type="search" name="nom" placeholder="Search"
                        value="{{ request('nom') }}">
                    <button class="btn btn-outline-danger" type="submit">Rechercher</button>
                </form>
            </div>
        </div>
    </nav>

    @hasSection('hero')
        <div class="hero-banner">
            <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?w=1200&q=80" alt="Bannière école">
            <div class="hero-text">Le chemin vers l'excellence</div>
        </div>
    @endif

    <main class="container my-4">
        @yield('content')
    </main>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-3 offset-md-2">
                    <a href="{{ route('accueil') }}">Accueil</a>
                    <a href="{{ route('presentation') }}">Présentation</a>
                    <a href="{{ route('contact') }}">Contact</a>
                </div>
                <div class="col-md-5">
                    <p class="mb-1">Téléphone : 0650775444</p>
                    <p class="mb-0">Adresse: Rue mohammed 6, Hay Molay Rachosd, Casablanca</p>
                </div>
            </div>
            <p class="copyright">© copyright 2023</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
