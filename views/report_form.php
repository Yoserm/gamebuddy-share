<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
    <title>Add Report</title>
</head>
<script type="text/javascript">
function validateForm() {
    var form = document.forms[0]; // get the first form on page
    var nom = form["nom"].value;
    var description = form["description"].value;
    var screenshot = form["screenshot"].value;
    if (nom == "") {
        alert("Please enter your name.");
        form["nom"].focus();
        return false;
    }

    if (description == "") {
        alert("Please enter a description.");
        form["description"].focus();
        return false;
    }
    if (screenshot == "") {
        alert("Please choose a screenshot file.");
        form["screenshot"].focus();
        return false;
    }

    return true; // allow submission if all checks pass
}
</script>

<body>

<?php if (!empty($successMessage)) { ?>
    <p style="color: green;"><?php echo $successMessage; ?></p>
<?php } ?>

<form action="../controllers/ReportController.php?action=add" method="POST" enctype="multipart/form-data" onsubmit="return validateForm();">

    <label>Nom:</label>
    <input type="text" name="nom">

    <label>Description:</label>
    <textarea name="description"></textarea>

    <label>Screenshot:</label>
    <input type="file" name="screenshot">

    <label>Type:</label>
    <select name="type_reclamation">
        <option value="cheat">Cheat</option>
        <option value="bug">Bug</option>
        <option value="timeout">Timeout</option>
        <option value="verbal abuse">Verbal abuse</option>
    </select>

    <input type="submit" value="Submit">
</form>

</body>
</html>
