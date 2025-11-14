<?php
require_once __DIR__ . '/../config.php';

class Report {
    public function addReport($userId, $type, $description) {
        $db = Config::getConnexion();
        $sql = "INSERT INTO reports (user_id, report_type, description, created_at) 
                VALUES (:user_id, :type, :description, NOW())";

        $query = $db->prepare($sql);
        $query->execute([
            ':user_id' => $userId,
            ':type' => $type,
            ':description' => $description
        ]);
    }
}
