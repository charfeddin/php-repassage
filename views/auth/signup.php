<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - InnovationHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="/assets/css/global.css">
    <link rel="stylesheet" href="/assets/css/custom.css">
    <style>
        body {
            background: linear-gradient(120deg, #6dd5fa 0%, #3498db 100%);
            min-height: 100vh;
        }
        .signup-card {
            max-width: 420px;
            margin: 60px auto;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(44, 62, 80, 0.15);
            background: #fff;
        }
        .signup-header {
            background: var(--front-primary, #3498db);
            color: #fff;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
            padding: 2rem 1rem 1rem 1rem;
            text-align: center;
        }
        .signup-header .bi {
            font-size: 2.5rem;
        }
    </style>
</head>
<body>
    <div class="signup-card shadow">
        <div class="signup-header">
            <i class="bi bi-lightbulb"></i>
            <h2 class="mt-2 mb-0">InnovationHub</h2>
            <div class="fw-light" style="font-size:1.1rem;">Espace Collaborateur</div>
        </div>
        <div class="p-4">
            <h4 class="mb-3 text-center">Créer un compte</h4>
            <?php if (isset($error)) echo '<div class="alert alert-danger">' . htmlspecialchars($error) . '</div>'; ?>
            <form method="post" action="/innovation/public/?controller=auth&action=signup">
                <div class="mb-3">
                    <label class="form-label">Nom d'utilisateur :</label>
                    <input type="text" name="username" class="form-control" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email :</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Rôle :</label>
                    <select name="role" class="form-select" required>
                        <option value="salarie">Salarié</option>
                        <option value="evaluateur">Évaluateur</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Mot de passe :</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Confirmer le mot de passe :</label>
                    <input type="password" name="password_confirm" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
            </form>
            <div class="text-center mt-3">
                <a href="/innovation/public/?controller=auth&action=login">Déjà un compte ? Se connecter</a>
            </div>
        </div>
    </div>
    <footer class="footer-front text-white text-center py-3 mt-5">
        <span class="badge bg-light text-primary">Espace Collaborateur</span>
        <div class="mt-2">&copy; 2025 InnovationHub - Tous droits réservés</div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
