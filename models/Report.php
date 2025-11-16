<?php
require_once __DIR__ . '/../config.php';

class Report {

    // ADD REPORT
    public function addReport($nom, $description, $screenshot, $status, $type, $priorite) {
        $db = Config::getConnexion();
        $sql = "INSERT INTO reports (nom, description, heure, screenshot, status_reclamation, type_reclamation, priorite) 
                VALUES (:nom, :description, NOW(), :screenshot, :status, :type, :priorite)";
        $query = $db->prepare($sql);
        $query->execute([
            ':nom' => $nom,
            ':description' => $description,
            ':screenshot' => $screenshot,
            ':status' => $status,
            ':type' => $type,
            ':priorite' => $priorite
        ]);
    }

    // GET SINGLE REPORT
    public function getReportById($id) {
        $db = Config::getConnexion();
        $sql = "SELECT * FROM reports WHERE id_reclamation = :id";
        $query = $db->prepare($sql);
        $query->execute([':id' => $id]);
        return $query->fetch(PDO::FETCH_ASSOC);
    }

    // GET ALL REPORTS
    public function getAllReports() {
        $db = Config::getConnexion();
        $sql = "SELECT * FROM reports ORDER BY heure DESC";
        return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    // DELETE REPORT
    public function deleteReport($id) {
        $db = Config::getConnexion();
        $sql = "DELETE FROM reports WHERE id_reclamation = :id";
        $query = $db->prepare($sql);
        $query->execute([':id' => $id]);
    }

    // UPDATE REPORT
    public function updateReport($id, $status, $type, $priorite) {
        $db = Config::getConnexion();
        $sql = "UPDATE reports SET 
                    status_reclamation = :status,
                    type_reclamation = :type,
                    priorite = :priorite
                WHERE id_reclamation = :id";
        $query = $db->prepare($sql);
        $query->execute([
            ':status' => $status,
            ':type' => $type,
            ':priorite' => $priorite,
            ':id' => $id
        ]);
    }
}
?>
