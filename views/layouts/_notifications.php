<?php
require_once __DIR__ . '/../../models/Notification.php';
$unreadCount = 0;
if (isset($_SESSION['user']['id'])) {
    $unreadCount = Notification::unreadCount($_SESSION['user']['id']);
    $notifications = Notification::allForUser($_SESSION['user']['id']);
}
?>
<li class="nav-item dropdown">
    <a class="nav-link position-relative" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown">
        <i class="bi bi-bell"></i>
        <?php if ($unreadCount > 0): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                <?= $unreadCount ?>
            </span>
        <?php endif; ?>
    </a>
    <ul class="dropdown-menu dropdown-menu-end" style="min-width:300px;max-width:350px;">
        <li class="dropdown-header">Notifications</li>
        <?php if (!empty($notifications)): ?>
            <?php foreach ($notifications as $notif): ?>
                <li class="dropdown-item small<?= $notif['is_read'] ? '' : ' fw-bold' ?>">
                    <?= htmlspecialchars($notif['message']) ?><br>
                    <span class="text-muted" style="font-size:0.8em;">
                        <?= date('d/m/Y H:i', strtotime($notif['created_at'])) ?>
                    </span>
                </li>
            <?php endforeach; ?>
            <li><hr class="dropdown-divider"></li>
            <li><a href="/innovation/public/?controller=notification&action=markAllRead" class="dropdown-item text-center text-primary">Tout marquer comme lu</a></li>
        <?php else: ?>
            <li class="dropdown-item text-muted">Aucune notification</li>
        <?php endif; ?>
    </ul>
</li>
