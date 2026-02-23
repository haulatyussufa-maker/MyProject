<?php
session_start();
include("connection.php");

// Hakikisha ni teacher tu anayeweza kufikia
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];
$success_message = "";
$error_message = "";

// Handle approve/decline actions
if (isset($_GET['action'], $_GET['id']) && in_array($_GET['action'], ['approve', 'decline'])) {
    $appointment_id = (int) $_GET['id'];
    $action = $_GET['action'];
    $new_status = $action === 'approve' ? 'approved' : 'declined';

    $stmt = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ? AND teacher_id = ?");
    $stmt->bind_param("sii", $new_status, $appointment_id, $teacher_id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $success_message = "Appointment $new_status successfully.";
    } else {
        $error_message = "Failed to update appointment.";
    }
    $stmt->close();
}

// Fetch all appointments for this teacher
$query = "
SELECT 
    a.id, a.status, a.notes,
    s.full_name AS student_name,
    u.full_name AS parent_name,
    c.title AS conference_title,
    c.date, c.start_time, c.end_time
FROM appointments a
JOIN students s ON s.id = a.student_id
JOIN users u ON u.id = a.parent_id
JOIN conferences c ON a.conference_id = c.id
WHERE a.teacher_id = $teacher_id
ORDER BY c.date DESC, c.start_time DESC
";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Appointments</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <aside class="sidebar">
        <h2>Teacher Panel</h2>
        <ul>
            <li><a href="teacher_dashboard.php">🏠 Dashboard</a></li>
            <li><a href="teacher_view_appointments.php">📅 View Appointments</a></li>
            <li><a href="manage_students.php">🎓 Manage Students</a></li>
            <li><a href="teacher_messages.php">💬 Messages</a></li>
            <li><a class="logout-btn" href="logout.php">🔒 Logout</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <h2>Appointments Requested by Parents</h2>

        <?php if ($success_message): ?>
            <div class="success"><?= $success_message ?></div>
        <?php elseif ($error_message): ?>
            <div class="error"><?= $error_message ?></div>
        <?php endif; ?>

        <table>
            <tr>
                <th>Student</th>
                <th>Parent</th>
                <th>Conference</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Notes</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td><?= htmlspecialchars($row['parent_name']) ?></td>
                    <td><?= htmlspecialchars($row['conference_title']) ?></td>
                    <td><?= htmlspecialchars($row['date']) ?></td>
                    <td><?= htmlspecialchars($row['start_time']) ?> - <?= htmlspecialchars($row['end_time']) ?></td>
                    <td>
                        <?= ucfirst($row['status']) ?><br>
                        <?php if ($row['status'] === 'pending') { ?>
                            <a href="view_appointments.php?action=approve&id=<?= $row['id'] ?>">✅ Approve</a> |
                            <a href="view_appointments.php?action=decline&id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?');">❌ Decline</a>
                        <?php } ?>
                    </td>
                    <td><?= htmlspecialchars($row['notes']) ?></td>
                </tr>
            <?php } ?>
        </table>
    </main>
</div>

</body>
</html>
