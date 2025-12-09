<?php
// Enable error reporting to display all errors (development only)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


use \Mailjet\Resources;

require_once __DIR__ . '/../model/ExcusalSlipModel.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'fetch_all') {
    // Fetch all excusal slips for admin
    try {
        $model = new ExcusalSlipModel();
        $slips = $model->getExcusalSlips();
        header('Content-Type: application/json');
        echo json_encode($slips);
        exit;
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch excusal slips']);
        exit;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'fetch_count') {
    // Fetch count of excusal slips
    try {
        $model = new ExcusalSlipModel();
        $count = $model->getExcusalSlipCount();
        header('Content-Type: application/json');
        echo json_encode(['count' => $count]);
        exit;
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch excusal slip count']);
        exit;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'fetch_counts_by_status') {
    // Fetch counts of excusal slips grouped by status
    try {
        $model = new ExcusalSlipModel();
        $counts = $model->getExcusalSlipCountsByStatus();
        header('Content-Type: application/json');
        echo json_encode($counts);
        exit;
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to fetch excusal slip counts by status']);
        exit;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    // Update status of an excusal slip
    $studentID = trim($_POST['studentID'] ?? '');
    $absenceDate = $_POST['absenceDate'] ?? '';
    $newStatus = $_POST['newStatus'] ?? '';

    if (empty($studentID) || empty($absenceDate) || empty($newStatus)) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required parameters']);
        exit;
    }

    try {
        $model = new ExcusalSlipModel();
        $updated = $model->updateExcusalSlipStatus($studentID, $absenceDate, $newStatus);
        if ($updated) {
            echo json_encode(['success' => true, 'message' => 'Status updated']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update status']);
        }
        exit;
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Error updating status']);
        exit;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_time_out') {
    // Update time_out of an excusal slip and set status to "Out"
    $studentID = trim($_POST['studentID'] ?? '');
    $absenceDate = $_POST['absenceDate'] ?? '';
    $timeOut = $_POST['timeOut'] ?? '';

    if (empty($studentID) || empty($absenceDate) || empty($timeOut)) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required parameters for time out']);
        exit;
    }

    try {
        $model = new ExcusalSlipModel();
        $updatedTimeOut = $model->updateTimeOut($studentID, $absenceDate, $timeOut);
        $updatedStatus = $model->updateExcusalSlipStatus($studentID, $absenceDate, 'Out');

        if ($updatedTimeOut && $updatedStatus) {
            echo json_encode(['success' => true, 'message' => 'Time out and status updated']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update time out or status']);
        }
        exit;
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Error updating time out']);
        exit;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_time_in') {
    // Update time_in of an excusal slip and set status to "Returned"
    $studentID = trim($_POST['studentID'] ?? '');
    $absenceDate = $_POST['absenceDate'] ?? '';
    $timeIn = $_POST['timeIn'] ?? '';

    if (empty($studentID) || empty($absenceDate) || empty($timeIn)) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required parameters for time in']);
        exit;
    }

    try {
        $model = new ExcusalSlipModel();
        $updatedTimeIn = $model->updateTimeIn($studentID, $absenceDate, $timeIn);
        $updatedStatus = $model->updateExcusalSlipStatus($studentID, $absenceDate, 'Returned');

        if ($updatedTimeIn && $updatedStatus) {
            echo json_encode(['success' => true, 'message' => 'Time in and status updated']);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'Failed to update time in or status']);
        }
        exit;
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['error' => 'Error updating time in']);
        exit;
    }
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'studentName' => trim($_POST['studentName'] ?? ''),
            'studentID' => trim($_POST['studentID'] ?? ''),
            'absenceDate' => $_POST['absenceDate'] ?? '',
            'absenceReason' => $_POST['absenceReason'] ?? '',
            'grade' => trim($_POST['grade'] ?? ''),
            'section' => trim($_POST['section'] ?? ''),
            'additionalDetails' => trim($_POST['additionalDetails'] ?? '')
        ];

        // Check for empty fields - simple validation
        foreach ($data as $key => $value) {
            if (empty($value)) {
                // Provide specific message for which field is empty
                $error_message = "Please fill the field: " . htmlspecialchars($key);
                header("Location: ../view/excusal_slip_form.php?error=" . urlencode($error_message));
                exit;
            }
        }

        try {
            $model = new ExcusalSlipModel();

            // Check if excusal slip already exists for studentID and absenceDate
            if ($model->excusalSlipExists($data['studentID'], $data['absenceDate'])) {
                $error_message = "An excusal slip for this student and date already exists.";
                header("Location: ../view/excusal_slip_form.php?error=" . urlencode($error_message));
                exit;
            }

            $insertId = $model->addExcusalSlip(
                $data['studentName'],
                $data['studentID'],
                $data['absenceDate'],
                $data['absenceReason'],
                $data['grade'],
                $data['section'],
                $data['additionalDetails']
            );

            if ($insertId) {
                header("Location: ../view/excusal_slip_form.php?success=Excusal slip submitted successfully");
                exit;
            } else {
                header("Location: ../view/excusal_slip_form.php?error=Failed to submit excusal slip");
                exit;
            }
        } catch (Exception $e) {
            // Catch exceptions and show an error with message
            $error_msg = "Error: " . $e->getMessage();
            header("Location: ../view/excusal_slip_form.php?error=" . urlencode($error_msg));
            exit;
        }
    } else {
        // Not a POST request - redirect
        header("Location: ../view/excusal_slip_form.php");
        exit;
    }
?>