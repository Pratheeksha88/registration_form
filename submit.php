<?php
include("db.php");

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$course = $_POST['course'];

$sql = "INSERT INTO students(fullname,email,phone,gender,course)
VALUES ('$fullname','$email','$phone','$gender','$course')";

if($conn->query($sql) === TRUE){
    header("Location: display.php?id=" . $conn->insert_id);
} else {
    echo "Error: " . $conn->error;
}
?>
