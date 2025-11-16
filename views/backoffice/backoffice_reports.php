<h2>BackOffice - Liste des réclamations</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Description</th>
        <th>Screenshot</th>
        <th>Status</th>
        <th>Type</th>
        <th>Priorité</th>
        <th>Actions</th>
    </tr>
    <?php foreach($reports as $r): ?>
    <tr>
        <td><?= $r['id_reclamation'] ?></td>
        <td><?= htmlspecialchars($r['nom']) ?></td>
        <td><?= htmlspecialchars($r['description']) ?></td>
        <td>
            <?php if ($r['screenshot']): ?>
                <img src="../<?= $r['screenshot'] ?>" width="100">
            <?php endif; ?>
        </td>
        <td><?= $r['status_reclamation'] ?></td>
        <td><?= $r['type_reclamation'] ?></td>
        <td><?= $r['priorite'] ?></td>
        <td>
            <a href="ReportController.php?action=edit&id=<?= $r['id_reclamation'] ?>">Edit</a> |
            <a href="ReportController.php?action=delete&id=<?= $r['id_reclamation'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
