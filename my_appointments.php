<?php
session_start();
include("connection.php");

// Hakikisha ni parent tu anayeweza kufikia
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'parent') {
    header("Location: login.php");
    exit();
}

$parent_id = $_SESSION['user_id'];

// Fetch approved/declined appointments for this parent only
$query = "
SELECT 
    a.status, a.notes,
    t.full_name AS teacher_name,
    c.title AS conference_title,
    c.date, c.start_time, c.end_time
FROM appointments a
JOIN users t ON t.id = a.teacher_id
JOIN conferences c ON c.id = a.conference_id
WHERE a.parent_id = $parent_id
  AND a.status IN ('approved', 'declined')
ORDER BY c.date DESC, c.start_time DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Appointments</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <aside class="sidebar">
        <h2>Parent Panel</h2>
        <ul>
            <li><a href="parent_dashboard.php">🏠 Dashboard</a></li>
            <li><a href="book_appointment.php">📌 Book Appointment</a></li>
            <li><a href="my_appointments.php">📅 My Appointments</a></li>
            <li><a href="view_conference.php">📖 View Conferences</a></li>
			<li><a href="send_message.php">✉️ Send Message</a></li>
            <li><a href="messages.php">💬 View Messages</a></li>
            <li><a class="logout-btn" href="logout.php">🔒 Logout</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <h2>My Approved/Declined Appointments</h2>

        <table>
            <tr>
                <th>Teacher</th>
                <th>Conference</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Notes</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['teacher_name']) ?></td>
                    <td><?= htmlspecialchars($row['conference_title']) ?></td>
                    <td><?= htmlspecialchars($row['date']) ?></td>
                    <td><?= htmlspecialchars($row['start_time']) ?> - <?= htmlspecialchars($row['end_time']) ?></td>
                    <td>
                        <?php if ($row['status'] === 'approved'): ?>
                            <span>✅Approved</span>
                        <?php else: ?>
                            <span>❌Declined</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($row['notes']) ?></td>
                </tr>
            <?php } ?>
        </table>
    </main>
</div>

</body>
</html>
