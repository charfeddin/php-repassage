<?php ob_start(); ?>
<h2>Modifier une note</h2>
<form method="post" action="/innovation/public/?controller=note&action=update&id=<?= $note['id'] ?>" class="border p-4 bg-white rounded shadow-sm mt-3" style="max-width:500px" onsubmit="return validateNoteForm();">
    <div class="mb-3">
        <label class="form-label">Note (0-20) :</label>
        <input type="number" name="note" min="0" max="20" class="form-control" value="<?= isset($note['note']) ? htmlspecialchars($note['note']) : (isset($note['score']) ? htmlspecialchars($note['score']) : '') ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Commentaire :</label>
        <textarea name="comment" class="form-control"><?= htmlspecialchars($note['comment']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>
<script>
function validateNoteForm() {
    var note = document.querySelector('input[name="note"]').value;
    if (note < 0 || note > 20) { alert('Note entre 0 et 20'); return false; }
    return true;
}
</script>
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/frontoffice.php'; ?>
