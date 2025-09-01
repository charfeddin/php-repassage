<?php ob_start(); ?>
<h2>Ajouter un utilisateur</h2>
<form method="post" action="/innovation/public/?controller=user&action=store" class="border p-4 bg-white rounded shadow-sm mt-3" style="max-width:500px" onsubmit="return validateUserForm();">
    <div class="mb-3">
        <label class="form-label">Nom d'utilisateur :</label>
        <input type="text" name="username" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email :</label>
        <input type="email" name="email" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Mot de passe :</label>
        <input type="password" name="password" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Rôle :</label>
        <select name="role" class="form-select" required>
            <option value="admin">Admin</option>
            <option value="salarie">Salarié</option>
            <option value="evaluateur">Évaluateur</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Créer</button>
</form>
<script>
function validateUserForm() {
    var email = document.querySelector('input[name="email"]').value;
    if (!email.includes('@')) { alert('Email invalide'); return false; }
    return true;
}
</script>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/backoffice.php'; ?>
