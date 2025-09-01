<?php ob_start(); ?>
<h2>Modifier un utilisateur</h2>
<form method="post" action="/innovation/public/?controller=user&action=update&id=<?= $user['id'] ?>" class="border p-4 bg-white rounded shadow-sm mt-3" style="max-width:500px" onsubmit="return validateUserForm();">
    <div class="mb-3">
        <label class="form-label">Nom d'utilisateur :</label>
        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($user['username']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email :</label>
        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Rôle :</label>
        <select name="role" class="form-select" required>
            <option value="admin" <?= $user['role']=='admin'?'selected':'' ?>>Admin</option>
            <option value="salarie" <?= $user['role']=='salarie'?'selected':'' ?>>Salarié</option>
            <option value="evaluateur" <?= $user['role']=='evaluateur'?'selected':'' ?>>Évaluateur</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>
<script>
function validateUserForm() {
    var email = document.querySelector('input[name="email"]').value;
    if (!email.includes('@')) { alert('Email invalide'); return false; }
    return true;
}
</script>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/backoffice.php'; ?>
