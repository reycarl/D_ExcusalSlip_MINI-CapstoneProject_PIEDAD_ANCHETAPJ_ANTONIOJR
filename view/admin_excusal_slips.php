<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: /D_ExcusalSlip/login?error=Access denied. Admins only.");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin - Excusal Slips Approval</title>
    <link rel="stylesheet" href="/D_ExcusalSlip/View/styles.css" />
    <script src="/D_ExcusalSlip/View/admin.js" defer></script>
</head>
<body>
    <h1>Excusal Slips Approval</h1>
    <p>Total Excusal Slip Requests: <span id="excusalSlipCount" style="cursor:pointer; color:blue; text-decoration:underline;">Loading...</span></p>
    <div id="statusCounts" style="display:none; margin-bottom: 10px;">
        <p>Approved: <span id="approvedCount">0</span></p>
        <p>Denied: <span id="deniedCount">0</span></p>
        <p>Pending: <span id="pendingCount">0</span></p>
    </div>
    <table border="1" cellpadding="8" cellspacing="0" id="excusalSlipsTable">
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Student ID</th>
                <th>Absence Date</th>
                <th>Reason</th>
                <th>Grade</th>
                <th>Section</th>
                <th>Additional Details</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- Rows will be populated by JS -->
        </tbody>
    </table>

    
</body>
</html>
