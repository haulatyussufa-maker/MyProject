<?php
session_start();
include("connection.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

// Angalia kama ID ya mwanafunzi ipo kwenye URL
if (!isset($_GET['id'])) {
    die("Student ID is missing in the URL.");
}

$student_id = $_GET['id'];

// Fetch current student info
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id = $student_id"));
if (!$student) {
    die("Student not found.");
}

// Fetch parent and teacher options
$parents = mysqli_query($conn, "SELECT id, full_name FROM users WHERE role='parent'");
$teachers = mysqli_query($conn, "SELECT id, full_name FROM users WHERE role='teacher'");

// Handle update
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $class_name = trim($_POST['class_name']);
    $parent_id = $_POST['parent_id'];
    $teacher_id = $_POST['teacher_id'];

    if (empty($full_name) || empty($class_name) || empty($parent_id) || empty($teacher_id)) {
        $message = "<span style='color:red;'>All fields are required.</span>";
    } else {
        $sql = "UPDATE students SET full_name='$full_name', class_name='$class_name', 
                parent_id='$parent_id', teacher_id='$teacher_id' WHERE id=$student_id";
        $query = mysqli_query($conn, $sql);

        if ($query) {
            $message = "<span style='color:green;'>Student updated successfully.</span>";
            // Refresh student data
            $student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id = $student_id"));
        } else {
            $message = "<span style='color:red;'>Error: " . mysqli_error($conn) . "</span>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student - Admin</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
<aside class="sidebar">
    <h1>Admin Panel</h1>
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
    <form method="POST" class="form-container">
	 <h2>Edit Student</h2>
        <label>Full Name:</label>
        <input type="text" name="full_name" value="<?php echo $student['full_name']; ?>" required>

        <label>Class Name:</label>
        <input type="text" name="class_name" value="<?php echo $student['class_name']; ?>" required>

        <label>Parent:</label>
        <select name="parent_id" required>
            <option value="">-- Select Parent --</option>
            <?php while ($p = mysqli_fetch_assoc($parents)) {
                $selected = ($p['id'] == $student['parent_id']) ? "selected" : "";
                echo "<option value='{$p['id']}' $selected>{$p['full_name']}</option>";
            } ?>
        </select>

        <label>Teacher:</label>
        <select name="teacher_id" required>
            <option value="">-- Select Teacher --</option>
            <?php while ($t = mysqli_fetch_assoc($teachers)) {
                $selected = ($t['id'] == $student['teacher_id']) ? "selected" : "";
                echo "<option value='{$t['id']}' $selected>{$t['full_name']}</option>";
            } ?>
        </select>

        <button type="submit" name="submit">Update Student</button>
        <div class="message"><?php echo $message; ?></div>
    </form>
	</main>
</div>

</body>
</html>
