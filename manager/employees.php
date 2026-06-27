<?php
$page_title = 'Employees';
require_once 'header.php';
require_once '../includes/helpers.php';

$employees = get_all_employees();
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-0"><i class="fas fa-users"></i> Employees</h1>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="employeesTable">
                    <thead>
                        <tr>
                            <th>Employee ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Department</th>
                            <th>Position</th>
                            <th>Shift Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($employees as $emp): ?>
                        <tr>
                            <td><?php echo $emp['employee_id']; ?></td>
                            <td><?php echo $emp['full_name']; ?></td>
                            <td><?php echo $emp['phone_number']; ?></td>
                            <td><?php echo $emp['department_name']; ?></td>
                            <td><?php echo $emp['position']; ?></td>
                            <td><?php echo $emp['shift_type']; ?></td>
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
    $('#employeesTable').DataTable({
        pageLength: 10,
        order: [[0, 'asc']]
    });
});
</script>

<?php require_once 'footer.php'; ?>
