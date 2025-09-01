<?php
require_once __DIR__ . '/../models/Theme.php';
class ThemeController {
    public function index() {
        $themes = Theme::all();
        require __DIR__ . '/../views/theme/index.php';
    }
    public function show($id) {
        $theme = Theme::find($id);
        require __DIR__ . '/../views/theme/show.php';
    }
    public function create() {
        require __DIR__ . '/../views/theme/create.php';
    }
    public function store($data) {
        Theme::create($data);
        $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
        header('Location: ' . $base . '/?controller=theme&action=index');
        exit;
    }
    public function edit($id) {
        $theme = Theme::find($id);
        require __DIR__ . '/../views/theme/edit.php';
    }
    public function update($id, $data) {
        Theme::update($id, $data);
        $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
        header('Location: ' . $base . '/?controller=theme&action=index');
        exit;
    }
    public function delete($id) {
        Theme::delete($id);
        $base = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']);
        header('Location: ' . $base . '/?controller=theme&action=index');
        exit;
    }
}
