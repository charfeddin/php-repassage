<?php ob_start(); ?>
<h2>Liste des thématiques</h2>
<a href="/innovation/public/?controller=theme&action=create" class="btn btn-success mb-3">Ajouter une thématique</a>
<div class="table-responsive">
<table class="table table-bordered table-striped align-middle shadow-sm">
    <thead class="table-primary">
        <tr>
            <th>ID</th><th>Titre</th><th>Description</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($themes as $theme): ?>
    <tr>
        <td><?= htmlspecialchars($theme['id']) ?></td>
        <td><?= htmlspecialchars($theme['title']) ?></td>
        <td><?= htmlspecialchars($theme['description']) ?></td>
        <td>
            <a href="/innovation/public/?controller=theme&action=show&id=<?= $theme['id'] ?>" class="btn btn-primary btn-sm">Voir</a>
            <a href="/innovation/public/?controller=theme&action=edit&id=<?= $theme['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
            <a href="/innovation/public/?controller=theme&action=delete&id=<?= $theme['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette thématique ?');">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/backoffice.php'; ?>
