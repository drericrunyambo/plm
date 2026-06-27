// Toggle Sidebar
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    if (sidebar.style.display === 'none') {
        sidebar.style.display = 'block';
    } else {
        sidebar.style.display = 'none';
    }
}

// Format time
function formatTime(timeString) {
    if (!timeString) return '-';
    const [hours, minutes] = timeString.split(':');
    return `${hours}:${minutes}`;
}

// Format date
function formatDate(dateString) {
    if (!dateString) return '-';
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: '2-digit',
        day: '2-digit'
    });
}

// Get status badge color
function getStatusColor(status) {
    switch (status) {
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

// Print table
function printTable() {
    window.print();
}

// Export to Excel
function exportToExcel(filename = 'export.csv') {
    let csv = '';
    const table = document.querySelector('table');
    
    if (!table) return;
    
    // Get headers
    const headers = table.querySelectorAll('thead th');
    headers.forEach((header, index) => {
        csv += header.textContent;
        if (index < headers.length - 1) csv += ',';
    });
    csv += '\n';
    
    // Get rows
    const rows = table.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        cells.forEach((cell, index) => {
            csv += '"' + cell.textContent.replace(/"/g, '""') + '"';
            if (index < cells.length - 1) csv += ',';
        });
        csv += '\n';
    });
    
    // Download
    const link = document.createElement('a');
    link.href = 'data:text/csv;charset=utf-8,' + encodeURIComponent(csv);
    link.download = filename;
    link.click();
}

// Confirm delete
function confirmDelete(message = 'Are you sure you want to delete this record?') {
    return confirm(message);
}

// Show notification
function showNotification(message, type = 'info') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.role = 'alert';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    const container = document.querySelector('.page-content');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
        
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
}

// Initialize tooltips
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

// Initialize popovers
function initializePopovers() {
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
}

// Document ready
document.addEventListener('DOMContentLoaded', function() {
    initializeTooltips();
    initializePopovers();
});

// Prevent form double submission
document.addEventListener('submit', function(e) {
    const form = e.target;
    if (form.dataset.submitted === 'true') {
        e.preventDefault();
    } else {
        form.dataset.submitted = 'true';
    }
});
