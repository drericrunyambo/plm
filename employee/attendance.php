<?php
$page_title = 'Attendance History';
require_once 'header.php';
require_once '../includes/helpers.php';

$employee_id = $_SESSION['user_id'];
$month = $_GET['month'] ?? date('Y-m');

// Get attendance for the month
$start_date = $month . '-01';
$end_date = date('Y-m-t', strtotime($start_date));

$query = "SELECT * FROM attendance 
          WHERE employee_id = $employee_id 
          AND date BETWEEN '$start_date' AND '$end_date'
          ORDER BY date DESC";
$result = $conn->query($query);
$attendance_records = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Get summary
$query = "SELECT 
          COUNT(*) as total_days,
          SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_days,
          SUM(CASE WHEN status = 'Late' THEN 1 ELSE 0 END) as late_days,
          SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent_days,
          SUM(work_hours) as total_hours
          FROM attendance 
          WHERE employee_id = $employee_id 
          AND date BETWEEN '$start_date' AND '$end_date'";
$result = $conn->query($query);
$summary = $result ? $result->fetch_assoc() : null;
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-0"><i class="fas fa-calendar-check"></i> Attendance History</h1>
        </div>
    </div>
    
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h6>Present Days</h6>
                    <h3><?php echo $summary['present_days'] ?? 0; ?></h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <h6>Late Days</h6>
                    <h3><?php echo $summary['late_days'] ?? 0; ?></h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="stat-icon bg-danger">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-content">
                    <h6>Absent Days</h6>
                    <h3><?php echo $summary['absent_days'] ?? 0; ?></h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="stat-icon bg-info">
                    <i class="fas fa-hourglass-end"></i>
                </div>
                <div class="stat-content">
                    <h6>Total Hours</h6>
                    <h3><?php echo number_format($summary['total_hours'] ?? 0, 1); ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mb-3">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <label>Select Month</label>
                    <input type="month" class="form-control" id="monthFilter" value="<?php echo $month; ?>" 
                           onchange="filterByMonth()">
                </div>
                <div class="col-md-8 d-flex align-items-end gap-2">
                    <button class="btn btn-primary" onclick="printTable()">
                        <i class="fas fa-print"></i> Print
                    </button>
                    <button class="btn btn-success" onclick="exportToExcel()">
                        <i class="fas fa-file-excel"></i> Export
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Attendance Records - <?php echo date('F Y', strtotime($start_date)); ?></h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="attendanceTable">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Day</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Status</th>
                            <th>Work Hours</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendance_records as $record): ?>
                        <tr>
                            <td><?php echo format_date($record['date']); ?></td>
                            <td><?php echo date('l', strtotime($record['date'])); ?></td>
                            <td><?php echo format_time($record['check_in']); ?></td>
                            <td><?php echo format_time($record['check_out']); ?></td>
                            <td>
                                <span class="badge bg-<?php echo get_status_color($record['status']); ?>">
                                    <?php echo $record['status']; ?>
                                </span>
                            </td>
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
        pageLength: 15,
        order: [[0, 'desc']]
    });
});

function filterByMonth() {
    const month = document.getElementById('monthFilter').value;
    window.location.href = '?month=' + month;
}

function printTable() {
    window.print();
}

function exportToExcel() {
    let csv = "Date,Day,Check In,Check Out,Status,Work Hours\n";
    $('#attendanceTable tbody tr').each(function() {
        let row = [];
        $(this).find('td').each(function() {
            row.push($(this).text());
        });
        csv += row.join(',') + "\n";
    });
    
    let link = document.createElement('a');
    link.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    link.download = 'attendance_' + document.getElementById('monthFilter').value + '.csv';
    link.click();
}
</script>

<?php require_once 'footer.php'; ?>
