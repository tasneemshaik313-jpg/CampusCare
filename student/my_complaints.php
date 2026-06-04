<?php
session_start();

if(!isset($_SESSION['student_id']))
{
    header("Location: ../login.php");
    exit();
}

include '../db.php';

$student_id = $_SESSION['student_id'];

$result = mysqli_query($conn,"
SELECT *
FROM complaints
WHERE student_id='$student_id'
ORDER BY id DESC
");
?>

<!DOCTYPE html>

<html>
<head>

<title>My Complaints</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">
<a class="navbar-brand" href="#">
    CampusCare
</a>

</div>
<div>

<a href="dashboard.php"
class="btn btn-light btn-sm me-2">
Dashboard
</a>

<a href="../logout.php"
class="btn btn-light btn-sm">
Logout
</a>

</div>
</nav>


<div class="container mt-4">

<div class="card shadow p-4">

<h3 class="mb-4">
My Complaints
</h3>


<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>Complaint ID</th>
<th>Title</th>
<th>Category</th>
<th>Status</th>
<th>Date</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td>
<?php echo $row['complaint_id']; ?>
</td>

<td>
<?php echo $row['title']; ?>
</td>

<td>
<?php echo $row['category']; ?>
</td>

<td>

<?php

if($row['status']=="Pending")
{
echo "<span class='badge bg-warning'>Pending</span>";
}
elseif($row['status']=="In Progress")
{
echo "<span class='badge bg-primary'>In Progress</span>";
}
elseif($row['status']=="Resolved")
{
echo "<span class='badge bg-success'>Resolved</span>";
}
else
{
echo "<span class='badge bg-secondary'>Closed</span>";
}

?>

</td>

<td>
<?php echo $row['created_at']; ?>
</td>

<td>

<a href="complaint_details.php?id=<?php echo $row['id']; ?>"
class="btn btn-info btn-sm">

View

</a>


<?php
if($row['status']=="Resolved")
{
?>

<a href="feedback.php?id=<?php echo $row['complaint_id']; ?>"
class="btn btn-warning btn-sm">

Give Feedback

</a>

<?php
}
?>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>
