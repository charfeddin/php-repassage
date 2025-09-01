
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InnovationHub - BackOffice</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/global.css">
    <link rel="stylesheet" href="/assets/css/custom.css">
</head>
<body>
    <!-- Navigation principale -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/innovation/public/?controller=idea&action=index">
                <i class="bi bi-lightbulb"></i> InnovationHub
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="/innovation/public/?controller=idea&action=index">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/innovation/public/?controller=idea&action=index">Idées</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/innovation/public/?controller=theme&action=index">Thématiques</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> Administrateur
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="/innovation/public/?controller=user&action=index">Utilisateurs</a></li>
                            <li><a class="dropdown-item" href="/innovation/public/?controller=auth&action=logout">Déconnexion</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar (Back Office) -->
            <div class="col-md-2 d-none d-md-block sidebar p-0">
                <div class="p-3">
                    <h6 class="text-uppercase text-muted mb-3" style="font-size: 0.8rem;">Tableau de bord</h6>
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="/innovation/public/?controller=idea&action=index">
                            <i class="bi bi-speedometer2"></i> Vue d'ensemble
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/innovation/public/?controller=user&action=index">
                            <i class="bi bi-people"></i> Utilisateurs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/innovation/public/?controller=idea&action=index">
                            <i class="bi bi-lightbulb"></i> Idées
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/innovation/public/?controller=theme&action=index">
                            <i class="bi bi-collection"></i> Thématiques
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Contenu principal -->
            <main class="col-md-10 ms-sm-auto px-4 py-4">
                <?php if (isset($content)) echo $content; ?>
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>InnovationHub</h5>
                    <p>Plateforme de gestion d'idées et d'innovation pour entreprises.</p>
                </div>
                <div class="col-md-3">
                    <h5>Liens</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white">À propos</a></li>
                        <li><a href="#" class="text-white">Contact</a></li>
                        <li><a href="#" class="text-white">Mentions légales</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Connectez-vous</h5>
                    <div class="d-flex">
                        <a href="#" class="text-white me-3"><i class="bi bi-facebook" style="font-size: 1.5rem;"></i></a>
                        <a href="#" class="text-white me-3"><i class="bi bi-twitter" style="font-size: 1.5rem;"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-linkedin" style="font-size: 1.5rem;"></i></a>
                    </div>
                </div>
            </div>
            <hr>
            <div class="text-center">
                <p class="mb-0">&copy; 2025 InnovationHub - Tous droits réservés</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
