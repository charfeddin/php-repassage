<?php ob_start(); ?>
<h2>Détail de la note</h2>
<ul>
    <li>ID : <?= htmlspecialchars($note['id']) ?></li>
    <li>Idée : <?= htmlspecialchars($note['idea_id']) ?></li>
    <li>Évaluateur : <?= htmlspecialchars($note['evaluator_id']) ?></li>
    <li>Note : <?= isset($note['note']) ? htmlspecialchars($note['note']) : (isset($note['score']) ? htmlspecialchars($note['score']) : '-') ?></li>
    <li>Commentaire : <?= htmlspecialchars($note['comment']) ?></li>
    <li>Date : <?= isset($note['created_at']) && $note['created_at'] ? date('d/m/Y H:i', strtotime($note['created_at'])) : '-' ?></li>
</ul>
<a href="/innovation/public/?controller=note&action=index">Retour à la liste</a>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/frontoffice.php'; ?>
