<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';

require_admin();
$user = get_current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.0/dist/chart.min.js"></script>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="sidebar-header">
                <h3><i class="fas fa-clock"></i> Attendance</h3>
                <button class="btn-close-sidebar d-lg-none" onclick="toggleSidebar()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="#managementMenu" data-bs-toggle="collapse">
                        <i class="fas fa-cogs"></i> Management
                        <i class="fas fa-chevron-down float-end"></i>
                    </a>
                    <div class="collapse" id="managementMenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link" href="employees.php">
                                    <i class="fas fa-users"></i> Employees
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="departments.php">
                                    <i class="fas fa-building"></i> Departments
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="positions.php">
                                    <i class="fas fa-briefcase"></i> Positions
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="#attendanceMenu" data-bs-toggle="collapse">
                        <i class="fas fa-check-circle"></i> Attendance
                        <i class="fas fa-chevron-down float-end"></i>
                    </a>
                    <div class="collapse" id="attendanceMenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link" href="attendance.php">
                                    <i class="fas fa-calendar-check"></i> Attendance
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="attendance_logs.php">
                                    <i class="fas fa-list"></i> Attendance Logs
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="leave_requests.php">
                                    <i class="fas fa-calendar-times"></i> Leave Requests
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="overtime.php">
                                    <i class="fas fa-hourglass-end"></i> Overtime
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="#reportsMenu" data-bs-toggle="collapse">
                        <i class="fas fa-file-alt"></i> Reports
                        <i class="fas fa-chevron-down float-end"></i>
                    </a>
                    <div class="collapse" id="reportsMenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link" href="reports_daily.php">
                                    <i class="fas fa-calendar-day"></i> Daily Report
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="reports_weekly.php">
                                    <i class="fas fa-calendar-week"></i> Weekly Report
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="reports_monthly.php">
                                    <i class="fas fa-calendar-alt"></i> Monthly Report
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="reports_department.php">
                                    <i class="fas fa-chart-bar"></i> Department Report
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="reports_employee.php">
                                    <i class="fas fa-user-chart"></i> Employee Report
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="#settingsMenu" data-bs-toggle="collapse">
                        <i class="fas fa-sliders-h"></i> Settings
                        <i class="fas fa-chevron-down float-end"></i>
                    </a>
                    <div class="collapse" id="settingsMenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link" href="holidays.php">
                                    <i class="fas fa-holiday"></i> Holidays
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="attendance_rules.php">
                                    <i class="fas fa-rules"></i> Attendance Rules
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="users.php">
                                    <i class="fas fa-user-cog"></i> Users & Roles
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="system_settings.php">
                                    <i class="fas fa-cog"></i> System Settings
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
            </ul>
        </nav>
        
        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navigation -->
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
                <div class="container-fluid">
                    <button class="btn btn-link d-lg-none" onclick="toggleSidebar()">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <div class="ms-auto d-flex align-items-center gap-3">
                        <div class="search-box d-none d-md-block">
                            <input type="text" class="form-control" placeholder="Search...">
                        </div>
                        
                        <div class="dropdown">
                            <button class="btn btn-link dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> <?php echo $_SESSION['username']; ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="profile.php">
                                    <i class="fas fa-user"></i> Profile
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="../logout.php">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </nav>
            
            <!-- Page Content -->
            <div class="page-content">
