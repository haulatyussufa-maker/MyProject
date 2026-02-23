<?php
session_start();
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, full_name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        $stmt->bind_result($id, $full_name, $hashed_password, $role);
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            $_SESSION["user_id"] = $id;
            $_SESSION["full_name"] = $full_name;
            $_SESSION["role"] = $role;

            if ($role == "admin") {
                header("Location: admin_dashboard.php");
            } elseif ($role == "parent") {
                header("Location: parent_dashboard.php");
            } elseif ($role == "teacher") {
                header("Location: teacher_dashboard.php");
            }
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login | PTC System</title>
  <link rel="stylesheet" href="style.css">
  <script>
    function validateLogin() {
      const email = document.forms["loginForm"]["email"].value;
      const password = document.forms["loginForm"]["password"].value;
      if (email == "" || password == "") {
        alert("Please enter email and password.");
        return false;
      }
      return true;
    }
  </script>
</head>
<body>
  <form class="login-form" name="loginForm" method="POST" onsubmit="return validateLogin()">
    <h2>User Login</h2>

    <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>
	<label>Email:</label><br>
    <input type="email" name="email" placeholder="Email Address" required><br>
    
	<label>Password:</label><br>
	<input type="password" name="password" placeholder="Password" required><br>

	<button type="submit">Login</button>
	<p>Don't have an account? <a href="register.php">Register here</a></p>
  </form>
</body>
</html>
