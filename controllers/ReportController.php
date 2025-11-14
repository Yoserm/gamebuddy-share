<?php
require_once __DIR__ . '/../models/Report.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report = new Report();
    $report->addReport($_POST['user_id'], $_POST['report_type'], $_POST['description']);

    echo "Report submitted!";
}
