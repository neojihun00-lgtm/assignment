<?php
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name = $_POST['student_name'];
    $father_name = $_POST['father_name'];
    $class = $_POST['class'];
    $section = $_POST['section'];
    $admission_date = $_POST['admission_date'];
    $roll_no = $_POST['roll_no'];
    $sql = "INSERT INTO record_table (student_name, father_name, class, section, admission_date, roll_no)
            VALUES ('$student_name', '$father_name', '$class', '$section', '$admission_date', '$roll_no')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert User Record</title>
</head>
<body>
    <form method="POST">
    
    </form>
</body>
</html>

            