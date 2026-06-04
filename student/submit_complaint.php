<?php
session_start();

if(!isset($_SESSION['student_id']))
{
    header("Location: ../login.php");
    exit();
}

include '../db.php';

$message = "";

if(isset($_POST['submit']))
{
    $student_id = $_SESSION['student_id'];

    $title = mysqli_real_escape_string($conn,$_POST['title']);
    $category = mysqli_real_escape_string($conn,$_POST['category']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);

    $count = mysqli_num_rows(
    mysqli_query($conn,"SELECT * FROM complaints")
    );

    $complaint_id = "CMP".str_pad($count + 1,3,"0",STR_PAD_LEFT);

    $image = "";

    if(!empty($_FILES['image']['name']))
    {
        $image = time().'_'.$_FILES['image']['name'];

        move_uploaded_file(
        $_FILES['image']['tmp_name'],
        "../uploads/".$image
        );
    }

    $insert = mysqli_query($conn,"
    INSERT INTO complaints
    (
        complaint_id,
        student_id,
        title,
        category,
        description,
        image
    )
    VALUES
    (
        '$complaint_id',
        '$student_id',
        '$title',
        '$category',
        '$description',
        '$image'
    )
    ");

    if($insert)
    {
        header("Location: dashboard.php");
        exit();
    }
    else
    {
        $message = "
        <div class='alert alert-danger'>
        Failed To Submit Complaint.
        </div>";
    }
}
?>

<!DOCTYPE html>

<html>
<head>

<title>Submit Complaint</title>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="../assets/css/style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container-fluid">

<a class="navbar-brand" href="dashboard.php">
CampusCare
</a>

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

<div class="card shadow p-4">

<h1>
📢 Submit Complaint
</h1>


<?php echo $message; ?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label class="form-label">
Complaint Title
</label>

<select
name="title"
class="form-select"
required>

<option value="">
Select Complaint Title
</option>

<option value="Fan Not Working">Fan Not Working</option>
<option value="Light Not Working">Light Not Working</option>
<option value="WiFi Issue">WiFi Issue</option>
<option value="Water Supply Problem">Water Supply Problem</option>
<option value="Classroom Cleaning Issue">Classroom Cleaning Issue</option>
<option value="Laboratory Equipment Issue">Laboratory Equipment Issue</option>
<option value="Library Issue">Library Issue</option>
<option value="Hostel Maintenance Issue">Hostel Maintenance Issue</option>
<option value="Electrical Problem">Electrical Problem</option>
<option value="Other">Other</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Category
</label>

<select
name="category"
class="form-select"
required>

<option value="">
Select Category
</option>

<option>Classroom</option>
<option>Laboratory</option>
<option>WiFi & Network</option>
<option>Library</option>
<option>Hostel</option>
<option>Water Supply</option>
<option>Electrical</option>
<option>Cleaning & Hygiene</option>
<option>Others</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Description
</label>

<textarea
name="description"
rows="3"
class="form-control"
required></textarea>

</div>

<div class="mb-3">

<label class="form-label">
Upload Photo (Optional)
</label>

<input
type="file"
name="image"
class="form-control">

</div>

<button
type="submit"
name="submit"
class="btn btn-primary">

Submit Complaint

</button>

<a href="dashboard.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
