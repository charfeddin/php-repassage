<?php
require_once 'Database.php';
class Note {
    public $id;
    public $idea_id;
    public $evaluator_id;
    public $score;
    public $comment;

    public static function all() {
        $pdo = Database::getInstance();
        $stmt = $pdo->query('SELECT evaluations.*, users.username as evaluator, ideas.title as idea_title FROM evaluations JOIN users ON evaluations.evaluator_id = users.id JOIN ideas ON evaluations.idea_id = ideas.id');
        return $stmt->fetchAll();
    }

    public static function find($id) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM evaluations WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($data) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('INSERT INTO evaluations (idea_id, evaluator_id, score, comment) VALUES (?, ?, ?, ?)');
        return $stmt->execute([
            $data['idea_id'],
            $data['evaluator_id'],
            $data['score'],
            $data['comment']
        ]);
    }

    public static function update($id, $data) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('UPDATE evaluations SET score=?, comment=? WHERE id=?');
        return $stmt->execute([
            $data['score'],
            $data['comment'],
            $id
        ]);
    }

    public static function delete($id) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('DELETE FROM evaluations WHERE id=?');
        return $stmt->execute([$id]);
    }

    public static function byIdea($idea_id) {
        $pdo = Database::getInstance();
        $stmt = $pdo->prepare('SELECT * FROM evaluations WHERE idea_id=?');
        $stmt->execute([$idea_id]);
        return $stmt->fetchAll();
    }
}
