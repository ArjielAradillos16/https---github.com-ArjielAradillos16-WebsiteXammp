<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $id_number = $_POST["id_number"];
    $course = $_POST["course"]; 

    
    $check = $conn->query("SELECT COUNT(*) as total FROM students");
    $row = $check->fetch_assoc();

    
    if ($row['total'] == 0) {
        $conn->query("ALTER TABLE students AUTO_INCREMENT = 1");
    }

   
    $sql = "INSERT INTO students (name, id_number, course) VALUES ('$name', '$id_number', '$course')";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2 style="text-align:center;">Add New Student</h2>
    <form method="post">
    Name: <input type="text" name="name" required><br><br>
    ID Number: <input type="text" name="id_number" required><br><br>
    Course: <input type="text" name="course" required><br><br>
    <input type="submit" value="Add Student">
</form>
    <div style="text-align:center;"><a href="index.php" class="backlink">Back to Student List</a></div> 
</body>
</html>
