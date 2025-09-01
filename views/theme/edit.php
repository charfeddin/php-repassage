<?php ob_start(); ?>
<h2>Modifier une thématique</h2>
<form method="post" action="/innovation/public/?controller=theme&action=update&id=<?= $theme['id'] ?>" class="border p-4 bg-white rounded shadow-sm mt-3" style="max-width:500px" onsubmit="return validateThemeForm();">
    <div class="mb-3">
        <label class="form-label">Nom :</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($theme['title']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Description :</label>
        <textarea name="description" class="form-control" required><?= htmlspecialchars($theme['description']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>
<script>
function validateThemeForm() {
    var title = document.querySelector('input[name="title"]').value;
    if (title.length < 2) { alert('Nom trop court'); return false; }
    return true;
}
</script>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/backoffice.php'; ?>
