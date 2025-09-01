<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Liste des idées</h2>
    <a href="/innovation/public/?controller=idea&action=create" class="btn btn-success">Proposer une idée</a>
</div>
<div class="table-responsive">
<table class="table table-bordered table-striped align-middle shadow-sm">
    <thead class="table-primary">
        <tr>
            <th>ID</th><th>Titre</th><th>Thématique</th><th>Auteur</th><th>Date</th><th>Note moyenne</th><th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($ideas as $idea): ?>
    <tr>
        <td><?= htmlspecialchars($idea['id']) ?></td>
        <td><?= htmlspecialchars($idea['title']) ?></td>
        <td><?= htmlspecialchars($idea['theme_name']) ?></td>
        <td><?= htmlspecialchars($idea['username']) ?></td>
    <td><?= isset($idea['created_at']) && $idea['created_at'] ? date('d/m/Y H:i', strtotime($idea['created_at'])) : '-' ?></td>
        <td>
            <?php
            require_once __DIR__ . '/../../models/Note.php';
            $notes = Note::byIdea($idea['id']);
            if (count($notes) > 0) {
                $sum = 0;
                $count = 0;
                foreach ($notes as $note) {
                    if (isset($note['score'])) {
                        $sum += $note['score'];
                        $count++;
                    }
                }
                echo $count > 0 ? '<span class="badge bg-info text-dark">' . round($sum / $count, 2) . '</span>' : '-';
            } else {
                echo '-';
            }
            ?>
        </td>
        <td>
            <a href="/innovation/public/?controller=idea&action=show&id=<?= $idea['id'] ?>" class="btn btn-primary btn-sm">Voir</a>
            <a href="/innovation/public/?controller=idea&action=edit&id=<?= $idea['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
            <a href="/innovation/public/?controller=idea&action=delete&id=<?= $idea['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette idée ?');">Supprimer</a>
            <?php if (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'evaluateur') :
                $alreadyNoted = false;
                foreach ($notes as $note) {
                    if ($note['evaluator_id'] == $_SESSION['user']['id']) {
                        $alreadyNoted = true;
                        break;
                    }
                }
                if (!$alreadyNoted) : ?>
                    <a href="/innovation/public/?controller=note&action=create&idea_id=<?= $idea['id'] ?>" class="btn btn-success btn-sm">Évaluer</a>
                <?php else : ?>
                    <span class="badge bg-secondary">Déjà évaluée</span>
                <?php endif;
            endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/frontoffice.php'; ?>
