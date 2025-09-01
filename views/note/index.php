<?php ob_start(); ?>
<h2>Liste des notes</h2>
<a href="/innovation/public/?controller=note&action=create" class="btn btn-success mb-3">Ajouter une note</a>
<div class="table-responsive">
<table class="table table-bordered table-striped align-middle shadow-sm">
    <thead class="table-primary">
        <tr>
            <th>ID</th><th>Idée</th><th>Évaluateur</th><th>Note</th><th>Commentaire</th><th>Date</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($notes as $note): ?>
    <tr>
        <td><?= htmlspecialchars($note['id']) ?></td>
        <td><?= htmlspecialchars($note['idea_title']) ?></td>
        <td><?= htmlspecialchars($note['evaluator']) ?></td>
        <td><?= isset($note['score']) ? htmlspecialchars($note['score']) : '' ?></td>
        <td><?= htmlspecialchars($note['comment']) ?></td>
        <td><?= isset($note['created_at']) ? htmlspecialchars($note['created_at']) : '' ?></td>
        <td>
            <a href="/innovation/public/?controller=note&action=show&id=<?= $note['id'] ?>" class="btn btn-primary btn-sm">Voir</a>
            <a href="/innovation/public/?controller=note&action=edit&id=<?= $note['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
            <a href="/innovation/public/?controller=note&action=delete&id=<?= $note['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette note ?');">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/frontoffice.php'; ?>
