<?php ob_start(); ?>
<h2>Détail de l'idée</h2>
<ul>
    <li>ID : <?= htmlspecialchars($idea['id']) ?></li>
    <li>Titre : <?= htmlspecialchars($idea['title']) ?></li>
    <li>Description : <?= htmlspecialchars($idea['description']) ?></li>
    <li>Thématique : <?= htmlspecialchars($idea['theme_id']) ?></li>
    <li>Auteur : <?= htmlspecialchars($idea['user_id']) ?></li>
    <!-- Status supprimé car non présent dans la table -->
    <li>Date : <?= isset($idea['created_at']) && $idea['created_at'] ? date('d/m/Y H:i', strtotime($idea['created_at'])) : '-' ?></li>
</ul>
<a href="/innovation/public/?controller=idea&action=index">Retour à la liste</a>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/frontoffice.php'; ?>
