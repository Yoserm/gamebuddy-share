<?php if (!empty($successMessage)): ?>
    <p style="color: green;"><?= $successMessage ?></p>
<?php endif; ?>

<form action="../controllers/ReportController.php?action=add" method="POST" enctype="multipart/form-data">
    <label>Nom:</label>
    <input type="text" name="nom" required>

    <label>Description:</label>
    <textarea name="description" required></textarea>

    <label>Screenshot:</label>
    <input type="file" name="screenshot" accept="image/*">

    <label>Status:</label>
    <select name="status_reclamation">
        <option value="created">Created</option>
        <option value="approved">Approved</option>
        <option value="cancelled">Cancelled</option>
        <option value="scheduled">Scheduled</option>
    </select>

    <label>Type:</label>
    <select name="type_reclamation">
        <option value="cheat">Cheat</option>
        <option value="bug">Bug</option>
        <option value="timeout">Timeout</option>
        <option value="verbal abuse">Verbal abuse</option>
    </select>

    <label>Priorité:</label>
    <select name="priorite">
        <option value="low">Low</option>
        <option value="medium">Medium</option>
        <option value="high">High</option>
        <option value="emergency">Emergency</option>
    </select>

    <button type="submit">Submit</button>
</form>
