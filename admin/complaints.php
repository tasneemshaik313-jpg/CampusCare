<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: ../login.php");
    exit();
}

include '../db.php';

$search = "";

if(isset($_GET['search']))
{
    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $result = mysqli_query($conn,"
    SELECT complaints.*, students.name
    FROM complaints
    INNER JOIN students
    ON complaints.student_id = students.id
    WHERE complaints.complaint_id LIKE '%$search%'
    OR students.name LIKE '%$search%'
    OR complaints.status LIKE '%$search%'
    OR complaints.category LIKE '%$search%'
    ORDER BY complaints.id DESC
    ");
}
else
{
    $result = mysqli_query($conn,"
    SELECT complaints.*, students.name
    FROM complaints
    INNER JOIN students
    ON complaints.student_id = students.id
    ORDER BY complaints.id DESC
    ");
}
?>

<!DOCTYPE html>

<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manage Complaints</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body style="background:#DDD6FE;">

<nav class="navbar navbar-dark bg-dark">

<div class="container-fluid">

<span class="navbar-brand">
CampusCare - Complaints
</span>

<div>

<a href="dashboard.php" class="btn btn-light btn-sm">
Dashboard
</a>

<a href="../logout.php" class="btn btn-danger btn-sm">
Logout
</a>

</div>

</div>

</nav>

<div class="container mt-4">

<div class="card shadow p-4">

<h3 class="mb-4">
All Complaints
</h3>

<form method="GET" class="mb-3">

<div class="row">

<div class="col-md-10">

<input
type="text"
name="search"
class="form-control"
placeholder="Search by Complaint ID, Student Name, Status or Category"
value="<?php echo $search; ?>">

</div>

<div class="col-md-2">

<button
type="submit"
class="btn btn-primary w-100">

Search

</button>

</div>

</div>

</form>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>

<th>Complaint ID</th>
<th>Student</th>
<th>Title</th>
<th>Category</th>
<th>Description</th>
<th>Photo</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['complaint_id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['description']; ?></td>

<td>

<?php
if(!empty($row['image']))
{
?>

<a href="../uploads/<?php echo $row['image']; ?>"
target="_blank"
class="btn btn-info btn-sm">

View

</a>

<?php
}
else
{
    echo "No Photo";
}
?>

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

<a href="update_status.php?id=<?php echo $row['id']; ?>"
class="btn btn-success btn-sm">

Update

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>
