<?php ob_start(); ?>
<h2>Détail utilisateur</h2>
<ul>
    <li>ID : <?= htmlspecialchars($user['id']) ?></li>
    <li>Nom d'utilisateur : <?= htmlspecialchars($user['username']) ?></li>
    <li>Email : <?= htmlspecialchars($user['email']) ?></li>
    <li>Rôle : <?= htmlspecialchars($user['role']) ?></li>
    <?php if (isset($user['created_at'])): ?>
    <li>Date de création : <?= $user['created_at'] ? date('d/m/Y H:i', strtotime($user['created_at'])) : '-' ?></li>
    <?php endif; ?>
</ul>
<a href="/innovation/public/?controller=user&action=index">Retour à la liste</a>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/backoffice.php'; ?>
