<?php
require_once 'config.php';

// Check if logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user info
$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$full_name = $_SESSION['full_name'];

// Get basic stats (mock data for foundation)
$total_students = 0;
$total_teachers = 0;

// Simple queries for foundation
$students_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM students");
if ($students_result) {
    $row = mysqli_fetch_assoc($students_result);
    $total_students = $row['count'];
}

$teachers_result = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 'teacher'");
if ($teachers_result) {
    $row = mysqli_fetch_assoc($teachers_result);
    $total_teachers = $row['count'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SJCB School Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="container">
            <div class="logo">SJCB School Management System</div>
        </div>
    </div>
    
    <!-- Navigation -->
    <div class="navbar">
        <div class="container">
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="students.php">Students</a></li>
                <li><a href="attendance.php">Attendance</a></li>
                <li><a href="about.php">About</a></li>
                <li style="margin-left: auto;">
                    <span style="color: white;">Welcome, <?php echo $full_name; ?> (<?php echo ucfirst($role); ?>)</span>
                    <a href="logout.php" style="margin-left: 20px;">Logout</a>
                </li>
            </ul>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="container">
        <h1>Dashboard</h1>
        
        <!-- Quick Stats -->
        <div style="display: flex; gap: 20px; margin: 20px 0; flex-wrap: wrap;">
            <div class="card" style="flex: 1; min-width: 200px;">
                <h3>Total Students</h3>
                <p style="font-size: 36px; color: #3498db;"><?php echo $total_students; ?></p>
            </div>
            
            <div class="card" style="flex: 1; min-width: 200px;">
                <h3>Total Teachers</h3>
                <p style="font-size: 36px; color: #2ecc71;"><?php echo $total_teachers; ?></p>
            </div>
            
            <div class="card" style="flex: 1; min-width: 200px;">
                <h3>Your Role</h3>
                <p style="font-size: 24px; color: #e74c3c;"><?php echo ucfirst($role); ?></p>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="card">
            <h3>Quick Actions</h3>
            <div style="display: flex; gap: 15px; margin-top: 15px; flex-wrap: wrap;">
                <a href="students.php" style="text-decoration: none;">
                    <button>View Students</button>
                </a>
                <a href="attendance.php" style="text-decoration: none;">
                    <button>Mark Attendance</button>
                </a>
                <?php if ($role == 'admin'): ?>
                    <a href="add-student.php" style="text-decoration: none;">
                        <button style="background: #2ecc71;">Add New Student</button>
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="card">
            <h3>Recent Activity</h3>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Activity</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?php echo date('Y-m-d'); ?></td>
                        <td>System login</td>
                        <td><?php echo $full_name; ?></td>
                    </tr>
                    <tr>
                        <td><?php echo date('Y-m-d', strtotime('-1 day')); ?></td>
                        <td>Updated student records</td>
                        <td>Admin User</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>