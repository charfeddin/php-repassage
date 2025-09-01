<?php
require_once __DIR__ . '/../models/Note.php';
class NoteController {
    public function index() {
        $notes = Note::all();
        require __DIR__ . '/../views/note/index.php';
    }
    public function show($id) {
        $note = Note::find($id);
        require __DIR__ . '/../views/note/show.php';
    }
    public function create() {
        require __DIR__ . '/../views/note/create.php';
    }
    public function store($data) {
        // Injecter l'ID de l'évaluateur connecté
        if (isset($_SESSION['user']['id'])) {
            $data['evaluator_id'] = $_SESSION['user']['id'];
        }
        // Renommer le champ note en score pour correspondre à la BDD
        if (isset($data['note'])) {
            $data['score'] = $data['note'];
        }
        Note::create($data);

        // Notifier l'auteur de l'idée
        require_once __DIR__ . '/../models/Idea.php';
        require_once __DIR__ . '/../models/Notification.php';
        $idea = Idea::find($data['idea_id']);
        if ($idea && isset($idea['user_id'])) {
            $message = "Votre idée a reçu une nouvelle évaluation.";
            Notification::create($idea['user_id'], $message);
        }

        $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
        header('Location: ' . $base . '/?controller=note&action=index');
        exit;
    }
    public function edit($id) {
        $note = Note::find($id);
        require __DIR__ . '/../views/note/edit.php';
    }
    public function update($id, $data) {
        Note::update($id, $data);
        $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
        header('Location: ' . $base . '/?controller=note&action=index');
        exit;
    }
    public function delete($id) {
        Note::delete($id);
        $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
        header('Location: ' . $base . '/?controller=note&action=index');
        exit;
    }
    public function byIdea($idea_id) {
        $notes = Note::byIdea($idea_id);
        require __DIR__ . '/../views/note/idea_notes.php';
    }
}
