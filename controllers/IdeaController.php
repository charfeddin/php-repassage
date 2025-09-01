<?php
require_once __DIR__ . '/../models/Idea.php';
class IdeaController {
    public function index() {
        $ideas = Idea::all();
        require __DIR__ . '/../views/idea/index.php';
    }
    public function show($id) {
        $idea = Idea::find($id);
        require __DIR__ . '/../views/idea/show.php';
    }
    public function create() {
        require __DIR__ . '/../views/idea/create.php';
    }
    public function store($data) {
        if (isset($_SESSION['user']['id'])) {
            $data['user_id'] = $_SESSION['user']['id'];
        }
        Idea::create($data);
        $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
        header('Location: ' . $base . '/?controller=idea&action=index');
        exit;
    }
    public function edit($id) {
        $idea = Idea::find($id);
        require __DIR__ . '/../views/idea/edit.php';
    }
    public function update($id, $data) {
        Idea::update($id, $data);
        $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
        header('Location: ' . $base . '/?controller=idea&action=index');
        exit;
    }
    public function delete($id) {
        Idea::delete($id);
        $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
        header('Location: ' . $base . '/?controller=idea&action=index');
        exit;
    }
    public function byUser($user_id) {
        $ideas = Idea::byUser($user_id);
        require __DIR__ . '/../views/idea/user_ideas.php';
    }
}
