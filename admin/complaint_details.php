<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: ../login.php");
    exit();
}

include '../db.php';

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT complaints.*, students.name
FROM complaints
INNER JOIN students
ON complaints.student_id = students.id
WHERE complaints.id='$id'
");

$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>

<html>
<head>
<title>Complaint Details</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

<h3>Complaint Details</h3>

<hr>

<p><b>Student:</b> <?php echo $row['name']; ?></p>

<p><b>Complaint ID:</b> <?php echo $row['complaint_id']; ?></p>

<p><b>Title:</b> <?php echo $row['title']; ?></p>

<p><b>Category:</b> <?php echo $row['category']; ?></p>

<p><b>Description:</b> <?php echo $row['description']; ?></p>

<p><b>Status:</b> <?php echo $row['status']; ?></p>

<p><b>Date:</b> <?php echo $row['created_at']; ?></p>

<?php if(!empty($row['image'])){ ?>

<img
src="../uploads/<?php echo $row['image']; ?>"
width="300"
class="img-thumbnail">

<?php } ?>

<br><br>

<a href="complaints.php"
class="btn btn-primary">

Back

</a>

</div>

</div>

</body>
</html>
