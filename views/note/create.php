<?php ob_start(); ?>
<h2>Ajouter une note</h2>
<?php require_once __DIR__ . '/../../models/Idea.php'; ?>
<form method="post" action="/innovation/public/?controller=note&action=store" class="border p-4 bg-white rounded shadow-sm mt-3" style="max-width:500px" onsubmit="return validateNoteForm();">
    <div class="mb-3">
        <label class="form-label">Idée :</label>
        <?php
        $selectedIdeaId = isset($_GET['idea_id']) ? (int)$_GET['idea_id'] : null;
        if ($selectedIdeaId) {
            require_once __DIR__ . '/../../models/Idea.php';
            $idea = Idea::find($selectedIdeaId);
            if ($idea) {
                echo '<input type="hidden" name="idea_id" value="' . $idea['id'] . '">';
                echo '<span class="form-control-plaintext">' . htmlspecialchars($idea['title']) . '</span>';
            } else {
                echo '<span style="color:red">Idée introuvable</span>';
            }
        } else {
            $ideas = Idea::all();
            if (count($ideas) > 0) {
        ?>
        <select name="idea_id" class="form-select" required>
            <?php foreach ($ideas as $idea): ?>
                <option value="<?= $idea['id'] ?>"><?= htmlspecialchars($idea['title']) ?></option>
            <?php endforeach; ?>
        </select>
        <?php } else { echo '<span class="text-danger">Aucune idée disponible</span>'; } }
        ?>
    </div>
    <div class="mb-3">
        <label class="form-label">Note (0-20) :</label>
        <input type="number" name="note" min="0" max="20" class="form-control" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Commentaire :</label>
        <textarea name="comment" class="form-control"></textarea>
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
<?php $content = ob_get_clean(); include __DIR__ . '/../layouts/frontoffice.php'; ?>
