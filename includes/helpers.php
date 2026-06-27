<?php
// Helper Functions

require_once 'config.php';

// Get employee details by ID
function get_employee($employee_id) {
    global $conn;
    $query = "SELECT e.*, d.department_name FROM employees e 
              LEFT JOIN departments d ON e.department_id = d.id 
              WHERE e.id = $employee_id";
    $result = $conn->query($query);
    return $result ? $result->fetch_assoc() : null;
}

// Get all employees
function get_all_employees() {
    global $conn;
    $query = "SELECT e.*, d.department_name FROM employees e 
              LEFT JOIN departments d ON e.department_id = d.id 
              ORDER BY e.full_name";
    $result = $conn->query($query);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Get all departments
function get_all_departments() {
    global $conn;
    $query = "SELECT * FROM departments ORDER BY department_name";
    $result = $conn->query($query);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Get today's attendance
function get_today_attendance() {
    global $conn;
    $today = date('Y-m-d');
    $query = "SELECT a.*, e.full_name, e.employee_id, d.department_name 
              FROM attendance a
              JOIN employees e ON a.employee_id = e.id
              LEFT JOIN departments d ON e.department_id = d.id
              WHERE a.date = '$today'
              ORDER BY a.check_in DESC";
    $result = $conn->query($query);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Get attendance statistics
function get_attendance_stats($date = null) {
    global $conn;
    if (!$date) {
        $date = date('Y-m-d');
    }
    
    $query = "SELECT 
              COUNT(*) as total_employees,
              SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present,
              SUM(CASE WHEN status = 'Late' THEN 1 ELSE 0 END) as late,
              SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent,
              SUM(CASE WHEN status = 'Rejected' THEN 1 ELSE 0 END) as rejected
              FROM attendance WHERE date = '$date'";
    $result = $conn->query($query);
    return $result ? $result->fetch_assoc() : null;
}

// Get attendance rate
function get_attendance_rate($employee_id = null, $days = 30) {
    global $conn;
    $start_date = date('Y-m-d', strtotime("-$days days"));
    $end_date = date('Y-m-d');
    
    $where = "date BETWEEN '$start_date' AND '$end_date'";
    if ($employee_id) {
        $where .= " AND employee_id = $employee_id";
    }
    
    $query = "SELECT 
              COUNT(*) as total_days,
              SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_days
              FROM attendance WHERE $where";
    $result = $conn->query($query);
    $data = $result->fetch_assoc();
    
    if ($data['total_days'] > 0) {
        return round(($data['present_days'] / $data['total_days']) * 100, 2);
    }
    return 0;
}

// Get employee attendance for a date range
function get_employee_attendance($employee_id, $start_date, $end_date) {
    global $conn;
    $query = "SELECT * FROM attendance 
              WHERE employee_id = $employee_id 
              AND date BETWEEN '$start_date' AND '$end_date'
              ORDER BY date DESC";
    $result = $conn->query($query);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Check in employee
function check_in_employee($employee_id) {
    global $conn;
    $today = date('Y-m-d');
    $current_time = date('H:i:s');
    
    // Check if already checked in
    $check = "SELECT id FROM attendance WHERE employee_id = $employee_id AND date = '$today'";
    $result = $conn->query($check);
    
    if ($result && $result->num_rows > 0) {
        return ['success' => false, 'message' => 'Already checked in today'];
    }
    
    // Get employee details
    $emp = get_employee($employee_id);
    $status = 'Present';
    $minutes_late = 0;
    
    // Check attendance rules
    $rule_query = "SELECT * FROM attendance_rules WHERE rule_name = 'Fixed Schedule'";
    $rule_result = $conn->query($rule_query);
    $rule = $rule_result->fetch_assoc();
    
    $start_time = strtotime($rule['start_time']);
    $grace_time = strtotime($rule['start_time']) + ($rule['grace_period'] * 60);
    $late_limit = strtotime($rule['start_time']) + ($rule['late_limit'] * 60);
    $current = strtotime($current_time);
    
    if ($current > $late_limit) {
        $status = 'Rejected';
        $minutes_late = ceil(($current - $start_time) / 60);
    } elseif ($current > $grace_time) {
        $status = 'Late';
        $minutes_late = ceil(($current - $start_time) / 60);
    }
    
    $insert = "INSERT INTO attendance (employee_id, date, check_in, status, minutes_late) 
               VALUES ($employee_id, '$today', '$current_time', '$status', $minutes_late)";
    
    if ($conn->query($insert)) {
        return ['success' => true, 'message' => 'Check in successful', 'status' => $status, 'time' => $current_time];
    }
    return ['success' => false, 'message' => 'Check in failed'];
}

// Check out employee
function check_out_employee($employee_id) {
    global $conn;
    $today = date('Y-m-d');
    $current_time = date('H:i:s');
    
    $update = "UPDATE attendance SET check_out = '$current_time' 
               WHERE employee_id = $employee_id AND date = '$today'";
    
    if ($conn->query($update)) {
        // Calculate work hours
        $query = "SELECT check_in, check_out FROM attendance 
                  WHERE employee_id = $employee_id AND date = '$today'";
        $result = $conn->query($query);
        $row = $result->fetch_assoc();
        
        if ($row['check_in'] && $row['check_out']) {
            $check_in = strtotime($row['check_in']);
            $check_out = strtotime($row['check_out']);
            $work_hours = ($check_out - $check_in) / 3600;
            
            $update_hours = "UPDATE attendance SET work_hours = $work_hours 
                            WHERE employee_id = $employee_id AND date = '$today'";
            $conn->query($update_hours);
        }
        
        return ['success' => true, 'message' => 'Check out successful', 'time' => $current_time];
    }
    return ['success' => false, 'message' => 'Check out failed'];
}

// Get leave requests
function get_leave_requests($employee_id = null, $status = null) {
    global $conn;
    $query = "SELECT lr.*, e.full_name, e.employee_id FROM leave_requests lr
              JOIN employees e ON lr.employee_id = e.id";
    
    $conditions = [];
    if ($employee_id) {
        $conditions[] = "lr.employee_id = $employee_id";
    }
    if ($status) {
        $conditions[] = "lr.status = '$status'";
    }
    
    if (!empty($conditions)) {
        $query .= " WHERE " . implode(" AND ", $conditions);
    }
    
    $query .= " ORDER BY lr.created_at DESC";
    $result = $conn->query($query);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Format time
function format_time($time) {
    if (!$time) return '-';
    return date('H:i', strtotime($time));
}

// Format date
function format_date($date) {
    if (!$date) return '-';
    return date('d-m-Y', strtotime($date));
}

// Get status badge color
function get_status_color($status) {
    switch ($status) {
        case 'Present':
            return 'success';
        case 'Late':
            return 'warning';
        case 'Absent':
        case 'Rejected':
            return 'danger';
        default:
            return 'secondary';
    }
}
?>
