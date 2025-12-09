<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'guard') {
    header("Location: /D_ExcusalSlip/login?error=Access denied. Guards only.");
    exit;
}

require_once __DIR__ . '/../model/ExcusalSlipModel.php';

$model = new ExcusalSlipModel();
$slips = $model->getExcusalSlips();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Guard Dashboard</title>
    <link rel="stylesheet" href="/D_ExcusalSlip/View/styles.css" />
</head>
<body>
    <h1>Guard Dashboard - Excusal Slip Status</h1>

    <label for="filterSelect">Filter by Date:</label>
    <select id="filterSelect">
        <option value="all">All</option>
        <option value="today">Today</option>
        <option value="week">This Week</option>
        <option value="month">This Month</option>
    </select>

    <table border="1" cellpadding="8" cellspacing="0" id="guardDashboardTable">
        <thead>
            <tr>
                <th>Student Name</th>
                <th>Absence Date</th>
                <th>Status</th>
                <th>Time Out</th>
                <th>Time In</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($slips as $slip): ?>
                <tr data-studentid="<?php echo htmlspecialchars($slip['student_id']); ?>" data-absencedate="<?php echo htmlspecialchars($slip['absence_date']); ?>">
                    <td><?php echo htmlspecialchars($slip['student_name']); ?></td>
                    <td><?php echo htmlspecialchars($slip['absence_date']); ?></td>
                    <td class="status"><?php echo htmlspecialchars($slip['status']); ?></td>
                    <td class="time_out"><?php echo htmlspecialchars($slip['time_out'] ?? ''); ?></td>
                    <td class="time_in"><?php echo htmlspecialchars($slip['time_in'] ?? ''); ?></td>
                    <td>
                        <?php if (empty($slip['time_out'])): ?>
                            <form method="POST" action="/D_ExcusalSlip/controller/ExcusalSlipController.php" style="display:inline;">
                                <input type="hidden" name="action" value="update_time_out" />
                                <input type="hidden" name="studentID" value="<?php echo htmlspecialchars($slip['student_id']); ?>" />
                                <input type="hidden" name="absenceDate" value="<?php echo htmlspecialchars($slip['absence_date']); ?>" />
                                <input type="hidden" name="timeOut" value="<?php echo date('Y-m-d H:i:s'); ?>" />
                                <button type="submit">Record Time Out</button>
                            </form>
                        <?php elseif (empty($slip['time_in'])): ?>
                            <form method="POST" action="/D_ExcusalSlip/controller/ExcusalSlipController.php" style="display:inline;">
                                <input type="hidden" name="action" value="update_time_in" />
                                <input type="hidden" name="studentID" value="<?php echo htmlspecialchars($slip['student_id']); ?>" />
                                <input type="hidden" name="absenceDate" value="<?php echo htmlspecialchars($slip['absence_date']); ?>" />
                                <input type="hidden" name="timeIn" value="<?php echo date('Y-m-d H:i:s'); ?>" />
                                <button type="submit">Record Time In</button>
                            </form>
                        <?php else: ?>
                            Returned
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<p><a href="/D_ExcusalSlip/controller/logout.php">Logout</a></p>

<script>
document.getElementById('filterSelect').addEventListener('change', function() {
    const filter = this.value;
    const rows = document.querySelectorAll('#guardDashboardTable tbody tr');
    const now = new Date();

    function isDateInRange(dateStr, range) {
        const date = new Date(dateStr);
        if (range === 'today') {
            return date.toDateString() === now.toDateString();
        } else if (range === 'week') {
            const firstDayOfWeek = new Date(now);
            firstDayOfWeek.setDate(now.getDate() - now.getDay());
            const lastDayOfWeek = new Date(firstDayOfWeek);
            lastDayOfWeek.setDate(firstDayOfWeek.getDate() + 6);
            return date >= firstDayOfWeek && date <= lastDayOfWeek;
        } else if (range === 'month') {
            return date.getMonth() === now.getMonth() && date.getFullYear() === now.getFullYear();
        }
        return true; // 'all'
    }

    rows.forEach(row => {
        const dateStr = row.cells[1].textContent.trim();
        if (filter === 'all' || isDateInRange(dateStr, filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});
</script>

</body>
</html>
