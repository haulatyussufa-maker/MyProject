<?php
session_start();
include("connection.php");

// Lazima awe logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$message = "";

// Handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $receiver_id = $_POST['receiver_id'];
    $content = trim($_POST['message']);

    if (empty($receiver_id) || empty($content)) {
        $message = "<p style='color:red;'>All fields are required.</p>";
    } else {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $receiver_id, $content);
        if ($stmt->execute()) {
            $message = "<p style='color:green;'>Message sent successfully.</p>";
        } else {
            $message = "<p style='color:red;'>Failed to send message.</p>";
        }
        $stmt->close();
    }
}

// Fetch possible receivers (get opposite role)
$receiver_role = ($role == 'teacher') ? 'parent' : 'teacher';
$result = mysqli_query($conn, "SELECT id, full_name FROM users WHERE role='$receiver_role'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Send Message</title>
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
				<li><a href="view_conference.php">📖 View Conferences</a></li>
            <?php endif; ?>
			<li><a href="send_message.php">✉️ Send Message</a></li>
            <li><a href="messages.php">💬 View Messages</a></li>
            <li><a class="logout-btn" href="logout.php">🔒 Logout</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <form class="form-container" method="POST">
            <h2>Send Message</h2>
            <?= $message ?>
            
            <label>Send To:</label>
            <select name="receiver_id">
                <option value="">-- Select User --</option>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['full_name']) ?></option>
                <?php endwhile; ?>
            </select>

            <label>Message:</label>
            <textarea name="message" placeholder="Type your message here..."></textarea>

            <button type="submit">Send</button>
        </form>
    </main>
</div>
</body>
</html>
