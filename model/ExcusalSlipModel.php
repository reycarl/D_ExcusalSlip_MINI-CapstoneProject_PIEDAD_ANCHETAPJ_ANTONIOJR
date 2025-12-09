<?php

require_once __DIR__ . '/../config/Database.php';

class ExcusalSlipModel {
    private $pdo;

    public function __construct() {
        $database = new Database();
        $this->pdo = $database->getConnection();
    }

    // Check if an excusal slip exists for given studentID and absenceDate
    public function excusalSlipExists($studentID, $absenceDate) {
        $sql = "SELECT COUNT(*) as count FROM excusal_slips WHERE student_id = :student_id AND absence_date = :absence_date";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':student_id' => $studentID,
            ':absence_date' => $absenceDate
        ]);
        $result = $stmt->fetch();
        return ($result['count'] ?? 0) > 0;
    }

    // Insert new excusal slip record
    public function addExcusalSlip($studentName, $studentID, $absenceDate, $absenceReason, $grade, $section, $additionalDetails) {
        $sql = "INSERT INTO excusal_slips (student_name, student_id, absence_date, absence_reason, grade, section, additional_details, status) 
                VALUES (:student_name, :student_id, :absence_date, :absence_reason, :grade, :section, :additional_details, 'Pending')";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':student_name' => $studentName,
            ':student_id' => $studentID,
            ':absence_date' => $absenceDate,
            ':absence_reason' => $absenceReason,
            ':grade' => $grade,
            ':section' => $section,
            ':additional_details' => $additionalDetails
        ]);
        
        return $this->pdo->lastInsertId();
    }

    // Retrieve all excusal slips including time_in and time_out
    public function getExcusalSlips() {
        $sql = "SELECT student_name, student_id, absence_date, absence_reason, grade, section, additional_details, status, time_out, time_in
                FROM excusal_slips ORDER BY absence_date DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll();
    }

    // Update the status of an excusal slip
    public function updateExcusalSlipStatus($studentID, $absenceDate, $newStatus) {
        $sql = "UPDATE excusal_slips SET status = :status WHERE student_id = :student_id AND absence_date = :absence_date";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':status' => $newStatus,
            ':student_id' => $studentID,
            ':absence_date' => $absenceDate
        ]);
    }

    // Update time_out for a student excusal slip
    public function updateTimeOut($studentID, $absenceDate, $timeOut) {
        $sql = "UPDATE excusal_slips SET time_out = :time_out WHERE student_id = :student_id AND absence_date = :absence_date";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':time_out' => $timeOut,
            ':student_id' => $studentID,
            ':absence_date' => $absenceDate
        ]);
    }

    // Update time_in for a student excusal slip
    public function updateTimeIn($studentID, $absenceDate, $timeIn) {
        $sql = "UPDATE excusal_slips SET time_in = :time_in WHERE student_id = :student_id AND absence_date = :absence_date";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':time_in' => $timeIn,
            ':student_id' => $studentID,
            ':absence_date' => $absenceDate
        ]);
    }

    // Get the total count of excusal slips
    public function getExcusalSlipCount() {
        $sql = "SELECT COUNT(*) as count FROM excusal_slips";
        $stmt = $this->pdo->query($sql);
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    }

    // Get counts of excusal slips grouped by status
    public function getExcusalSlipCountsByStatus() {
        $sql = "SELECT status, COUNT(*) as count FROM excusal_slips GROUP BY status";
        $stmt = $this->pdo->query($sql);
        $results = $stmt->fetchAll();
        $counts = [
            'Pending' => 0,
            'Approved' => 0,
            'Denied' => 0
        ];
        foreach ($results as $row) {
            $status = $row['status'];
            $count = $row['count'];
            if (isset($counts[$status])) {
                $counts[$status] = (int)$count;
            }
        }
        return $counts;
    }
}
?>
