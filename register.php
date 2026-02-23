<?php
include 'connection.php';
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST["full_name"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password = $_POST["password"] ?? '';
    $confirm_password = $_POST["confirm_password"] ?? '';
    $role = 'parent';

    // Validation
    if (empty($full_name)) $errors[] = "Full name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format.";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
    if ($password !== $confirm_password) $errors[] = "Passwords do not match.";

    // Check if email exists
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if ($check->num_rows > 0) $errors[] = "Email already registered.";

    // Register
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $email, $hashed_password, $role);
        if ($stmt->execute()) {
            echo "<p style='color:green;'>Registered successfully. <a href='login.php'>Login</a></p>";
        } else {
            echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
        }
    } else {
        foreach ($errors as $err) echo "<p style='color:red;'>$err</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | PTC System</title>
  <link rel="stylesheet" href="style.css">
  <script>
  function validateForm() {
    const name = document.forms["regForm"]["full_name"].value.trim();
    const email = document.forms["regForm"]["email"].value.trim();
    const pass = document.forms["regForm"]["password"].value;
    const confirm = document.forms["regForm"]["confirm_password"].value;

    if (name === "" || email === "" || pass === "" || confirm === "") {
      alert("Please fill in all fields!");
      return false;
    }

    const emailPattern = /^[^@]+@[^@]+\.[^@]+$/;
    if (!emailPattern.test(email)) {
      alert("Invalid email format.");
      return false;
    }

    if (pass !== confirm) {
      alert("Passwords do not match.");
      return false;
    }

    return true;
  }
</script>
</head>
<body>
  <form class="register-form" name="regForm" method="POST" onsubmit="return validateForm()">
    <h1>Parent Registration</h1>
    <label>Full Name:</label><br>
    <input type="text" name="full_name" required><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br>

    <label>Confirm Password:</label><br>
    <input type="password" name="confirm_password" required><br><br>

    <button type="submit">Register</button>
</form>

</body>
</html>
