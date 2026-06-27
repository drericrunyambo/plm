<?php
$page_title = 'Dashboard';
require_once 'header.php';
require_once '../includes/helpers.php';

$employee_id = $_SESSION['user_id'];
$employee = get_employee($employee_id);

// Handle check in/out
$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'check_in') {
            $result = check_in_employee($employee_id);
            $message = $result['message'];
        } elseif ($_POST['action'] == 'check_out') {
            $result = check_out_employee($employee_id);
            $message = $result['message'];
        }
    }
}

// Get today's attendance
$today = date('Y-m-d');
$query = "SELECT * FROM attendance WHERE employee_id = $employee_id AND date = '$today'";
$result = $conn->query($query);
$today_attendance = $result ? $result->fetch_assoc() : null;

// Get attendance summary for current month
$month_start = date('Y-m-01');
$month_end = date('Y-m-d');
$query = "SELECT 
          COUNT(*) as total_days,
          SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_days,
          SUM(CASE WHEN status = 'Late' THEN 1 ELSE 0 END) as late_days,
          SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent_days
          FROM attendance 
          WHERE employee_id = $employee_id 
          AND date BETWEEN '$month_start' AND '$month_end'";
$result = $conn->query($query);
$summary = $result ? $result->fetch_assoc() : null;

// Get recent attendance
$query = "SELECT * FROM attendance WHERE employee_id = $employee_id ORDER BY date DESC LIMIT 7";
$result = $conn->query($query);
$recent_attendance = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-0"><i class="fas fa-home"></i> Welcome, <?php echo $_SESSION['full_name']; ?></h1>
            <small class="text-muted">Employee ID: <?php echo $_SESSION['employee_id']; ?></small>
        </div>
    </div>
    
    <?php if ($message): ?>
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <!-- Employee Info Cards -->
    <div class="row mb-4">
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="info-card">
                <div class="info-label">Department</div>
                <div class="info-value"><?php echo $employee['department_name']; ?></div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="info-card">
                <div class="info-label">Position</div>
                <div class="info-value"><?php echo $employee['position']; ?></div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="info-card">
                <div class="info-label">Shift Type</div>
                <div class="info-value"><?php echo $employee['shift_type']; ?></div>
            </div>
        </div>
        
        <div class="col-md-6 col-lg-3 mb-3">
            <div class="info-card">
                <div class="info-label">Status</div>
                <div class="info-value">
                    <span class="badge bg-success">Active</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Check In/Out Section -->
    <div class="row mb-4">
        <div class="col-lg-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Today's Attendance</h5>
                </div>
                <div class="card-body text-center">
                    <?php if ($today_attendance): ?>
                        <div class="mb-3">
                            <p class="text-muted">Check In Time</p>
                            <h4><?php echo format_time($today_attendance['check_in']); ?></h4>
                        </div>
                        
                        <?php if ($today_attendance['check_out']): ?>
                        <div class="mb-3">
                            <p class="text-muted">Check Out Time</p>
                            <h4><?php echo format_time($today_attendance['check_out']); ?></h4>
                        </div>
                        
                        <div class="mb-3">
                            <p class="text-muted">Work Hours</p>
                            <h4><?php echo number_format($today_attendance['work_hours'], 2); ?> hrs</h4>
                        </div>
                        <?php else: ?>
                        <form method="POST" class="mt-3">
                            <input type="hidden" name="action" value="check_out">
                            <button type="submit" class="btn btn-danger btn-lg w-100">
                                <i class="fas fa-sign-out-alt"></i> Nasoje Akazi (Check Out)
                            </button>
                        </form>
                        <?php endif; ?>
                        
                        <div class="mt-3">
                            <span class="badge bg-<?php echo get_status_color($today_attendance['status']); ?> p-2">
                                <?php echo $today_attendance['status']; ?>
                            </span>
                        </div>
                    <?php else: ?>
                        <form method="POST">
                            <input type="hidden" name="action" value="check_in">
                            <button type="submit" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-sign-in-alt"></i> Naje ku Kazi (Check In)
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Attendance Summary -->
        <div class="col-lg-6 mb-3">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">This Month's Summary</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <p class="text-muted">Present Days</p>
                            <h4 class="text-success"><?php echo $summary['present_days'] ?? 0; ?></h4>
                        </div>
                        <div class="col-6 mb-3">
                            <p class="text-muted">Late Days</p>
                            <h4 class="text-warning"><?php echo $summary['late_days'] ?? 0; ?></h4>
                        </div>
                        <div class="col-6">
                            <p class="text-muted">Absent Days</p>
                            <h4 class="text-danger"><?php echo $summary['absent_days'] ?? 0; ?></h4>
                        </div>
                        <div class="col-6">
                            <p class="text-muted">Total Days</p>
                            <h4><?php echo $summary['total_days'] ?? 0; ?></h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Attendance -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Attendance (Last 7 Days)</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Check In</th>
                                    <th>Check Out</th>
                                    <th>Status</th>
                                    <th>Work Hours</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_attendance as $record): ?>
                                <tr>
                                    <td><?php echo format_date($record['date']); ?></td>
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
    </div>
</div>

<?php require_once 'footer.php'; ?>
