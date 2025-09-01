<?php
require_once __DIR__ . '/../models/User.php';
class UserController {
    public function index() {
        $users = User::all();
        require __DIR__ . '/../views/user/index.php';
    }
    public function show($id) {
        $user = User::find($id);
        require __DIR__ . '/../views/user/show.php';
    }
    public function create() {
        require __DIR__ . '/../views/user/create.php';
    }
    public function store($data) {
    User::create($data);
    header('Location: /innovation/public/?controller=user&action=index');
    exit;
    }
    public function edit($id) {
        $user = User::find($id);
        require __DIR__ . '/../views/user/edit.php';
    }
    public function update($id, $data) {
    User::update($id, $data);
    header('Location: /innovation/public/?controller=user&action=index');
    exit;
    }
    public function delete($id) {
    User::delete($id);
    header('Location: /innovation/public/?controller=user&action=index');
    exit;
    }
}
