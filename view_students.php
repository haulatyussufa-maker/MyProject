<?php
session_start();
include("connection.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch students with parent and teacher names
$sql = "SELECT s.id, s.full_name AS student_name, s.class_name,
               p.full_name AS parent_name, t.full_name AS teacher_name
        FROM students s
        INNER JOIN users p ON s.parent_id = p.id
        INNER JOIN users t ON s.teacher_id = t.id";

$result = mysqli_query($conn, $sql);
?>



<!DOCTYPE html>
<html>
<head>
  <title>View Students</title>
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

    <div class="view-table">
  <h2>List of Registered Students</h2>

  <table>
    <tr>
      <th>#</th>
      <th>Student Name</th>
      <th>Class</th>
      <th>Parent Name</th>
	  <th>Teacher Name</th>
      <th>Actions</th>
    </tr>
    <?php
    $count = 1;
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$count}</td>
                <td>{$row['student_name']}</td>
                <td>{$row['class_name']}</td>
                <td>{$row['parent_name']}</td>
				<td>{$row['teacher_name']}</td>
                <td>
                  <a class='button' href='edit_student.php?id={$row['id']}'>Edit</a>
                  <a class='button delete' href='delete_student.php?id={$row['id']}' onclick=\"return confirm('Are you sure you want to delete this student?');\">Delete</a>
                </td>
              </tr>";
        $count++;
    }
    ?>
  </table>
  </div>
  </div>
</body>
</html>
