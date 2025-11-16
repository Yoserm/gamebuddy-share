<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
    <title>Modifier la réclamation</title>
    <script type="text/javascript">
        function validateForm() {
            var form = document.forms[0];
            if (form['status_reclamation'].value == '') {
                alert("Veuillez sélectionner un status.");
                form['status_reclamation'].focus();
                return false;
            }
            if (form['type_reclamation'].value == '') {
                alert("Veuillez sélectionner un type.");
                form['type_reclamation'].focus();
                return false;
            }
            if (form['priorite'].value == '') {
                alert("Veuillez sélectionner une priorité.");
                form['priorite'].focus();
                return false;
            }
            return true;
        }
    </script>
</head>
<body>

<h2>Modifier la réclamation #<?php echo $report['id_reclamation']; ?></h2>
<form action="ReportController.php?action=update" method="POST" onsubmit="return validateForm();">
    <input type="hidden" name="id" value="<?php echo $report['id_reclamation']; ?>">

    <label>Status:</label>
    <select name="status_reclamation">
        <option value="created" <?php if($report['status_reclamation']=='created') echo 'selected'; ?>>Created</option>
        <option value="approved" <?php if($report['status_reclamation']=='approved') echo 'selected'; ?>>Approved</option>
        <option value="cancelled" <?php if($report['status_reclamation']=='cancelled') echo 'selected'; ?>>Cancelled</option>
        <option value="schedule" <?php if($report['status_reclamation']=='schedule') echo 'selected'; ?>>Scheduled</option>
    </select><br>

    <label>Type:</label>
    <select name="type_reclamation">
        <option value="cheat" <?php if($report['type_reclamation']=='cheat') echo 'selected'; ?>>Cheat</option>
        <option value="bug" <?php if($report['type_reclamation']=='bug') echo 'selected'; ?>>Bug</option>
        <option value="timeout" <?php if($report['type_reclamation']=='timeout') echo 'selected'; ?>>Timeout</option>
        <option value="verbal abuse" <?php if($report['type_reclamation']=='verbal abuse') echo 'selected'; ?>>Verbal Abuse</option>
    </select><br>

    <label>Priorité:</label>
    <select name="priorite">
        <option value="low" <?php if($report['priorite']=='low') echo 'selected'; ?>>Low</option>
        <option value="high" <?php if($report['priorite']=='high') echo 'selected'; ?>>High</option>
        <option value="emergency" <?php if($report['priorite']=='emergency') echo 'selected'; ?>>Emergency</option>
    </select><br>

    <input type="submit" value="Update">
</form>

</body>
</html>
