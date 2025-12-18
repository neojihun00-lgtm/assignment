<?php
include 'db.php';
$sql = "SELECT * FROM record_table";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10' cellspacing='0'>

    <tr>
        <th>ID</th>
        <th>Student Name</th>
        <th>Father Name</th>
        <th>Class</th>
        <th>Section</th>
        <th>Admission Date</th>
        <th>Roll No</th>
        <th>Action</th>
    </tr>";

    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>".$row['id']."</td>
            <td>".$row['student_name']."</td>
            <td>".$row['father_name']."</td>
            <td>".$row['class']."</td>
            <td>".$row['section']."</td>
            <td>".$row['admission_date']."</td>
            <td>".$row['roll_no']."</td>
            <td>
            <a href='edit.php?id=".$row['id']."'>Edit</a> | 
             <a href='delete.php?id=".$row['id']."'>Delete</a> 
            </td>
        </tr>";
    }

    echo "</table>";
} else {
    echo "No records found!";
}
?>