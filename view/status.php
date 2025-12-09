<?php
// status.php - Display the status of an excusal slip for a given student ID

if (!isset($_GET['student_id']) || empty($_GET['student_id'])) {
    echo "Student ID is required.";
    exit;
}

$student_id = htmlspecialchars($_GET['student_id']);

// Include database connection
include '../config/Database.php';

// Create database connection
$database = new Database();
$conn = $database->getConnection();

// Prepare and execute query to get status
try {
    $stmt = $conn->prepare("SELECT student_name, student_id, absence_date, absence_reason, grade, section, additional_details, status FROM excusal_slips WHERE student_id = :student_id ORDER BY absence_date DESC");
    $stmt->bindParam(':student_id', $student_id, PDO::PARAM_STR);
    $stmt->execute();
    $excusalSlips = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Query error: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Status for Student ID <?php echo $student_id; ?></title>
    <link rel="stylesheet" href="/D_ExcusalSlip/View/styles.css" />
</head>
<body>
    <div class="container">
        <header>
            <h1>Status for Student ID: <?php echo $student_id; ?></h1>
        </header>
        <?php if (!empty($excusalSlips)): ?>
            <table>
                <thead>
                    <tr>
                        <th>Student Name</th>
                        <th>Student ID</th>
                        <th>Absence Date</th>
                        <th>Absence Reason</th>
                        <th>Grade</th>
                        <th>Section</th>
                        <th>Additional Details</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($excusalSlips as $slip): ?>
                <tr>
                    <td><?php echo htmlspecialchars($slip['student_name']); ?></td>
                    <td><?php echo htmlspecialchars($slip['student_id']); ?></td>
                    <td><?php echo htmlspecialchars($slip['absence_date']); ?></td>
                    <td><?php echo htmlspecialchars($slip['absence_reason']); ?></td>
                    <td><?php echo htmlspecialchars($slip['grade']); ?></td>
                    <td><?php echo htmlspecialchars($slip['section']); ?></td>
                    <td><?php echo htmlspecialchars($slip['additional_details']); ?></td>
                    <td><?php echo htmlspecialchars($slip['status']); ?></td>
                    <td><?php echo htmlspecialchars($slip['time_out'] ?? ''); ?></td>
                    <td><?php echo htmlspecialchars($slip['time_in'] ?? ''); ?></td>
                </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No excusal slips found for this student.</p>
        <?php endif; ?>
        <a href="excusal_slip_form.php">Back to Excusal Slip Form</a>
    </div>
</body>
</html>
