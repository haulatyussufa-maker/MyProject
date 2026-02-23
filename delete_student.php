<?php
if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $conn = new mysqli("localhost", "root", "mymom", "ptc_system");
    $conn->query("DELETE FROM students WHERE id=$id");
}
header("Location: view_students.php");
exit();
?>
