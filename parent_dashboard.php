<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Parent Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<div class="sidebar">
    <h2>Welcome, Parent</h2>
    <ul>
        <li><a href="book_appointment.php">📝 Book Appointment</a></li>
        <li><a href="my_appointments.php">📅 My Appointments</a></li>
        <li><a href="view_conference.php">🏫 View Conferences</a></li>
		<li><a href="send_message.php">✉️ Send Message</a></li>
        <li><a href="messages.php">💬 View Messages</a></li>
        <li><a class="logout-btn" href="logout.php">🔒 Logout</a></li>
    </ul>
</div>

<div class="main-content">
    <h1>Welcome, <?php echo $_SESSION['full_name']; ?> 👋</h1>

    <div class="cards">
        <div class="card">
            <h3>📝 Book Appointment</h3>
            <p>Schedule a meeting with your child’s teacher.</p>
            <a href="book_appointment.php" class="btn">Book Now</a>
        </div>

        <div class="card">
            <h3>📅 My Appointments</h3>
            <p>View your scheduled and past appointments.</p>
            <a href="my_appointments.php" class="btn">View Appointments</a>
        </div>

        <div class="card">
            <h3>💬 View Conferences</h3>
            <p>Check all upcoming school conferences.</p>
            <a href="view_conference.php" class="btn">View Conferences</a>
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
