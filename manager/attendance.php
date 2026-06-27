<?php
$page_title = 'Attendance';
require_once 'header.php';
require_once '../includes/helpers.php';

$date = $_GET['date'] ?? date('Y-m-d');

// Get all attendance for the date
$query = "SELECT a.*, e.full_name, e.employee_id, d.department_name FROM attendance a
          JOIN employees e ON a.employee_id = e.id
          LEFT JOIN departments d ON e.department_id = d.id
          WHERE a.date = '$date'
          ORDER BY a.check_in DESC";
$result = $conn->query($query);
$today_records = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-0"><i class="fas fa-calendar-check"></i> Attendance</h1>
        </div>
    </div>
    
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
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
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
        $(this).find('td').each(function() {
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
