<?php
$page_title = 'Attendance';
require_once 'header.php';
require_once '../includes/helpers.php';

$date = $_GET['date'] ?? date('Y-m-d');
$attendance = get_employee_attendance(0, $date, $date);

// Get all attendance for the date
$query = "SELECT a.*, e.full_name, e.employee_id, d.department_name FROM attendance a
          JOIN employees e ON a.employee_id = e.id
          LEFT JOIN departments d ON e.department_id = d.id
          WHERE a.date = '$date'
          ORDER BY a.check_in DESC";
$result = $conn->query($query);
$today_records = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Handle manual attendance entry
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add_attendance') {
        $employee_id = $_POST['employee_id'];
        $check_in = $_POST['check_in'];
        $check_out = $_POST['check_out'] ?? null;
        $status = $_POST['status'];
        $minutes_late = $_POST['minutes_late'] ?? 0;
        
        $check_date = $_POST['date'];
        
        $insert = "INSERT INTO attendance (employee_id, date, check_in, check_out, status, minutes_late) 
                  VALUES ($employee_id, '$check_date', '$check_in', '$check_out', '$status', $minutes_late)
                  ON DUPLICATE KEY UPDATE check_in='$check_in', check_out='$check_out', status='$status', minutes_late=$minutes_late";
        
        if ($conn->query($insert)) {
            $success = 'Attendance record added/updated successfully';
            $result = $conn->query($query);
            $today_records = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        } else {
            $error = 'Error: ' . $conn->error;
        }
    }
}

$employees = get_all_employees();
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h1 class="mb-0"><i class="fas fa-calendar-check"></i> Attendance Management</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#attendanceModal">
                <i class="fas fa-plus"></i> Add Attendance
            </button>
        </div>
    </div>
    
    <?php if (isset($success)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label>Select Date</label>
                    <input type="date" class="form-control" id="dateFilter" value="<?php echo $date; ?>" 
                           onchange="filterByDate()">
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Attendance Records for <?php echo format_date($date); ?></h5>
            <div>
                <button class="btn btn-sm btn-primary" onclick="printTable()">
                    <i class="fas fa-print"></i> Print
                </button>
                <button class="btn btn-sm btn-success" onclick="exportToExcel()">
                    <i class="fas fa-file-excel"></i> Export
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="attendanceTable">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Status</th>
                            <th>Minutes Late</th>
                            <th>Work Hours</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($today_records as $record): ?>
                        <tr>
                            <td><?php echo $record['employee_id']; ?></td>
                            <td><?php echo $record['full_name']; ?></td>
                            <td><?php echo $record['department_name']; ?></td>
                            <td><?php echo format_time($record['check_in']); ?></td>
                            <td><?php echo format_time($record['check_out']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo get_status_color($record['status']); ?>">
                                    <?php echo $record['status']; ?>
                                </span>
                            </td>
                            <td><?php echo $record['minutes_late']; ?></td>
                            <td><?php echo number_format($record['work_hours'], 2); ?> hrs</td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="editAttendance(<?php echo $record['id']; ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Attendance Modal -->
<div class="modal fade" id="attendanceModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Attendance Record</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add_attendance">
                    
                    <div class="mb-3">
                        <label class="form-label">Employee</label>
                        <select class="form-control" name="employee_id" required>
                            <option value="">Select Employee</option>
                            <?php foreach ($employees as $emp): ?>
                            <option value="<?php echo $emp['id']; ?>">
                                <?php echo $emp['employee_id'] . ' - ' . $emp['full_name']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" class="form-control" name="date" value="<?php echo $date; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Check In Time</label>
                        <input type="time" class="form-control" name="check_in" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Check Out Time</label>
                        <input type="time" class="form-control" name="check_out">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-control" name="status" required>
                            <option value="Present">Present</option>
                            <option value="Late">Late</option>
                            <option value="Absent">Absent</option>
                            <option value="Rejected">Rejected</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Minutes Late</label>
                        <input type="number" class="form-control" name="minutes_late" value="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#attendanceTable').DataTable({
        pageLength: 10,
        order: [[0, 'asc']]
    });
});

function filterByDate() {
    const date = document.getElementById('dateFilter').value;
    window.location.href = '?date=' + date;
}

function printTable() {
    window.print();
}

function exportToExcel() {
    let csv = "Employee ID,Name,Department,Check In,Check Out,Status,Minutes Late,Work Hours\n";
    $('#attendanceTable tbody tr').each(function() {
        let row = [];
        $(this).find('td').slice(0, -1).each(function() {
            row.push($(this).text());
        });
        csv += row.join(',') + "\n";
    });
    
    let link = document.createElement('a');
    link.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    link.download = 'attendance_' + document.getElementById('dateFilter').value + '.csv';
    link.click();
}
</script>

<?php require_once 'footer.php'; ?>
