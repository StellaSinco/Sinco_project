<?php
require_once "conn.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$name = $grade = $marks = "";

$stmt = $conn->prepare("SELECT name, class, marks FROM results WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($name, $grade, $marks);
$stmt->fetch();
$stmt->close();

if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $grade = trim($_POST['grade']);
    $marks = $_POST['marks'];

    $stmt = $conn->prepare("UPDATE results SET name=?, class=?, marks=? WHERE id=?");
    $stmt->bind_param("ssii", $name, $grade, $marks, $id);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating record: " . $stmt->error;
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2>Edit Student</h2>
    <form method="post" class="row g-3 mt-3">
        <div class="col-lg-4">
            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required>
        </div>
        <div class="col-lg-3">
            <select name="grade" class="form-control" required>
                <option value="grade6" <?php if($grade=="grade6") echo "selected"; ?>>Grade 6</option>
                <option value="grade7" <?php if($grade=="grade7") echo "selected"; ?>>Grade 7</option>
                <option value="grade8" <?php if($grade=="grade8") echo "selected"; ?>>Grade 8</option>
                <option value="grade9" <?php if($grade=="grade9") echo "selected"; ?>>Grade 9</option>
                <option value="grade10" <?php if($grade=="grade10") echo "selected"; ?>>Grade 10</option>
            </select>
        </div>
        <div class="col-lg-3">
            <input type="number" name="marks" class="form-control" value="<?php echo $marks; ?>" required>
        </div>
        <div class="col-lg-2">
            <button type="submit" name="update" class="btn btn-success w-100">Update</button>
        </div>
    </form>
</div>
</body>
</html>