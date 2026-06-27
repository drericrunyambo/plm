<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

if (is_logged_in()) {
    if ($_SESSION['user_role'] == 'admin') {
        header("Location: admin/dashboard.php");
    } elseif ($_SESSION['user_role'] == 'manager') {
        header("Location: manager/dashboard.php");
    } elseif ($_SESSION['user_role'] == 'employee') {
        header("Location: employee/dashboard.php");
    }
} else {
    header("Location: login.php");
}
exit();
?>
