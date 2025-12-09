<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Excusal Slip Dashboard</title>
    <link rel="stylesheet" href="/D_ExcusalSlip/View/styles.css" />
</head>
<body>

<div class="container">
    <header>
<img src="/D_ExcusalSlip/view/sjcb_logo.png" alt="Logo" id="logo" />
        <h1>DIGITAL EXCUSAL SLIP</h1>
    </header>

    <?php
    // Display success or error messages
    if (isset($_GET['success'])) {
        echo '<p class="success-message">' . htmlspecialchars($_GET['success']) . '</p>';
    }
    if (isset($_GET['error'])) {
        echo '<p class="error-message">' . htmlspecialchars($_GET['error']) . '</p>';
    }
    ?>

<form id="excusalSlipForm" method="POST" action="/D_ExcusalSlip/controller/ExcusalSlipController.php">
        <input type="text" name="studentName" placeholder="Student Name" required />
        <input type="text" name="studentID" placeholder="Student ID" required />
        <input type="date" name="absenceDate" required />
        <select name="absenceReason" required>
            <option value="">Select Reason for Absence</option>
            <option value="Illness">Illness</option>
            <option value="Family Emergency">Family Emergency</option>
            <option value="Personal Reasons">Personal Reasons</option>
            <option value="Other">Other</option>
        </select>
        <input type="text" name="grade" placeholder="Grade" required />
        <input type="text" name="section" placeholder="Section" required />
        <textarea name="additionalDetails" placeholder="Please provide additional details..." rows="4" required></textarea>
        <button type="submit">Submit Excusal Slip</button>
        <button type="button" id="checkStatusButton">Check Status</button>
    </form>
    <script>
        document.getElementById('checkStatusButton').addEventListener('click', function() {
            var studentID = document.querySelector('input[name="studentID"]').value;
            if(studentID) {
                window.location.href = '/D_ExcusalSlip/view/status.php?student_id=' + encodeURIComponent(studentID);
            } else {
                alert('Please enter your Student ID to check status.');
            }
        });
    </script>

    

</div>
</div>

</body>
</html>
