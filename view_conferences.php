<?php
session_start();
include("connection.php");

// Hakikisha ni admin tu
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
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
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="add_teacher.php">➕ Add Teacher</a></li>
            <li><a href="add_student.php">➕ Add Student</a></li>
            <li><a href="view_students.php">📋 View Students</a></li>
            <li><a href="create_conference.php">📅 Create Conference</a></li>
            <li><a href="view_conferences.php">🗂 View Conferences</a></li>
            <li><a class="logout-btn" href="logout.php">🔒 Logout</a></li>
        </ul>
    </aside>

    <main class="main-content">
        <h2>All Scheduled Conferences</h2>
        <table>
            <tr>
                <th>Title</th>
                <th>Date</th>
                <th>Time</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['date']) ?></td>
                    <td><?= htmlspecialchars($row['start_time']) ?> - <?= htmlspecialchars($row['end_time']) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td style="width:200px;">
                        ✏️<a class="button edit" href="edit_conference.php?id=<?= $row['id'] ?>">Edit</a> |
                        🗑<a class="button delete" href="delete_conference.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?');"> Delete</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </main>
</div>
</body>
</html>
