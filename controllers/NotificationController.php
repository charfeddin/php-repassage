<?php
require_once __DIR__ . '/../models/Notification.php';

class NotificationController {
    public function markAllRead() {
        if (!isset($_SESSION['user']['id'])) {
            header('Location: /innovation/public/?controller=auth&action=login');
            exit;
        }
        Notification::markAllRead($_SESSION['user']['id']);
        header('Location: ' . $_SERVER['HTTP_REFERER']);
        exit;
    }
}
