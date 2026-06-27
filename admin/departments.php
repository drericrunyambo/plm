<?php
$page_title = 'Departments';
require_once 'header.php';
require_once '../includes/helpers.php';

$departments = get_all_departments();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $dept_name = $_POST['department_name'];
        $type = $_POST['type'];
        
        $insert = "INSERT INTO departments (department_name, type) VALUES ('$dept_name', '$type')";
        if ($conn->query($insert)) {
            $success = 'Department added successfully';
            $departments = get_all_departments();
        }
    } elseif ($_POST['action'] == 'delete') {
        $id = $_POST['id'];
        $delete = "DELETE FROM departments WHERE id = $id";
        if ($conn->query($delete)) {
            $success = 'Department deleted successfully';
            $departments = get_all_departments();
        }
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <h1 class="mb-0"><i class="fas fa-building"></i> Departments</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#departmentModal">
                <i class="fas fa-plus"></i> Add Department
            </button>
        </div>
    </div>
    
    <?php if (isset($success)): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="departmentsTable">
                    <thead>
                        <tr>
                            <th>Department Name</th>
                            <th>Type</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($departments as $dept): ?>
                        <tr>
                            <td><?php echo $dept['department_name']; ?></td>
                            <td>
                                <span class="badge bg-<?php echo $dept['type'] == 'fixed' ? 'info' : 'warning'; ?>">
                                    <?php echo ucfirst($dept['type']); ?>
                                </span>
                            </td>
                            <td>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?php echo $dept['id']; ?>">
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

<!-- Department Modal -->
<div class="modal fade" id="departmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label class="form-label">Department Name</label>
                        <input type="text" class="form-control" name="department_name" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select class="form-control" name="type" required>
                            <option value="fixed">Fixed Schedule</option>
                            <option value="shift">Shift Based</option>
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
    $('#departmentsTable').DataTable({
        pageLength: 10
    });
});
</script>

<?php require_once 'footer.php'; ?>
