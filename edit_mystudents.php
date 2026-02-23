<?php
session_start();
include("connection.php");

// Hakikisha ni teacher pekee anayeweza kufikia
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'teacher') {
    header("Location: login.php");
    exit();
}

$teacher_id = $_SESSION['user_id'];
$student_id = $_GET['id'] ?? null;

if (!$student_id) {
    echo "Invalid request.";
    exit();
}

$error = $success = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST["full_name"]);
    $class_name = trim($_POST["class_name"]);

    if (empty($full_name) || empty($class_name)) {
        $error = "All fields are required.";
    } else {
        $stmt = $conn->prepare("UPDATE students SET full_name = ?, class_name = ? WHERE id = ? AND teacher_id = ?");
        $stmt->bind_param("ssii", $full_name, $class_name, $student_id, $teacher_id);

        if ($stmt->execute()) {
            $success = "Student updated successfully.";
        } else {
            $error = "Failed to update student.";
        }
    }
}

// Fetch current student info
$stmt = $conn->prepare("SELECT full_name, class_name FROM students WHERE id = ? AND teacher_id = ?");
$stmt->bind_param("ii", $student_id, $teacher_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo "Student not found or unauthorized.";
    exit();
}

$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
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
		<li><a href="teacher_messages.php">💬 Messages</a></li>
		<li><a class="logout-btn" href="logout.php">🔒 Logout</a></li>
	</ul>
</aside>

<main class="main-content">
    <form method="POST" class="form-container">
	<h2>Edit Student</h2>
	
    <?php if ($error): ?>
        <div class="msg error"><?= htmlspecialchars($error) ?></div>
    <?php elseif ($success): ?>
        <div class="msg success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
        <label for="full_name">Full Name:</label>
        <input type="text" name="full_name" id="full_name" value="<?= htmlspecialchars($student['full_name']) ?>" required>

        <label>Class Name:</label>
        <input type="text" name="class_name" id="class_name" value="<?= htmlspecialchars($student['class_name']) ?>" required>

        <button type="submit" class="btn">Update Student</button>
    </form>
	</main>
</div>

</body>
</html>
