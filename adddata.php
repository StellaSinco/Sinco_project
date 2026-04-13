<?php
require_once "conn.php";

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $grade = trim($_POST['grade']);
    $marks = $_POST['marks'];

    if ($name !== "" && $grade !== "" && is_numeric($marks)) {
        $stmt = $conn->prepare("INSERT INTO results (`name`, `class`, `marks`) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $name, $grade, $marks);

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
    } else {
        echo "Please fill all fields correctly.";
    }
}
$conn->close();
?>