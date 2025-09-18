<?php include 'db.php'; ?>
<?php
$id = $_GET["id"];
$sql = "SELECT * FROM students WHERE id=$id";
$result = $conn->query($sql);
$student = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $id_number = $_POST['id_number'];
    $course = $_POST['course'];

    $sql = "UPDATE students SET name='$name', id_number='$id_number', course='$course' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2 style="text-align:center;">Edit Student</h2>
    <form method="post" style="width: 300px; margin: auto;">
        Name: <input type="text" name="name" value="<?= $student['name'] ?>" required><br><br>
        ID Number: <input type="text" name="id_number" value="<?= $student['id_number'] ?>" required><br><br>
        Course: <input type="text" name="course" value="<?= $student['course'] ?>" required><br><br>
        <input type="submit" value="Update Student">
    </form>
    <div style="text-align:center;"><a href="index.php" class="backlink">Back to List</a></div>
</body>
</html>
