<?php
require_once __DIR__ . '/../models/Report.php';
$reportModel = new Report();

// FRONT OFFICE: Add Report
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'add') {

    $screenshotPath = null;
    if (isset($_FILES['screenshot']) && $_FILES['screenshot']['error'] === UPLOAD_ERR_OK) {
        $tmp = $_FILES['screenshot']['tmp_name'];
        $name = uniqid() . '_' . basename($_FILES['screenshot']['name']);
        $dir = __DIR__ . '/../uploads/';
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        move_uploaded_file($tmp, $dir . $name);
        $screenshotPath = "uploads/" . $name;
      } else {
        echo "Upload error! Code: " . $_FILES['screenshot']['error'];
    }

    $reportModel->addReport(
        $_POST['nom'],
        $_POST['description'],
        $screenshotPath,
        $_POST['status_reclamation'] ?? 'created',
        $_POST['type_reclamation'],
        $_POST['priorite']
    );

    echo "<p style='color:green;'>Report submitted successfully!</p>";
    exit;
}

// BACKOFFICE: List Reports
if (($_GET['action'] ?? '') === 'list') {
    $reports = $reportModel->getAllReports();
    require __DIR__ . '/../views/backoffice/backoffice_reports.php';
    exit;
}

// BACKOFFICE: Delete Report
if (($_GET['action'] ?? '') === 'delete' && isset($_GET['id'])) {
    $reportModel->deleteReport($_GET['id']);
    header("Location: ReportController.php?action=list");
    exit;
}

// BACKOFFICE: Edit Report (show form)
if (($_GET['action'] ?? '') === 'edit' && isset($_GET['id'])) {
    $report = $reportModel->getReportById($_GET['id']);
    require __DIR__ . '/../views/backoffice/edit_report.php';
    exit;
}

// BACKOFFICE: Update Report (submit form)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'update') {
    $reportModel->updateReport(
        $_POST['id'],
        $_POST['status_reclamation'],
        $_POST['type_reclamation'],
        $_POST['priorite']
    );
    header("Location: ReportController.php?action=list");
    exit;
}
?>
