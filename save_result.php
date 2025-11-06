<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $roll_no = $_POST['roll_no'];
    $name = $_POST['name'];
    $s1 = $_POST['subject1'];
    $s2 = $_POST['subject2'];
    $s3 = $_POST['subject3'];

    $total = $s1 + $s2 + $s3;
    $percentage = ($total / 300) * 100;

    if ($percentage >= 90) $grade = "A+";
    elseif ($percentage >= 75) $grade = "A";
    elseif ($percentage >= 60) $grade = "B";
    elseif ($percentage >= 50) $grade = "C";
    else $grade = "Fail";

    $sql = "INSERT INTO results (roll_no, name, subject1, subject2, subject3, total, percentage, grade)
            VALUES ('$roll_no', '$name', '$s1', '$s2', '$s3', '$total', '$percentage', '$grade')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Result Added Successfully!'); window.location='view_results.php';</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>
