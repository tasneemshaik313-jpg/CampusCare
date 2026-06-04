<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: ../login.php");
    exit();
}

include '../db.php';

$result = mysqli_query($conn,"
SELECT complaints.*, students.name
FROM complaints
INNER JOIN students
ON complaints.student_id = students.id
WHERE complaints.status='Resolved'
ORDER BY complaints.id DESC
");
?>

<!DOCTYPE html>

<html>
<head>

<title>Resolved Complaints</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4">

<h3>Resolved Complaints</h3>

<table class="table table-bordered">

<tr>

<th>Complaint ID</th>
<th>Student</th>
<th>Title</th>
<th>Category</th>
<th>Status</th>

</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['complaint_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['category']; ?></td>

<td>

<span class="badge bg-success">
Resolved
</span>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>
