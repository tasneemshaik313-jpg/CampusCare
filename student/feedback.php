<?php
session_start();

if(!isset($_SESSION['student_id']))
{
    header("Location: ../login.php");
    exit();
}

include '../db.php';

$message = "";

$complaint_id = "";

if(isset($_GET['id']))
{
    $complaint_id = $_GET['id'];
}

if(isset($_POST['submit']))
{
    $student_id = $_SESSION['student_id'];

    $complaint_id = $_POST['complaint_id'];
    $rating = $_POST['rating'];
    $problem_status = $_POST['problem_status'];

    $feedback = mysqli_real_escape_string(
    $conn,
    $_POST['feedback']
    );

    mysqli_query($conn,"
    INSERT INTO feedback
    (
        student_id,
        complaint_id,
        rating,
        problem_status,
        feedback
    )
    VALUES
    (
        '$student_id',
        '$complaint_id',
        '$rating',
        '$problem_status',
        '$feedback'
    )
    ");

    if($problem_status=="Not Solved")
    {
        mysqli_query($conn,"
        UPDATE complaints
        SET status='Pending'
        WHERE complaint_id='$complaint_id'
        ");
    }

    $message = "
    <div class='alert alert-success'>
    Feedback Submitted Successfully
    </div>";
}
?>

<!DOCTYPE html>

<html>
<head>

<title>Student Feedback</title>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body style="background:#f4f6f9;">

<div class="container mt-5">

<div class="card shadow p-4">

<h3 class="mb-4">
Submit Feedback
</h3>

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Complaint ID
</label>

<input
type="text"
name="complaint_id"
class="form-control"
value="<?php echo $complaint_id; ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">
Rating
</label>

<select
name="rating"
class="form-control"
required>

<option value="5">
5 - Excellent
</option>

<option value="4">
4 - Good
</option>

<option value="3">
3 - Average
</option>

<option value="2">
2 - Poor
</option>

<option value="1">
1 - Very Poor
</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Problem Status
</label>

<select
name="problem_status"
class="form-control"
required>

<option value="Solved">
Solved
</option>

<option value="Not Solved">
Not Solved
</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Feedback
</label>

<textarea
name="feedback"
rows="5"
class="form-control"
required></textarea>

</div>

<button
type="submit"
name="submit"
class="btn btn-success">

Submit Feedback

</button>

<a href="my_complaints.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

</body>
</html>
