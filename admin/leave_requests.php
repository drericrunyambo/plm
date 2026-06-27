<?php
$page_title = 'Leave Requests';
require_once 'header.php';
require_once '../includes/helpers.php';

$leave_requests = get_leave_requests();

// Handle leave request approval/rejection
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'approve' || $_POST['action'] == 'reject') {
        $id = $_POST['id'];
        $status = $_POST['action'] == 'approve' ? 'Approved' : 'Rejected';
        
        $update = "UPDATE leave_requests SET status = '$status' WHERE id = $id";
        
        if ($conn->query($update)) {
            $success = 'Leave request ' . strtolower($status) . ' successfully';
            $leave_requests = get_leave_requests();
        } else {
            $error = 'Error: ' . $conn->error;
        }
    }
}
?>

<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-0"><i class="fas fa-calendar-times"></i> Leave Requests</h1>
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
                <table class="table table-hover" id="leaveTable">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Leave Type</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($leave_requests as $leave): ?>
                        <tr>
                            <td><?php echo $leave['full_name']; ?></td>
                            <td><?php echo $leave['leave_type']; ?></td>
                            <td><?php echo format_date($leave['start_date']); ?></td>
                            <td><?php echo format_date($leave['end_date']); ?></td>
                            <td><?php echo substr($leave['reason'], 0, 50); ?></td>
                            <td>
                                <span class="badge bg-<?php 
                                    echo $leave['status'] == 'Approved' ? 'success' : 
                                        ($leave['status'] == 'Rejected' ? 'danger' : 'warning');
                                ?>">
                                    <?php echo $leave['status']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($leave['status'] == 'Pending'): ?>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="approve">
                                    <input type="hidden" name="id" value="<?php echo $leave['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-check"></i> Approve
                                    </button>
                                </form>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="action" value="reject">
                                    <input type="hidden" name="id" value="<?php echo $leave['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-times"></i> Reject
                                    </button>
                                </form>
                                <?php endif; ?>
                            </td>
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
    $('#leaveTable').DataTable({
        pageLength: 10,
        order: [[0, 'asc']]
    });
});
</script>

<?php require_once 'footer.php'; ?>
