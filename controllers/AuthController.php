
<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    public function loginForm() {
        require __DIR__ . '/../views/auth/login.php';
    }

    public function signupForm() {
        require __DIR__ . '/../views/auth/signup.php';
    }

    public function signup($data) {
        $username = trim($data['username'] ?? '');
        $email = trim($data['email'] ?? '');
        $role = $data['role'] ?? '';
        $password = $data['password'] ?? '';
        $password_confirm = $data['password_confirm'] ?? '';

        // Validation simple
        if (!$username || !$email || !$password || !$password_confirm || !$role) {
            $error = "Tous les champs sont obligatoires.";
            require __DIR__ . '/../views/auth/signup.php';
            return;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Email invalide.";
            require __DIR__ . '/../views/auth/signup.php';
            return;
        }
        if ($password !== $password_confirm) {
            $error = "Les mots de passe ne correspondent pas.";
            require __DIR__ . '/../views/auth/signup.php';
            return;
        }
        // Empêcher la création d'un compte admin
        if ($role === 'admin') {
            $error = "Vous ne pouvez pas choisir le rôle administrateur.";
            require __DIR__ . '/../views/auth/signup.php';
            return;
        }
        // Vérifier si l'utilisateur existe déjà
        if (User::findByUsername($username)) {
            $error = "Ce nom d'utilisateur existe déjà.";
            require __DIR__ . '/../views/auth/signup.php';
            return;
        }
        if (User::findByEmail($email)) {
            $error = "Cet email est déjà utilisé.";
            require __DIR__ . '/../views/auth/signup.php';
            return;
        }
        // Créer l'utilisateur
        $user = User::create($username, $email, $password, $role);
        if ($user) {
            $_SESSION['user'] = $user;
            $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
            header('Location: ' . $base . '/?controller=idea&action=index');
            exit;
        } else {
            $error = "Erreur lors de la création du compte.";
            require __DIR__ . '/../views/auth/signup.php';
        }
    }

    public function login($data) {
        $user = User::authenticate($data['username'], $data['password']);
        if ($user) {
            $_SESSION['user'] = $user;
            $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
            if ($user['role'] === 'admin') {
                header('Location: ' . $base . '/?controller=user&action=index');
            } else {
                header('Location: ' . $base . '/?controller=idea&action=index');
            }
            exit;
        } else {
            $error = 'Identifiants invalides';
            require __DIR__ . '/../views/auth/login.php';
        }
    }
    public function logout() {
        session_destroy();
        $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
        header('Location: ' . $base . '/?controller=auth&action=loginForm');
        exit;
    }
    public static function requireRole($role) {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== $role) {
            $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
            header('Location: ' . $base . '/?controller=auth&action=loginForm');
            exit;
        }
    }
    public static function requireAnyRole($roles) {
        if (!isset($_SESSION['user']) || !in_array($_SESSION['user']['role'], $roles)) {
            $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
            header('Location: ' . $base . '/?controller=auth&action=loginForm');
            exit;
        }
    }
}
