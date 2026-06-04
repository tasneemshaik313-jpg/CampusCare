<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: ../login.php");
    exit();
}

include '../db.php';

$students = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT COUNT(*) as total FROM students")
);

$complaints = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT COUNT(*) as total FROM complaints")
);

$pending = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT COUNT(*) as total FROM complaints WHERE status='Pending'")
);

$resolved = mysqli_fetch_assoc(
mysqli_query($conn,"SELECT COUNT(*) as total FROM complaints WHERE status='Resolved'")
);
?>

<!DOCTYPE html>

<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
background:url('../assets/images/admin-bg.png');
background-size:cover;
background-position:center;
background-repeat:no-repeat;
background-attachment:fixed;
background:#BAE6FD;
}

.dashboard-wrapper{
background:rgba(255,255,255,0.90);
backdrop-filter:blur(6px);
padding:25px;
border-radius:20px;
box-shadow:0 10px 25px rgba(0,0,0,0.15);
}

.card-box{
border-radius:15px;
color:white;
padding:25px;
text-align:center;
box-shadow:0 3px 10px rgba(0,0,0,0.1);
transition:0.3s;
}

.card-box:hover{
transform:translateY(-5px);
}

.bg-blue{
background:#6366f1;
}

.bg-green{
background:#22c55e;
}

.bg-orange{
background:#f97316;
}

.bg-red{
background:#ef4444;
}

</style>

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container-fluid">

<span class="navbar-brand">

<i class="fa-solid fa-user-shield"></i>

CampusCare Admin Panel

</span>

<a href="../logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</nav>

<div class="container mt-4">


<div class="welcome-banner mb-4">
    <h2>👋 Welcome Admin</h2>
    <p>Manage complaints, students and reports from one place.</p>
</div>
<div class="row">

<div class="col-md-3 mb-3">

<div class="card-box bg-blue">

<i class="fa-solid fa-users fa-2x"></i>

<h2 class="mt-2">
<?php echo $students['total']; ?>
</h2>

<p>Total Students</p>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card-box bg-green">

<i class="fa-solid fa-file-circle-check fa-2x"></i>

<h2 class="mt-2">
<?php echo $complaints['total']; ?>
</h2>

<p>Total Complaints</p>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card-box bg-orange">

<i class="fa-solid fa-hourglass-half fa-2x"></i>

<h2 class="mt-2">
<?php echo $pending['total']; ?>
</h2>

<p>Pending</p>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="card-box bg-red">

<i class="fa-solid fa-circle-check fa-2x"></i>

<h2 class="mt-2">
<?php echo $resolved['total']; ?>
</h2>

<p>Resolved</p>

</div>

</div>
<div class="welcome-banner mb-5"
style="margin-top:30px;">

<div style="
display:flex;
justify-content:center;
align-items:center;
gap:20px;
flex-wrap:wrap;
margin-top:30px;
">

<a href="complaints.php"
style="
background:#3b82f6;
color:white;
width:150px;
height:60px;
display:flex;
align-items:center;
justify-content:center;
border-radius:15px;
text-decoration:none;
font-size:16px;
font-weight:600;
">
 View Complaints
</a>

<a href="students.php"
style="
background:#22c55e;
color:white;
width:150px;
height:60px;
display:flex;
align-items:center;
justify-content:center;
border-radius:15px;
text-decoration:none;
font-size:18px;
font-weight:600;
">
 View Students
</a>

<a href="reports.php"
style="
background:#c2185b;
color:white;
width:150px;
height:60px;
display:flex;
align-items:center;
justify-content:center;
border-radius:15px;
text-decoration:none;
font-size:18px;
font-weight:600;
">
 Reports
</a>

</div>
<div style="text-align:center;margin-top:30px;">

    <!-- View Complaints button -->

    <!-- View Students button -->

    <!-- Reports button -->

</div>

</div>
</div>

</body>
</html>
