<?php require_once "conn.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP CRUD operations with MySQL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.0-beta1/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<section class="container my-5">
    <h1 class="text-center mb-4">PHP CRUD operations with MySQL</h1>

    <!-- Add Student Form -->
    <form action="adddata.php" method="post" class="row g-3 mb-5">
        <div class="col-lg-4">
            <input type="text" name="name" class="form-control" placeholder="Student Name" required>
        </div>
        <div class="col-lg-3">
            <select name="grade" class="form-control" required>
                <option value="">Select a Grade</option>
                <option value="grade6">Grade 6</option>
                <option value="grade7">Grade 7</option>
                <option value="grade8">Grade 8</option>
                <option value="grade9">Grade 9</option>
                <option value="grade10">Grade 10</option>
            </select>
        </div>
        <div class="col-lg-3">
            <input type="number" name="marks" class="form-control" placeholder="Marks" required>
        </div>
        <div class="col-lg-2">
            <button type="submit" name="submit" class="btn btn-primary w-100">Submit</button>
        </div>
    </form>

    <!-- Students Table -->
    <table class="table table-dark table-striped">
        <thead>
            <tr>
                <th>Id</th>
                <th>Student Name</th>
                <th>Grade</th>
                <th>Marks</th>
                <th>Edit</th>
                <th>Delete</th>
                <th>View</th>
            </tr>
        </thead>
        <tbody>
        <?php
        $sql = "SELECT * FROM results";
        if ($result = $conn->query($sql)) {
            while ($row = $result->fetch_assoc()) {
                $Id = $row['id'];
                $Name = htmlspecialchars($row['name']);
                $Grade = htmlspecialchars($row['class']);
                $Marks = $row['marks'];
                ?>
                <tr>
                    <td><?php echo $Id; ?></td>
                    <td><?php echo $Name; ?></td>
                    <td><?php echo $Grade; ?></td>
                    <td><?php echo $Marks; ?></td>
                    <td><a href="updatedata.php?id=<?php echo $Id; ?>" class="btn btn-primary">Edit</a></td>
                    <td><a href="deletedata.php?id=<?php echo $Id; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?');">Delete</a></td>
                    <td>
                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $Id; ?>">View</button>
                    </td>
                </tr>

                <!-- Modal for Viewing Student -->
                <div class="modal fade" id="viewModal<?php echo $Id; ?>" tabindex="-1" aria-labelledby="viewModalLabel<?php echo $Id; ?>" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title" id="viewModalLabel<?php echo $Id; ?>">Student Record</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <p><strong>ID:</strong> <?php echo $Id; ?></p>
                        <p><strong>Name:</strong> <?php echo $Name; ?></p>
                        <p><strong>Grade:</strong> <?php echo $Grade; ?></p>
                        <p><strong>Marks:</strong> <?php echo $Marks; ?></p>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                      </div>
                    </div>
                  </div>
                </div>

                <?php
            }
        }
        ?>
        </tbody>
    </table>
</section>
</body>
</html>