<?php
session_start();

if(!isset($_SESSION['student_id']))
{
    header("Location: ../login.php");
    exit();
}

include '../db.php';

$student_id = $_SESSION['student_id'];

$total = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) as total FROM complaints WHERE student_id='$student_id'")
);

$pending = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) as total FROM complaints
WHERE student_id='$student_id'
AND status='Pending'")
);

$progress = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) as total FROM complaints
WHERE student_id='$student_id'
AND status='In Progress'")
);

$resolved = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT COUNT(*) as total FROM complaints
WHERE student_id='$student_id'
AND status='Resolved'")
);

?>

<!DOCTYPE html>
<html>
<head>

<title>Student Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<nav class="navbar navbar-dark bg-dark">

<div class="container-fluid">

<span class="navbar-brand">
CampusCare - Student Panel
</span>

<div class="welcome-banner ">

    <h2>
        👋 Welcome, <?php echo $_SESSION['student_name']; ?>
    </h2>

  
</div>

</div>

</nav>

<div class="container" style="margin-top:70px;">

<div class="row">

<div class="col-md-3 mb-3">

<div class="dashboard-card bg-blue">

<i class="fas fa-file-alt fa-2x mb-3"></i>

<h3>
<?php echo $total['total']; ?>
</h3>

<p>Total Complaints</p>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="dashboard-card bg-orange">
<i class="fas fa-hourglass-start fa-2x mb-3"></i>
<h3>
<?php echo $pending['total']; ?>
</h3>

<p>Pending</p>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="dashboard-card bg-red">
<i class="fas fa-spinner fa-2x mb-3"></i>   

<h3>
<?php echo $progress['total']; ?>
</h3>

<p>In Progress</p>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="dashboard-card bg-green">

<i class="fas fa-check-circle fa-2x mb-3"></i>

<h3>
<?php echo $resolved['total']; ?>
</h3>

<p>Resolved</p>

</div>

</div>

</div>


<div class="d-flex gap-4 justify-content-center mt-4">
    <a href="submit_complaint.php"
       class="btn btn-primary"
       style="
       width:220px;
       height:50px;
       display:flex;
       align-items:center;
       justify-content:center;
       border-radius:12px;
       font-size:16px;
       font-weight:600;
       ">
        <i class="fa fa-plus me-2"></i>
        Submit Complaint
    </a>

       <a href="my_complaints.php"
   class="btn btn-success"
   style="
   width:220px;
   height:50px;
   display:flex;
   align-items:center;
   justify-content:center;
   border-radius:12px;
   font-size:16px;
   font-weight:600;
   ">
    <i class="fa fa-list me-2"></i>
    My Complaints
</a>
    </div>

</div>

</div>

</body>
</html>