<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: ../login.php");
    exit();
}

include '../db.php';

$total_students = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT COUNT(*) AS total FROM students")
);

$total_complaints = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT COUNT(*) AS total FROM complaints")
);

$pending = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT COUNT(*) AS total FROM complaints WHERE status='Pending'")
);

$progress = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT COUNT(*) AS total FROM complaints WHERE status='In Progress'")
);

$resolved = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT COUNT(*) AS total FROM complaints WHERE status='Resolved'")
);

$closed = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT COUNT(*) AS total FROM complaints WHERE status='Closed'")
);
?>

<!DOCTYPE html>

<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Reports</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    background:#D6CCFA;
}

.report-card{
    color:white;
    padding:25px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 3px 10px rgba(0,0,0,0.1);
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container-fluid">

<span class="navbar-brand">
CampusCare Reports
</span>

<div>

<a href="dashboard.php"
class="btn btn-light btn-sm">
Dashboard </a>

<a href="../logout.php"
class="btn btn-danger btn-sm">
Logout </a>

</div>

</div>

</nav>

<div class="container mt-4">

<h2 class="mb-4">
System Reports
</h2>

<div class="row">

<div class="col-md-4 mb-3">
<div class="report-card" style="background:#3B82F6;">
<h3><?php echo $total_students['total']; ?></h3>
<p>Total Students</p>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="report-card" style="background:#10B981;">
<h3><?php echo $total_complaints['total']; ?></h3>
<p>Total Complaints</p>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="report-card" style="background:#F59E0B;">
<h3><?php echo $pending['total']; ?></h3>
<p>Pending Complaints</p>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="report-card" style="background:#06B6D4;">
<h3><?php echo $progress['total']; ?></h3>
<p>In Progress</p>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="report-card" style="background:#8B5CF6;">
<h3><?php echo $resolved['total']; ?></h3>
<p>Resolved Complaints</p>
</div>
</div>

<div class="col-md-4 mb-3">
<div class="report-card" style="background:#6B7280;">
<h3><?php echo $closed['total']; ?></h3>
<p>Closed Complaints</p>
</div>
</div>

</div>


</div>

</body>
</html>
