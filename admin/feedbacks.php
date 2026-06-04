<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: ../login.php");
    exit();
}

include '../db.php';

$result = mysqli_query($conn,"
SELECT feedback.*, students.name
FROM feedback
INNER JOIN students
ON feedback.student_id = students.id
ORDER BY feedback.id DESC
");
?>

<!DOCTYPE html>

<html>
<head>

<title>Student Feedbacks</title>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body style="background:#f4f6f9;">

<nav class="navbar navbar-dark bg-dark">

<div class="container-fluid">

<span class="navbar-brand">
CampusCare - Student Feedbacks
</span>

<div>

<a href="dashboard.php"
class="btn btn-light btn-sm">

Dashboard

</a>

<a href="../logout.php"
class="btn btn-danger btn-sm">

Logout

</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="card shadow p-4">

<h3 class="mb-4">
Student Feedbacks
</h3>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>ID</th>
<th>Student</th>
<th>Complaint ID</th>
<th>Rating</th>
<th>Problem Status</th>
<th>Feedback</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>
<?php echo $row['id']; ?>
</td>

<td>
<?php echo $row['name']; ?>
</td>

<td>
<?php echo $row['complaint_id']; ?>
</td>

<td>
<?php echo $row['rating']; ?>/5
</td>

<td>

<?php

if($row['problem_status']=="Solved")
{
echo "<span class='badge bg-success'>Solved</span>";
}
else
{
echo "<span class='badge bg-danger'>Not Solved</span>";
}

?>

</td>

<td>
<?php echo $row['feedback']; ?>
</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>
