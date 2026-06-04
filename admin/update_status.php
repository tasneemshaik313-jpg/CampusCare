<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: ../login.php");
    exit();
}

include '../db.php';

if(!isset($_GET['id']))
{
    header("Location: complaints.php");
    exit();
}

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM complaints WHERE id='$id'");
$data = mysqli_fetch_assoc($result);

if(!$data)
{
    die("Complaint Not Found");
}

if(isset($_POST['update']))
{
    $status = $_POST['status'];

    mysqli_query($conn,"
    UPDATE complaints
    SET status='$status'
    WHERE id='$id'
    ");

    header("Location: complaints.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Status</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6f9;">

<div class="container mt-5">

<div class="card shadow p-4">

<h3>Update Complaint Status</h3>

<hr>

<p>
<b>Complaint ID:</b>
<?php echo $data['complaint_id']; ?>
</p>

<p>
<b>Title:</b>
<?php echo $data['title']; ?>
</p>

<p>
<b>Current Status:</b>
<?php echo $data['status']; ?>
</p>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Select New Status
</label>

<select name="status" class="form-control">

<option value="Pending">Pending</option>

<option value="In Progress">In Progress</option>

<option value="Resolved">Resolved</option>

<option value="Closed">Closed</option>

</select>

</div>

<button type="submit"
name="update"
class="btn btn-success">

Update Status

</button>

<a href="complaints.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</body>
</html>