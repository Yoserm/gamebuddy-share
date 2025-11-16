<h2>Modifier la réclamation #<?= $report['id_reclamation'] ?></h2>
<form action="ReportController.php?action=update" method="POST">
    <input type="hidden" name="id" value="<?= $report['id_reclamation'] ?>">

    <label>Status:</label>
    <select name="status_reclamation">
        <option value="created" <?= $report['status_reclamation']=='created'?'selected':'' ?>>Created</option>
        <option value="approved" <?= $report['status_reclamation']=='approved'?'selected':'' ?>>Approved</option>
        <option value="cancelled" <?= $report['status_reclamation']=='cancelled'?'selected':'' ?>>Cancelled</option>
        <option value="schedule" <?= $report['status_reclamation']=='schedule'?'selected':'' ?>>Scheduled</option>
    </select><br>

    <label>Type:</label>
    <select name="type_reclamation">
        <option value="cheat" <?= $report['type_reclamation']=='cheat'?'selected':'' ?>>Cheat</option>
        <option value="bug" <?= $report['type_reclamation']=='bug'?'selected':'' ?>>Bug</option>
        <option value="timeout" <?= $report['type_reclamation']=='timeout'?'selected':'' ?>>Timeout</option>
        <option value="verbal abuse" <?= $report['type_reclamation']=='verbal abuse'?'selected':'' ?>>Verbal Abuse</option>
    </select><br>

    <label>Priorité:</label>
    <select name="priorite">
        <option value="low" <?= $report['priorite']=='low'?'selected':'' ?>>Low</option>
        <option value="high" <?= $report['priorite']=='high'?'selected':'' ?>>High</option>
        <option value="emergency" <?= $report['priorite']=='emergency'?'selected':'' ?>>Emergency</option>
    </select><br>

    <button type="submit">Update</button>
</form>
