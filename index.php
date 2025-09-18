<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
    <img src="img/image.png" alt="School Logo" class="logo">
    <div class="title-section">
        <h2>Student List</h2>
        <a href="add.php" class="add-link">Add New Student</a>
    </div>
</div>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>ID_Number</th>
            <th>Course</th>
            <th>Status</th>
        </tr>
        <?php
        $sql = "SELECT * FROM students";
        $result = $conn->query($sql);

        $counter = 1;

        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $counter++ ?></td>
            <td><?= $row["name"] ?></td>
            <td><?= $row["id_number"] ?></td>
            <td><?= $row["course"] ?></td>
            <td>
                <a href="edit.php?id=<?= $row["id"] ?>">Edit</a>
                <a href="delete.php?id=<?= $row["id"] ?>" onclick="return confirm('Are you sure you want to Delete?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; else: ?>
        <tr><td colspan="5">No records Yet</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>
