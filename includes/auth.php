<?php
// Authentication Functions

require_once __DIR__ . '/config.php';

// Check if user is logged in
function is_logged_in()
{
    return isset($_SESSION['user_id']) && isset($_SESSION['user_role']);
}

// Check user role
function check_role($required_role)
{
    return is_logged_in() && $_SESSION['user_role'] === $required_role;
}

// Require login
function require_login()
{
    if (!is_logged_in()) {
        header("Location: " . APP_URL . "/login.php");
        exit;
    }
}

// Require admin
function require_admin()
{
    require_login();

    if ($_SESSION['user_role'] !== 'admin') {
        header("Location: " . APP_URL . "/login.php");
        exit;
    }
}

// Require manager or admin
function require_manager()
{
    require_login();

    if (
        $_SESSION['user_role'] !== 'manager' &&
        $_SESSION['user_role'] !== 'admin'
    ) {
        header("Location: " . APP_URL . "/login.php");
        exit;
    }
}

// Require employee
function require_employee()
{
    require_login();

    if ($_SESSION['user_role'] !== 'employee') {
        header("Location: " . APP_URL . "/login.php");
        exit;
    }
}

// Login admin/manager
function login_user($username, $password)
{
    global $conn;

    $stmt = $conn->prepare(
        "SELECT id, username, password, role
         FROM users
         WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];

            return true;
        }
    }

    return false;
}

// Login employee by phone number
function login_employee($phone_number)
{
    global $conn;

    $stmt = $conn->prepare(
        "SELECT id,
                full_name,
                employee_id,
                department_id,
                position,
                shift_type
         FROM employees
         WHERE phone_number = ?
         AND status = 'active'"
    );

    $stmt->bind_param("s", $phone_number);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $employee = $result->fetch_assoc();

        $_SESSION['user_id'] = $employee['id'];
        $_SESSION['user_role'] = 'employee';
        $_SESSION['employee_id'] = $employee['employee_id'];
        $_SESSION['full_name'] = $employee['full_name'];
        $_SESSION['department_id'] = $employee['department_id'];
        $_SESSION['position'] = $employee['position'];
        $_SESSION['shift_type'] = $employee['shift_type'];

        return true;
    }

    return false;
}

// Logout user
function logout_user()
{
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();

    header("Location: " . APP_URL . "/login.php");
    exit;
}

// Get current logged user
function get_current_user_info()
{
    if (!is_logged_in()) {
        return null;
    }

    return [
        'id'          => $_SESSION['user_id'] ?? null,
        'username'    => $_SESSION['username'] ?? null,
        'role'        => $_SESSION['user_role'] ?? null,
        'employee_id' => $_SESSION['employee_id'] ?? null,
        'full_name'   => $_SESSION['full_name'] ?? null
    ];
}
?>