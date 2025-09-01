<?php
require_once 'Database.php';
class Idea {
    public $id;
    public $title;
    public $description;
    public $user_id;
    public $theme_id;
    public $created_at;
    // public $status;

    public static function all() {
        $pdo = Database::getInstance();
        $stmt = $pdo->query('SELECT ideas.*, users.username, themes.title as theme_name FROM ideas JOIN users ON ideas.user_id = users.id JOIN themes ON ideas.theme_id = themes.id');
        return $stmt->fetchAll();
    }

    public static function find($id) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM ideas WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($data) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('INSERT INTO ideas (title, description, user_id, theme_id) VALUES (?, ?, ?, ?)');
        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['user_id'],
            $data['theme_id']
        ]);
    }

    public static function update($id, $data) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('UPDATE ideas SET title=?, description=?, theme_id=? WHERE id=?');
        return $stmt->execute([
            $data['title'],
            $data['description'],
            $data['theme_id'],
            $id
        ]);
    }

    public static function delete($id) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM ideas WHERE id=?');
        return $stmt->execute([$id]);
    }

    public static function byUser($user_id) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM ideas WHERE user_id=?');
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }
}
