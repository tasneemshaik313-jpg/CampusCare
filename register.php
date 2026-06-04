
<?php
include 'db.php';

$message = "";

if(isset($_POST['register']))
{
    $name = mysqli_real_escape_string($conn,$_POST['name']);
    $roll_no = mysqli_real_escape_string($conn,$_POST['roll_no']);
    $year = mysqli_real_escape_string($conn,$_POST['year']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if($password != $confirm_password)
    {
        $message = "<div class='alert alert-danger'>Passwords do not match!</div>";
    }
    else
    {
        $check = mysqli_query($conn,"
        SELECT * FROM students
        WHERE email='$email'
        OR roll_no='$roll_no'
        ");

        if(mysqli_num_rows($check) > 0)
        {
            $message = "<div class='alert alert-warning'>Email or Roll Number already exists!</div>";
        }
        else
        {
            $hashed_password = password_hash($password,PASSWORD_DEFAULT);

            $insert = mysqli_query($conn,"
            INSERT INTO students
            (name,roll_no,year,email,password)
            VALUES
            ('$name','$roll_no','$year','$email','$hashed_password')
            ");

            if($insert)
            {
                header("Location: login.php");
                exit();
            }
            else
            {
                $message = "<div class='alert alert-danger'>Registration Failed!</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Student Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{

font-family:Arial,sans-serif;

background-image:url('assets/images/register-bg.jpg');

background-size:cover;
background-position:center;
background-repeat:no-repeat;
background-attachment:fixed;

min-height:100vh;
}

/* Center Container */

.register-container{

width:100%;
min-height:100vh;

display:flex;

justify-content:center;

align-items:center;

padding:20px;
}

/* Registration Form */

.register-card{
    width:450px;
    background:rgba(25,55,109,0.92);
color:white;
    padding:25px;
    border-radius:10;
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
}
.register-card h2{

font-size:28px;

font-weight:700;

margin-bottom:15px;
}

/* Labels */

.form-label{

font-weight:600;

margin-bottom:5px;
}

/* Inputs */

.form-control,
.form-select{

height:35px

border-radius:10px;
}

/* Button */

.btn-success{

height:48px;

font-size:18px;

font-weight:600;

border-radius:10px;
}

/* Mobile */

@media(max-width:768px){

.register-card{

width:100%;

max-width:450px;
}

}

</style>



</head>

<body>

<div class="register-container">

<div class="register-card">

<h2 class="text-center" style="color:white;">
 Student Registration
</h2>
<?php echo $message; ?>

<form method="POST">

<div class="mb-2">
<label class="form-label">Full Name</label>

<input
type="text"
name="name"
class="form-control"
required>
</div>

<div class="mb-2">
<label class="form-label">Roll Number</label>

<input
type="text"
name="roll_no"
class="form-control"
required>
</div>

<div class="mb-2">
<label class="form-label">Year</label>

<select
name="year"
class="form-select"
required>

<option value="">Select Year</option>
<option value="1st Year">1st Year</option>
<option value="2nd Year">2nd Year</option>
<option value="3rd Year">3rd Year</option>
<option value="4th Year">4th Year</option>

</select>
</div>

<div class="mb-2">
<label class="form-label">Email Address</label>

<input
type="email"
name="email"
class="form-control"
required>
</div>

<div class="mb-2">
<label class="form-label">Password</label>

<input
type="password"
name="password"
class="form-control"
required>
</div>

<div class="mb-3">
<label class="form-label">Confirm Password</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>
</div>

<button
type="submit"
name="register"
style="
width:220px;
height:50px;
display:block;
margin:20px auto;
background:white;
color:black !important;
border:none;
border-radius:15px;
font-size:20px;
font-weight:700;
">
Register
</button>
</form>

<div class="text-center mt-3">

Already have an account?

<a href="login.php"
style="
color:white !important;
font-weight:bold;
text-decoration:none;
">
Login Here
</a>

</div>

</div>

</div>

</body>
</html>

