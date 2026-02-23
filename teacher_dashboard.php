<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="style.css">
  
</head>
<body>
<div class="container">
<aside class="sidebar">
    <h2>Welcome, Teacher</h2>
	<ul>
		<li><a href="teacher_dashboard.php">🏠 Dashboard</a></li>
		<li><a href="view_appointments.php">📆 View Appointments</a></li>
		<li><a href="manage_students.php">👨‍🎓 Manage Students</a></li>
		<li><a href="send_message.php">✉️ Send Message</a></li>
        <li><a href="messages.php">💬 View Messages</a></li>
		<li><a class="logout-btn" href="logout.php">🔒 Logout</a></li>		
	</ul>
</aside>

<main class="main-content">
    <h1>Welcome, <?php echo $_SESSION['full_name']; ?> 👋</h1>

    <div class="cards">
        <div class="card">
            <h3>📆 View Appointments</h3>
            <p>See appointments booked by parents and respond accordingly.</p>
            <a href="view_appointments.php" class="btn">View Appointments</a>
        </div>

        <div class="card">
            <h3>👨‍🎓 Manage Students</h3>
            <p>Review and manage students assigned to you.</p>
            <a href="manage_students.php" class="btn">Manage Students</a>
        </div>

        <div class="card">
            <h3>✉️ Messages</h3>
            <p>Send message to teacher.</p>
            <a href="send_message.php" class="btn">Send Messages</a>
        </div>
		
		<div class="card">
            <h3>💬 Messages</h3>
            <p>View your sent messages and received messages.</p>
            <a href="messages.php" class="btn">View Messages</a>
        </div>
    </div>
</div>
</div>
</body>
</html>
