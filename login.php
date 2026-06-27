<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $login_type = $_POST['login_type'] ?? 'employee';

    if ($login_type == 'employee') {

        $phone = trim($_POST['phone_number'] ?? '');

        if (login_employee($phone)) {

            header("Location: employee/dashboard.php");
            exit();

        } else {

            $error = "Phone number not found or employee inactive";
        }

    } else {

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (login_user($username, $password)) {

            if ($_SESSION['user_role'] == 'admin') {

                header("Location: admin/dashboard.php");
                exit();

            } elseif ($_SESSION['user_role'] == 'manager') {

                header("Location: manager/dashboard.php");
                exit();
            }

        } else {

            $error = "Invalid username or password";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Attendance Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Segoe UI',sans-serif;
    background:#f4f6f9;
    min-height:100vh;
    display:flex;
    flex-direction:column;
}

/* MAIN */

.main{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:30px;
}

/* CONTAINER */

.auth-container{
    width:100%;
    max-width:1200px;
    min-height:700px;
    background:#fff;
    border-radius:30px;
    overflow:hidden;
    display:flex;
    box-shadow:0 20px 60px rgba(0,0,0,.15);
}

/* LEFT SIDE */

.left-panel{
    width:45%;
    position:relative;
    background:url('https://images.unsplash.com/photo-1584515933487-779824d29309?auto=format&fit=crop&w=1200&q=80')
    center center/cover no-repeat;
}

.left-panel::before{
    content:'';
    position:absolute;
    inset:0;
    background:rgba(0,0,0,.25);
}

.overlay-text{
    position:absolute;
    bottom:40px;
    left:40px;
    color:#fff;
    z-index:2;
}

.overlay-text h2{
    font-size:32px;
    font-weight:700;
}

.overlay-text p{
    margin-top:10px;
    font-size:15px;
}

/* RIGHT SIDE */

.right-panel{
    width:55%;
    background:#fff8f1;
    padding:70px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.system-title{
    color:#888;
    font-size:14px;
    margin-bottom:10px;
}

.right-panel h1{
    font-size:50px;
    font-weight:700;
    margin-bottom:10px;
}

.subtitle{
    color:#666;
    margin-bottom:30px;
}


h3{
    font-size:32px;
    font-weight:700;
    color:#ff8c00;
    text-shadow:0 2px 8px rgba(255,140,0,.25);
}

/* FORM */

.input-group{
    margin-bottom:18px;
}

.input-group-text{
    border-radius:12px 0 0 12px;
    border:1px solid #ddd;
    background:#fff;
}

.form-control{
    height:55px;
    border:1px solid #ddd;
    border-radius:0 12px 12px 0;
}

.form-control:focus{
    box-shadow:none;
    border-color:#ff9d4d;
}

.btn-login{
    width:100%;
    height:55px;
    border:none;
    border-radius:12px;
    background:#111;
    color:#fff;
    font-weight:600;
    margin-top:10px;
    transition:.3s;
}

.btn-login:hover{
    background:#333;
}

/* ACCOUNT TYPE */

.change-account{
    margin-top:20px;
}

.change-account a{
    text-decoration:none;
    color:#444;
    font-weight:500;
}

#accountOptions{
    display:none;
    margin-top:15px;
}

/* FOOTER */

.footer{
    text-align:center;
    padding:15px;
    color:#666;
    font-size:14px;
}

/* MOBILE */

@media(max-width:768px){

    .auth-container{
        flex-direction:column;
    }

    .left-panel{
        width:100%;
        height:250px;
    }

    .right-panel{
        width:100%;
        padding:35px 25px;
    }

    .right-panel h1{
        font-size:35px;
    }

    .overlay-text h2{
        font-size:24px;
    }
}

</style>

</head>
<body>

<main class="main">

<div class="auth-container">

    <div class="left-panel">

        <div class="overlay-text">
            <h2>Polyclinique Lamedicale Ltd</h2>
            <p>
                Manage attendance, leave requests and employee records easily.
            </p>
        </div>

    </div>

    <div class="right-panel">

        <div class="system-title">
           Attendance Management
        </div>

        <h1>Welcome Back</h1>
        <h3>Murakaza neza</h3>

        <p class="subtitle">
            Shyiramo numero ya telephone ubashe gukora attendance.
        </p>

        <?php if($error): ?>
            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <input type="hidden"
                   id="login_type"
                   name="login_type"
                   value="employee">

            <!-- EMPLOYEE -->

            <div id="employeeForm">

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="fas fa-phone"></i>
                    </span>

                    <input type="tel"
                           name="phone_number"
                           class="form-control"
                           placeholder="Enter Phone Number"
                           required>

                </div>

            </div>

            <!-- ADMIN MANAGER -->

            <div id="adminManagerForm" style="display:none;">

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="fas fa-user"></i>
                    </span>

                    <input type="text"
                           name="username"
                           class="form-control"
                           placeholder="Username">

                </div>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>

                    <input type="password"
                           name="password"
                           class="form-control"
                           placeholder="Password">

                </div>

            </div>

            <button type="submit" class="btn-login">
                Login
            </button>

        </form>

        <div class="change-account">

            <a href="#" onclick="toggleAccount();return false;">
                Change Account Type
            </a>

            <div id="accountOptions">

                <select class="form-select"
                        onchange="changeRole(this.value)">

                    <option value="employee">Employee</option>
                    <option value="admin">Admin</option>
                    <option value="manager">Manager</option>

                </select>

            </div>

        </div>

    </div>

</div>

</main>

<footer class="footer">
    © 2026 NYIRINKINDI FABRICE
</footer>

<script>

function toggleAccount()
{
    let box = document.getElementById('accountOptions');

    if(box.style.display === 'block')
    {
        box.style.display = 'none';
    }
    else
    {
        box.style.display = 'block';
    }
}

function changeRole(role)
{
    document.getElementById('login_type').value = role;

    let employeeForm = document.getElementById('employeeForm');
    let adminManagerForm = document.getElementById('adminManagerForm');

    if(role === 'employee')
    {
        employeeForm.style.display = 'block';
        adminManagerForm.style.display = 'none';

        document.querySelector('input[name="phone_number"]').required = true;
        document.querySelector('input[name="username"]').required = false;
        document.querySelector('input[name="password"]').required = false;
    }
    else
    {
        employeeForm.style.display = 'none';
        adminManagerForm.style.display = 'block';

        document.querySelector('input[name="phone_number"]').required = false;
        document.querySelector('input[name="username"]').required = true;
        document.querySelector('input[name="password"]').required = true;
    }
}

</script>

</body>
</html>