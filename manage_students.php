<?php
session_start();
include("connection.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];
$message = "";

// Handle delete
if (isset($_GET['delete'])) {
    $student_id = $_GET['delete'];
    $delete = mysqli_query($conn, "DELETE FROM students WHERE id = $student_id AND teacher_id = $teacher_id");

    if ($delete) {
        $message = "<span style='color:green;'>Student deleted successfully.</span>";
    } else {
        $message = "<span style='color:red;'>Failed to delete student.</span>";
    }
}

// Fetch students
$query = "SELECT students.*, users.full_name AS parent_name 
          FROM students 
          LEFT JOIN users ON students.parent_id = users.id 
          WHERE students.teacher_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $teacher_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
   <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<aside class="sidebar">
    <h2>Teacher Panel</h2>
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
    <h2>Manage Your Students</h2>
    <div class="message"><?php echo $message; ?></div>

    <table>
        <tr>
            <th>#</th>
            <th>Student Name</th>
            <th>Class</th>
			<th>Parent Name</th>
            <th>Actions</th>
        </tr>

        <?php
        $count = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$count}</td>
                <td>{$row['full_name']}</td>
                <td>{$row['class_name']}</td>
                <td>{$row['parent_name']}</td>
                <td>
                  <a class='button' href='edit_mystudents.php?id={$row['id']}'>Edit</a>
                  <a class='button delete' href='delete_mystudents.php?id={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this student?');\">Delete</a>
                </td>
            </tr>";
            $count++;
        }
        ?>
    </table>
</div>

</body>
</html>
