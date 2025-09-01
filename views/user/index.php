<?php ob_start(); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-primary mb-0">Utilisateurs</h2>
    <a href="/innovation/public/?controller=user&action=create" class="btn btn-success rounded-pill px-4 py-2 shadow-sm">+ Ajouter</a>
</div>
<div class="card shadow-lg border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: linear-gradient(90deg,#1976d2,#42a5f5); color:#fff;">
                    <tr>
                        <th>ID</th>
                        <th>Nom d'utilisateur</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td class="fw-bold text-secondary-emphasis"><?= htmlspecialchars($user['id']) ?></td>
                    <td><?= htmlspecialchars($user['username']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                    <td><span class="badge bg-info text-dark px-3 py-2 rounded-pill text-uppercase"><?= htmlspecialchars($user['role']) ?></span></td>
                    <td>
                        <a href="/innovation/public/?controller=user&action=show&id=<?= $user['id'] ?>" class="btn btn-outline-primary btn-sm rounded-circle me-1" title="Voir"><i class="bi bi-eye"></i> Voir</a>
                        <a href="/innovation/public/?controller=user&action=edit&id=<?= $user['id'] ?>" class="btn btn-outline-warning btn-sm rounded-circle me-1" title="Modifier"><i class="bi bi-pencil"></i> Modifier</a>
                        <a href="/innovation/public/?controller=user&action=delete&id=<?= $user['id'] ?>" class="btn btn-outline-danger btn-sm rounded-circle" title="Supprimer" onclick="return confirm('Supprimer cet utilisateur ?');"><i class="bi bi-trash"></i> Supprimer</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/backoffice.php'; ?>
