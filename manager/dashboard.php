<?php
$page_title = 'Dashboard';
require_once 'header.php';
require_once '../includes/helpers.php';

$stats = get_attendance_stats();
$today_attendance = get_today_attendance();
$employees = get_all_employees();
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-0"><i class="fas fa-chart-line"></i> Dashboard</h1>
            <small class="text-muted">Welcome back, <?php echo $_SESSION['username']; ?>!</small>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="stat-card">
                <div class="stat-icon bg-primary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <h6>Total Employees</h6>
                    <h3><?php echo count($employees); ?></h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="stat-card">
                <div class="stat-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-content">
                    <h6>Present Today</h6>
                    <h3><?php echo $stats['present'] ?? 0; ?></h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="stat-card">
                <div class="stat-icon bg-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <h6>Late Today</h6>
                    <h3><?php echo $stats['late'] ?? 0; ?></h3>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="stat-card">
                <div class="stat-icon bg-danger">
                    <i class="fas fa-times-circle"></i>
                </div>
                <div class="stat-content">
                    <h6>Absent Today</h6>
                    <h3><?php echo $stats['absent'] ?? 0; ?></h3>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Row -->
    <div class="row mb-4">
        <div class="col-lg-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Attendance Overview</h5>
                </div>
                <div class="card-body">
                    <canvas id="attendanceChart"></canvas>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Attendance Status</h5>
                </div>
                <div class="card-body">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Today's Attendance Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Today's Attendance</h5>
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
                                <?php foreach ($today_attendance as $record): ?>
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
    </div>
</div>

<script>
// Attendance Overview Chart
const attendanceCtx = document.getElementById('attendanceChart').getContext('2d');
new Chart(attendanceCtx, {
    type: 'bar',
    data: {
        labels: ['Present', 'Late', 'Absent', 'Rejected'],
        datasets: [{
            label: 'Attendance',
            data: [
                <?php echo $stats['present'] ?? 0; ?>,
                <?php echo $stats['late'] ?? 0; ?>,
                <?php echo $stats['absent'] ?? 0; ?>,
                <?php echo $stats['rejected'] ?? 0; ?>
            ],
            backgroundColor: ['#28a745', '#ffc107', '#dc3545', '#6c757d']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        }
    }
});

// Status Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Present', 'Late', 'Absent', 'Rejected'],
        datasets: [{
            data: [
                <?php echo $stats['present'] ?? 0; ?>,
                <?php echo $stats['late'] ?? 0; ?>,
                <?php echo $stats['absent'] ?? 0; ?>,
                <?php echo $stats['rejected'] ?? 0; ?>
            ],
            backgroundColor: ['#28a745', '#ffc107', '#dc3545', '#6c757d']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' }
        }
    }
});

// Initialize DataTable
$(document).ready(function() {
    $('#attendanceTable').DataTable({
        pageLength: 10,
        order: [[0, 'asc']]
    });
});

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
    link.download = 'attendance_' + new Date().toISOString().split('T')[0] + '.csv';
    link.click();
}
</script>

<?php require_once 'footer.php'; ?>
