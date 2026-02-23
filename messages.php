<?php
session_start();
include("connection.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// Get received messages
$received_sql = "SELECT m.*, u.full_name AS sender_name
                 FROM messages m
                 JOIN users u ON m.sender_id = u.id
                 WHERE m.receiver_id = $user_id
                 ORDER BY m.sent_at DESC";
$received_result = mysqli_query($conn, $received_sql);

// Get sent messages
$sent_sql = "SELECT m.*, u.full_name AS receiver_name
             FROM messages m
             JOIN users u ON m.receiver_id = u.id
             WHERE m.sender_id = $user_id
             ORDER BY m.sent_at DESC";
$sent_result = mysqli_query($conn, $sent_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Messages</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <aside class="sidebar">
        <ul>
            <?php if ($role == 'teacher'): ?>
                <li><a href="teacher_dashboard.php">🏠 Dashboard</a></li>
				<li><a href="view_appointments.php">📆 View Appointments</a></li>
				<li><a href="manage_students.php">👨‍🎓 Manage Students</a></li>
            
			<?php elseif ($role == 'parent'): ?>
                <li><a href="parent_dashboard.php">🏠 Dashboard</a></li>
				<li><a href="book_appointment.php">📌 Book Appointment</a></li>
				<li><a href="my_appointments.php">📅 My Appointments</a></li>
				<li><a href="view_conference.php">🗂 View Conferences</a></li>
            <?php endif; ?>
            <li><a href="send_message.php">✉️ Send Message</a></li>
            <li><a class="logout-btn" href="logout.php">🔒 Logout</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <h2>📥 Received Messages</h2>
        <div class="message-section">
            <?php if (mysqli_num_rows($received_result) > 0): ?>
                <?php while ($msg = mysqli_fetch_assoc($received_result)): ?>
                    <div class="message-box">
                        <div class="message-meta">From: <strong><?= htmlspecialchars($msg['sender_name']) ?></strong> | <?= $msg['sent_at'] ?></div>
                        <p><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>You have not received any messages.</p>
            <?php endif; ?>
        </div>

        <h2>📤 Sent Messages</h2>
        <div class="message-section">
            <?php if (mysqli_num_rows($sent_result) > 0): ?>
                <?php while ($msg = mysqli_fetch_assoc($sent_result)): ?>
                    <div class="message-box">
                        <div class="message-meta">To: <strong><?= htmlspecialchars($msg['receiver_name']) ?></strong> | <?= $msg['sent_at'] ?></div>
                        <p><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p>You have not sent any messages.</p>
            <?php endif; ?>
        </div>
    </main>
</div>
</body>
</html>
z