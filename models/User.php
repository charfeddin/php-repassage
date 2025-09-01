<?php
require_once 'Database.php';
class User {
    public $id;
    public $username;
    public $password;
    public $role;
    public $email;

    public static function all() {
        $pdo = Database::getInstance();
        $stmt = $pdo->query('SELECT * FROM users');
        return $stmt->fetchAll();
    }

    public static function find($id) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($username, $email, $password, $role = 'user') {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('INSERT INTO users (username, password, role, email) VALUES (?, ?, ?, ?)');
        $ok = $stmt->execute([
            $username,
            password_hash($password, PASSWORD_DEFAULT),
            $role,
            $email
        ]);
        if ($ok) {
            $id = $pdo->lastInsertId();
            return self::find($id);
        }
        return false;
    }

    public static function findByUsername($username) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
        $stmt->execute([$username]);
        return $stmt->fetch();
    }

    public static function findByEmail($email) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public static function update($id, $data) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('UPDATE users SET username=?, role=?, email=? WHERE id=?');
        return $stmt->execute([
            $data['username'],
            $data['role'],
            $data['email'],
            $id
        ]);
    }

    public static function delete($id) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM users WHERE id=?');
        return $stmt->execute([$id]);
    }

    public static function authenticate($username, $password) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM users WHERE username=?');
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user) {
            // Si le mot de passe stocké est hashé, utiliser password_verify
            if (password_verify($password, $user['password']) || $password === $user['password']) {
                return $user;
            }
        }
        return false;
    }
}
