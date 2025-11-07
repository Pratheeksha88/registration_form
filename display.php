<?php
include("db.php");
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
<title>Student Details</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Registration Details</h2>

    <p><b>Name:</b> <?php echo $row['fullname']; ?></p>
    <p><b>Email:</b> <?php echo $row['email']; ?></p>
    <p><b>Phone:</b> <?php echo $row['phone']; ?></p>
    <p><b>Gender:</b> <?php echo $row['gender']; ?></p>
    <p><b>Course:</b> <?php echo $row['course']; ?></p>
</div>

</body>
</html>
