<?php
$page_title = 'Employees';
require_once 'header.php';
require_once '../includes/helpers.php';

$action = $_GET['action'] ?? '';
$employees = get_all_employees();
$departments = get_all_departments();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] == 'add') {
            $employee_id = $_POST['employee_id'];
            $full_name = $_POST['full_name'];
            $phone_number = $_POST['phone_number'];
            $department_id = $_POST['department_id'];
            $position = $_POST['position'];
            $shift_type = $_POST['shift_type'];
            
            $query = "INSERT INTO employees (employee_id, full_name, phone_number, department_id, position, shift_type) 
                     VALUES ('$employee_id', '$full_name', '$phone_number', $department_id, '$position', '$shift_type')";
            
            if ($conn->query($query)) {
                $success = 'Employee added successfully';
                $employees = get_all_employees();
            } else {
                $error = 'Error adding employee: ' . $conn->error;
            }
        } elseif ($_POST['action'] == 'edit') {
            $id = $_POST['id'];
            $full_name = $_POST['full_name'];
            $phone_number = $_POST['phone_number'];
            $department_id = $_POST['department_id'];
            $position = $_POST['position'];
            $shift_type = $_POST['shift_type'];
            
            $query = "UPDATE employees SET full_name='$full_name', phone_number='$phone_number', 
                     department_id=$department_id, position='$position', shift_type='$shift_type' WHERE id=$id";
            
            if ($conn->query($query)) {
                $success = 'Employee updated successfully';
                $employees = get_all_employees();
            } else {
                $error = 'Error updating employee: ' . $conn->error;
            }
        } elseif ($_POST['action'] == 'delete') {
            $id = $_POST['id'];
            $query = "DELETE FROM employees WHERE id=$id";
            
            if ($conn->query($query)) {
                $success = 'Employee deleted successfully';
                $employees = get_all_employees();
            } else {
                $error = 'Error deleting employee: ' . $conn->error;
            }
        }
    }
}

$edit_employee = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $edit_employee = get_employee($id);
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h1 class="mb-0"><i class="fas fa-users"></i> Employees</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#employeeModal">
                <i class="fas fa-plus"></i> Add Employee
            </button>
        </div>
    </div>
    
    <?php if (isset($success)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <?php if (isset($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $error; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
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
                            <th>Status</th>
                            <th>Actions</th>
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
                            <td>
                                <span class="badge bg-<?php echo $emp['status'] == 'active' ? 'success' : 'danger'; ?>">
                                    <?php echo ucfirst($emp['status']); ?>
                                </span>
                            </td>
                            <td>
                                <a href="?action=edit&id=<?php echo $emp['id']; ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $emp['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Employee Modal -->
<div class="modal fade" id="employeeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <?php echo $edit_employee ? 'Edit Employee' : 'Add Employee'; ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="<?php echo $edit_employee ? 'edit' : 'add'; ?>">
                    <?php if ($edit_employee): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_employee['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Employee ID</label>
                        <input type="text" class="form-control" name="employee_id" 
                               value="<?php echo $edit_employee['employee_id'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="full_name" 
                               value="<?php echo $edit_employee['full_name'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" name="phone_number" 
                               value="<?php echo $edit_employee['phone_number'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Department</label>
                        <select class="form-control" name="department_id" required>
                            <option value="">Select Department</option>
                            <?php foreach ($departments as $dept): ?>
                            <option value="<?php echo $dept['id']; ?>" 
                                    <?php echo ($edit_employee && $edit_employee['department_id'] == $dept['id']) ? 'selected' : ''; ?>>
                                <?php echo $dept['department_name']; ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Position</label>
                        <input type="text" class="form-control" name="position" 
                               value="<?php echo $edit_employee['position'] ?? ''; ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Shift Type</label>
                        <select class="form-control" name="shift_type" required>
                            <option value="Fixed" <?php echo ($edit_employee && $edit_employee['shift_type'] == 'Fixed') ? 'selected' : ''; ?>>Fixed</option>
                            <option value="Day" <?php echo ($edit_employee && $edit_employee['shift_type'] == 'Day') ? 'selected' : ''; ?>>Day</option>
                            <option value="Night" <?php echo ($edit_employee && $edit_employee['shift_type'] == 'Night') ? 'selected' : ''; ?>>Night</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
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

<?php if ($edit_employee): ?>
document.addEventListener('DOMContentLoaded', function() {
    new bootstrap.Modal(document.getElementById('employeeModal')).show();
});
<?php endif; ?>
</script>

<?php require_once 'footer.php'; ?>
