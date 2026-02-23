<?php
session_start();
include("connection.php");

// Hakikisha ni parent tu
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
    header("Location: login.php");
    exit();
}

// Fetch all conferences
$query = "SELECT * FROM conferences ORDER BY date DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Conferences</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <aside class="sidebar">
        <ul>
            <li><a href="parent_dashboard.php">🏠 Dashboard</a></li>
            <li><a href="book_appointment.php">📌 Book Appointment</a></li>
            <li><a href="my_appointments.php">📅 My Appointments</a></li>
            <li><a href="view_conference.php">🗂 View Conferences</a></li>
			<li><a href="send_message.php">✉️ Send Message</a></li>
            <li><a href="messages.php">💬 View Messages</a></li>
            <li><a class="logout-btn" href="logout.php">🔒 Logout</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <h2>Available Conferences</h2>
        <table>
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Time</th>
                <th>Description</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['date']) ?></td>
                    <td><?= htmlspecialchars($row['start_time']) ?> - <?= htmlspecialchars($row['end_time']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                </tr>
            <?php } ?>
        </table>
    </main>
</div>
</body>
</html>
