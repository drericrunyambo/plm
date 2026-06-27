# Employee Attendance Management System

A complete, professional Employee Attendance Management System built with PHP 8+, MySQL, Bootstrap 5, Chart.js, and DataTables.

## Features

### System Roles
- **Admin**: Full system access with management capabilities
- **Manager**: View-only access with reporting features
- **Employee**: Personal attendance tracking and reporting

### Core Features
- Multi-role authentication system
- Real-time attendance tracking (Check In/Check Out)
- Automatic attendance status calculation
- Employee management (CRUD operations)
- Department management
- Leave request management
- Attendance reporting and analytics
- PDF and Excel export functionality
- Responsive design for all devices
- Professional HR dashboard UI

### Admin Features
- Dashboard with attendance statistics
- Employee management
- Department management
- Attendance tracking and manual entry
- Leave request approval/rejection
- System settings and configuration
- User and role management
- Comprehensive reporting

### Manager Features
- Dashboard with team overview
- View all employees
- View attendance records
- View leave requests
- Generate and export reports
- Print reports

### Employee Features
- Personal dashboard
- Check In/Check Out functionality
- Attendance history
- Weekly and monthly reports
- Leave request submission
- Personal attendance statistics

## System Requirements

- PHP 8.0 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- XAMPP (for local development)

## Installation

### 1. Extract Project Files
Extract the project files to your XAMPP htdocs directory:
```
C:\xampp\htdocs\attendance-system
```

### 2. Create Database
1. Open phpMyAdmin (http://localhost/phpmyadmin)
2. Create a new database named `attendance_system`
3. Import the database schema:
   - Go to Import tab
   - Select `database/database.sql`
   - Click Import

### 3. Configure Database Connection
Edit `includes/config.php` and update database credentials if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'attendance_system');
```

### 4. Start XAMPP
1. Start Apache and MySQL services
2. Access the system: http://localhost/attendance-system

## Default Login Credentials

### Admin Account
- **Username**: admin
- **Password**: password

### Manager Account
- **Username**: manager
- **Password**: password

### Employee Accounts
- **Phone Numbers**: 
  - 0780000001 (Fabrice Munyaneza)
  - 0780000002 (Alice Uwase)
  - 0780000003 (Jean Bosco)

## Project Structure

```
attendance-system/
├── admin/                    # Admin module pages
│   ├── dashboard.php
│   ├── employees.php
│   ├── attendance.php
│   ├── leave_requests.php
│   └── ...
├── manager/                  # Manager module pages
│   ├── dashboard.php
│   ├── employees.php
│   ├── attendance.php
│   └── ...
├── employee/                 # Employee module pages
│   ├── dashboard.php
│   ├── attendance.php
│   └── ...
├── includes/                 # Core PHP files
│   ├── config.php           # Database configuration
│   ├── auth.php             # Authentication functions
│   └── helpers.php          # Helper functions
├── database/                 # Database files
│   └── database.sql         # Database schema
├── assets/                   # Static assets
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── script.js
│   └── images/
├── login.php                # Login page
├── logout.php               # Logout handler
├── index.php                # Home page
└── README.md
```

## Attendance Rules

### Fixed Schedule Departments
- **Working Hours**: 07:30 AM - 07:30 PM
- **Present**: Check in between 07:30 AM - 07:45 AM
- **Late**: Check in between 07:46 AM - 08:00 AM
- **Rejected**: Check in after 08:00 AM

### Shift Departments
- **Day Shift**: 07:30 AM - 07:30 PM
- **Night Shift**: 07:30 PM - 07:30 AM

## Departments

### Fixed Schedule
- Accounting
- Facturation
- Verification
- Administration

### Shift Based
- Doctors
- Nurses
- Laboratory
- Cleaners
- Receptionists

## Database Tables

- **users**: Admin and manager accounts
- **employees**: Employee information
- **departments**: Department details
- **attendance**: Daily attendance records
- **leave_requests**: Leave request management
- **attendance_rules**: System attendance rules

## Features Usage

### Check In/Check Out
1. Employee logs in with phone number
2. Click "Naje ku Kazi" (Check In) button
3. System automatically calculates attendance status
4. Click "Nasoje Akazi" (Check Out) at end of day

### Generate Reports
1. Navigate to Reports section
2. Select report type (Daily, Weekly, Monthly)
3. Choose date range
4. Export as PDF or Excel

### Manage Leave Requests
1. Employee submits leave request
2. Admin reviews and approves/rejects
3. Manager can view all leave requests

## Customization

### Change Colors
Edit `assets/css/style.css` and modify CSS variables:
```css
:root {
    --primary-color: #667eea;
    --secondary-color: #764ba2;
    --success-color: #28a745;
    --warning-color: #ffc107;
    --danger-color: #dc3545;
}
```

### Add New Departments
1. Go to Admin > Settings > Departments
2. Click "Add Department"
3. Enter department name and type

### Modify Attendance Rules
1. Go to Admin > Settings > Attendance Rules
2. Update start time, grace period, and late limit

## Security Features

- Password hashing using bcrypt
- Session-based authentication
- Role-based access control
- SQL injection prevention
- CSRF protection ready
- Input validation

## Troubleshooting

### Database Connection Error
- Check MySQL is running
- Verify database credentials in `config.php`
- Ensure database `attendance_system` exists

### Login Issues
- Clear browser cookies
- Check database has users table
- Verify user credentials

### Charts Not Displaying
- Check Chart.js library is loaded
- Verify browser console for errors
- Check data is being passed correctly

## Performance Optimization

- DataTables for efficient data handling
- Indexed database queries
- Lazy loading for large datasets
- Optimized CSS and JavaScript

## Browser Support

- Chrome (recommended)
- Firefox
- Safari
- Edge
- Mobile browsers (iOS Safari, Chrome Mobile)

## Support and Maintenance

For issues or feature requests, please check the following:
1. Database connection
2. PHP version compatibility
3. File permissions
4. Browser console for errors

## License

This project is provided as-is for educational and business purposes.

## Version

Version 1.0.0 - Initial Release

---

**Created**: 2024
**Last Updated**: 2024
