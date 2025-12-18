<?php
include 'db.php';

$id = $_GET['id'];

$sql = "SELECT * FROM record_table WHERE id=$id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name = $_POST['student_name'];
    $father_name = $_POST['father_name'];
    $class = $_POST['class'];
    $section = $_POST['section'];
    $admission_date= $_POST['admission_date'];
    $roll_no = $_POST['roll_no'];

    $update_sql = "UPDATE record_table SET student_name='$student_name', father_name='$father_name', class='$class', section='$section', admission_date='$admission_date', roll_no='$roll_no' WHERE id=$id";

    if ($conn->query($update_sql) === TRUE) {
        echo "Record updated successfully";
    } else {
        echo " Error updating record: " . $conn->error;
    }
}
?>

<form method="POST">
    Student Name: <input type="text" name="student_name" value="<?php echo $user['student_name']; ?>" required><br>
    Father Name: <input type="text" name="father_name" value="<?php echo $user['father_name']; ?>" required><br>
    Class <input type="text" name="class" value="<?php echo $user['class']; ?>" required><br>
    Section: <input type="text" name="section" value="<?php echo $user['section']; ?>" required><br>
    Admission Date: <input type="date" name="admission_date" value="<?php echo $user['admission_date']; ?>" required><br>
    Roll No: <input type="number" name="roll_no" value="<?php echo $user['roll_no']; ?>" required><br>
    <button type="submit">Update</button>
</form>