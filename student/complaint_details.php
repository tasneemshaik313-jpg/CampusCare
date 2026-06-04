<?php
session_start();

if(!isset($_SESSION['student_id']))
{
    header("Location: ../login.php");
    exit();
}

include '../db.php';

$id = $_GET['id'];

$query = mysqli_query($conn,"
SELECT * FROM complaints
WHERE id='$id'
");

$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>

<html>
<head>

<title>Complaint Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

.back-btn{
    display:inline-block;
    background:#ec4899;
    color:white;
    text-decoration:none;

    padding:8px 16px;

    border-radius:8px;

    font-size:14px;
    font-weight:600;
}

.back-btn:hover{
    background:#db2777;
    color:white;
}

</style>
</head>

<body style="background:#e8b4cb;">

<div class="container mt-5">

<div class="card shadow p-4">

<h3>Complaint Details</h3>

<hr>

<p><strong>Complaint ID:</strong> <?php echo $row['complaint_id']; ?></p>

<p><strong>Title:</strong> <?php echo $row['title']; ?></p>

<p><strong>Category:</strong> <?php echo $row['category']; ?></p>

<p><strong>Description:</strong> <?php echo $row['description']; ?></p>

<p><strong>Status:</strong> <?php echo $row['status']; ?></p>

<p><strong>Date:</strong> <?php echo $row['created_at']; ?></p>

<?php if(!empty($row['image'])) { ?>

<p>
<strong>Photo:</strong><br>

<img src="../uploads/<?php echo $row['image']; ?>"
width="300"
class="img-thumbnail">

</p>

<?php } ?>
<a href="my_complaints.php" class="back-btn">
    ← Back
</a


</div>

</div>

</body>
</html>
