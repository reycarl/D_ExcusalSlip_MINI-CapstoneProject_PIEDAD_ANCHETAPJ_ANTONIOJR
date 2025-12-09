const checkStatusButton = document.getElementById('checkStatusButton');
if (checkStatusButton) {
    checkStatusButton.addEventListener('click', checkStatus);
}

function checkStatus() {
    // Get the student ID from the user input or session
    const studentId = '2023-00213'; // Example ID, replace with dynamic input

    // Example AJAX call to check the status
    fetch('check_status.php?student_id=' + studentId)
        .then(response => response.json())
        .then(data => {
            // Display the status to the user
            alert('Current Status: ' + data.status);
        })
        .catch(error => {
            console.error('Error fetching status:', error);
        });
}

// New code for admin excusal slips approval page
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('excusalSlipsTable')) {
        loadExcusalSlips();
    }
});

function loadExcusalSlips() {
    fetch('../controller/ExcusalSlipController.php?action=fetch_all')
        .then(response => response.json())
        .then(data => {
            if (Array.isArray(data)) {
                populateTable(data);
            } else {
                console.error('Invalid data format:', data);
            }
        })
        .catch(error => {
            console.error('Error fetching excusal slips:', error);
        });
}

// New function to load excusal slip count
function loadExcusalSlipCount() {
    fetch('../controller/ExcusalSlipController.php?action=fetch_count')
        .then(response => response.json())
        .then(data => {
            if (data && typeof data.count === 'number') {
                document.getElementById('excusalSlipCount').textContent = data.count;
            } else {
                console.error('Invalid count data:', data);
                document.getElementById('excusalSlipCount').textContent = 'N/A';
            }
        })
        .catch(error => {
            console.error('Error fetching excusal slip count:', error);
            document.getElementById('excusalSlipCount').textContent = 'Error';
        });
}

// New function to load excusal slip counts by status
function loadExcusalSlipCountsByStatus() {
    fetch('../controller/ExcusalSlipController.php?action=fetch_counts_by_status')
        .then(response => response.json())
        .then(data => {
            if (data) {
                document.getElementById('approvedCount').textContent = data.Approved || 0;
                document.getElementById('deniedCount').textContent = data.Denied || 0;
                document.getElementById('pendingCount').textContent = data.Pending || 0;
            } else {
                console.error('Invalid counts by status data:', data);
            }
        })
        .catch(error => {
            console.error('Error fetching excusal slip counts by status:', error);
        });
}

// Add click event listener to excusalSlipCount to toggle display of statusCounts
document.addEventListener('DOMContentLoaded', () => {
    const excusalSlipCountElem = document.getElementById('excusalSlipCount');
    if (excusalSlipCountElem) {
        excusalSlipCountElem.style.cursor = 'pointer';
        excusalSlipCountElem.style.color = 'blue';
        excusalSlipCountElem.style.textDecoration = 'underline';

        excusalSlipCountElem.addEventListener('click', () => {
            const statusCountsDiv = document.getElementById('statusCounts');
            if (statusCountsDiv.style.display === 'none' || statusCountsDiv.style.display === '') {
                loadExcusalSlipCountsByStatus();
                statusCountsDiv.style.display = 'block';
            } else {
                statusCountsDiv.style.display = 'none';
            }
        });
    }
});

// Call loadExcusalSlipCount on DOMContentLoaded
document.addEventListener('DOMContentLoaded', () => {
    if (document.getElementById('excusalSlipsTable')) {
        loadExcusalSlips();
        loadExcusalSlipCount();
    }
});

function populateTable(slips) {
    const tbody = document.querySelector('#excusalSlipsTable tbody');
    tbody.innerHTML = '';

    slips.forEach(slip => {
        const tr = document.createElement('tr');

        tr.innerHTML = `
            <td>${escapeHtml(slip.student_name)}</td>
            <td>${escapeHtml(slip.student_id)}</td>
            <td>${escapeHtml(slip.absence_date)}</td>
            <td>${escapeHtml(slip.absence_reason)}</td>
            <td>${escapeHtml(slip.grade)}</td>
            <td>${escapeHtml(slip.section)}</td>
            <td>${escapeHtml(slip.additional_details)}</td>
            <td class="status">${escapeHtml(slip.status)}</td>
            <td>
                <button class="approveBtn" data-studentid="${escapeHtml(slip.student_id)}" data-absencedate="${escapeHtml(slip.absence_date)}" ${slip.status !== 'Pending' ? 'disabled' : ''}>Approve</button>
                <button class="denyBtn" data-studentid="${escapeHtml(slip.student_id)}" data-absencedate="${escapeHtml(slip.absence_date)}" ${slip.status !== 'Pending' ? 'disabled' : ''}>Deny</button>
            </td>
        `;

        tbody.appendChild(tr);
    });

    // Add event listeners for approve and deny buttons
    document.querySelectorAll('.approveBtn').forEach(button => {
        button.addEventListener('click', () => updateStatus(button, 'Approved'));
    });

    document.querySelectorAll('.denyBtn').forEach(button => {
        button.addEventListener('click', () => updateStatus(button, 'Denied'));
    });
}

function updateStatus(button, newStatus) {
    const studentID = button.getAttribute('data-studentid');
    const absenceDate = button.getAttribute('data-absencedate');

    const formData = new FormData();
    formData.append('action', 'update_status');
    formData.append('studentID', studentID);
    formData.append('absenceDate', absenceDate);
    formData.append('newStatus', newStatus);

    fetch('../controller/ExcusalSlipController.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the status cell in the row
            const row = button.closest('tr');
            row.querySelector('.status').textContent = newStatus;
            // Disable buttons after action
            row.querySelectorAll('button').forEach(btn => btn.disabled = true);
        } else {
            alert('Failed to update status: ' + (data.error || 'Unknown error'));
        }
    })
    .catch(error => {
        alert('Error updating status: ' + error);
    });
}

// Utility function to escape HTML to prevent XSS
function escapeHtml(text) {
    if (!text) return '';
    return text.replace(/[&<>"']/g, function(m) {
        switch (m) {
            case '&': return '&amp;';
            case '<': return '<';
            case '>': return '>';
            case '"': return '"';
            case "'": return '&#39;';
            default: return m;
        }
    });
}
