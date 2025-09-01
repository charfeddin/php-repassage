<?php
require_once __DIR__ . '/../../models/Theme.php';
ob_start(); ?>
<h2>Modifier une idée</h2>
<form method="post" action="/innovation/public/?controller=idea&action=update&id=<?= $idea['id'] ?>" class="border p-4 bg-white rounded shadow-sm mt-3" style="max-width:600px" onsubmit="return validateIdeaForm();">
    <div class="mb-3">
        <label class="form-label">Titre :</label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($idea['title']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Description :</label>
        <textarea name="description" class="form-control" required><?= htmlspecialchars($idea['description']) ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label">Thématique :</label>
        <select name="theme_id" class="form-select" required>
            <?php foreach (Theme::all() as $theme): ?>
                <option value="<?= $theme['id'] ?>" <?= $idea['theme_id']==$theme['id']?'selected':'' ?>><?= htmlspecialchars($theme['title']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>
<script>
function validateIdeaForm() {
    var title = document.querySelector('input[name="title"]').value;
    if (title.length < 3) { alert('Titre trop court'); return false; }
    return true;
}
</script>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/frontoffice.php'; ?>
