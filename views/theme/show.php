<?php ob_start(); ?>
<h2>Détail thématique</h2>
<ul>
    <li>ID : <?= htmlspecialchars($theme['id']) ?></li>
    <li>Nom : <?= htmlspecialchars($theme['title']) ?></li>
    <li>Description : <?= htmlspecialchars($theme['description']) ?></li>
    <?php if (isset($theme['created_at'])): ?>
    <li>Date de création : <?= $theme['created_at'] ? date('d/m/Y H:i', strtotime($theme['created_at'])) : '-' ?></li>
    <?php endif; ?>
</ul>
<a href="/innovation/public/?controller=theme&action=index">Retour à la liste</a>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/backoffice.php'; ?>
