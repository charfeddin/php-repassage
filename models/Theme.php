<?php
require_once 'Database.php';
class Theme {
    public $id;
    public $title;
    public $description;

    public static function all() {
        $pdo = Database::getInstance();
        $stmt = $pdo->query('SELECT * FROM themes');
        return $stmt->fetchAll();
    }

    public static function find($id) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM themes WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($data) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('INSERT INTO themes (title, description) VALUES (?, ?)');
        return $stmt->execute([
            $data['title'],
            $data['description']
        ]);
    }

    public static function update($id, $data) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('UPDATE themes SET title=?, description=? WHERE id=?');
        return $stmt->execute([
            $data['title'],
            $data['description'],
            $id
        ]);
    }

    public static function delete($id) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM themes WHERE id=?');
        return $stmt->execute([$id]);
    }
}
