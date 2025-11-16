<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
    <title>BackOffice - Liste des réclamations</title>
</head>
<body>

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
        <td><?php echo $r['id_reclamation']; ?></td>
        <td><?php echo htmlspecialchars($r['nom']); ?></td>
        <td><?php echo htmlspecialchars($r['description']); ?></td>
        <td>
            <?php if ($r['screenshot']): ?>
                <img src="../<?php echo $r['screenshot']; ?>" width="100">
            <?php endif; ?>
        </td>
        <td><?php echo $r['status_reclamation']; ?></td>
        <td><?php echo $r['type_reclamation']; ?></td>
        <td><?php echo $r['priorite']; ?></td>
        <td>
            <a href="ReportController.php?action=edit&id=<?php echo $r['id_reclamation']; ?>">Edit</a> |
            <a href="ReportController.php?action=delete&id=<?php echo $r['id_reclamation']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
