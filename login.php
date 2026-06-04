<?php
session_start();
include 'db.php';

$message = "";

if(isset($_POST['login']))
{
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if($role == "student")
    {
        $query = mysqli_query($conn,
        "SELECT * FROM students WHERE email='$email'");

        if(mysqli_num_rows($query) > 0)
        {
            $student = mysqli_fetch_assoc($query);

            if(password_verify($password,$student['password']))
            {
                $_SESSION['student_id'] = $student['id'];
                $_SESSION['student_name'] = $student['name'];

                header("Location: student/dashboard.php");
                exit();
            }
            else
            {
                $message = "<div class='alert alert-danger'>Invalid Password!</div>";
            }
        }
        else
        {
            $message = "<div class='alert alert-danger'>Student Not Found!</div>";
        }
    }

    elseif($role == "admin")
    {
        $query = mysqli_query($conn,
        "SELECT * FROM admin
        WHERE username='$email'
        AND password='$password'");

        if(mysqli_num_rows($query) > 0)
        {
            $_SESSION['admin'] = $email;

            header("Location: admin/dashboard.php");
            exit();
        }
        else
        {
            $message = "<div class='alert alert-danger'>Invalid Admin Credentials!</div>";
        }
    }
}
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CampusCare Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
font-family:Arial,sans-serif;

background:url('assets/images/login-bg.jpg');
background-size:cover;
background-position:center;
background-repeat:no-repeat;
background-attachment:fixed;

min-height:100vh;
}

.login-container{
min-height:100vh;
display:flex;
justify-content:center;
align-items:center;
padding:20px;
}

.login-card{
width:430px;

background:rgba(173,216,230,0.95);
padding:30px;

border-radius:25px;

box-shadow:0 15px 40px rgba(0,0,0,0.25);

backdrop-filter:blur(8px);
}

.login-card h2{
font-weight:700;
margin-bottom:20px;
color:#4b0082;
}

.form-label{
color:#4b0082;
font-weight:600;
}

.form-control,
.form-select{
height:45px;
border-radius:10px;
}

.btn-login{
    background:#ffffff;
    color:#4b0082;

    width:180px;

    height:40px;

    font-size:15px;

    font-weight:700;

    border:none;

    border-radius:12px;

    display:block;

    margin:auto;
}


.btn-login:hover{
background:#f5f5f5;
color:#4b0082;
}
.login-card a{
color:#800080 ;
font-weight:700;
text-decoration:none;
}


@media(max-width:768px){

.login-card{
width:100%;
max-width:430px;
}

}

</style>
</head>

<body>

<div class="login-container">

<div class="login-card">

<h2 class="text-center">
🔐 CampusCare Login
</h2>

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">

<label class="form-label">
Login As
</label>

<select
name="role"
class="form-select"
required>

<option value="">
Select Role
</option>

<option value="student">
🎓 Student
</option>

<option value="admin">
👨‍💼 Admin
</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Email / Username
</label>

<input
type="text"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">
Password
</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
type="submit"
name="login"
class="btn btn-login ">

Login

</button>

</form>

<div class="text-center mt-3">

Don't have an account?

<a href="register.php" class="register-link">
Register Here
</a>

</div>

</div>

</div>

</body>
</html>
