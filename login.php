<?php
session_start();


if(isset($_POST['login'])){


    $username = $_POST['username'];
    $password = $_POST['password'];


    // SAMPLE ADMIN ACCOUNT


    if($username == "admin" && $password == "admin123"){


        $_SESSION['admin'] = $username;


        header("Location: index.php");


    }else{


        $error = "Invalid Username or Password";


    }


}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>


    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <style>


        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }


        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:#f5f7fb;
            overflow:hidden;
        }


        .bg-shape1{
            position:absolute;
            width:350px;
            height:350px;
            background:#2563eb;
            border-radius:50%;
            top:-100px;
            left:-100px;
            opacity:0.1;
        }


        .bg-shape2{
            position:absolute;
            width:300px;
            height:300px;
            background:#16a34a;
            border-radius:50%;
            bottom:-100px;
            right:-100px;
            opacity:0.1;
        }


        .login-card{
            width:430px;
            background:white;
            border-radius:30px;
            padding:45px;
            box-shadow:0 10px 40px rgba(0,0,0,0.08);
            position:relative;
            z-index:10;
        }


        .logo{
            width:90px;
            height:90px;
            background:#eef2ff;
            border-radius:25px;
            display:flex;
            justify-content:center;
            align-items:center;
            margin:auto;
            margin-bottom:25px;
        }


        .logo i{
            font-size:45px;
            color:#2563eb;
        }


        .login-card h1{
            text-align:center;
            font-size:38px;
            font-weight:700;
            color:#111827;
            margin-bottom:10px;
        }


        .login-card p{
            text-align:center;
            color:#6b7280;
            margin-bottom:35px;
        }


        .form-label{
            font-weight:600;
            margin-bottom:10px;
        }


        .form-control{
            height:55px;
            border-radius:14px;
            border:1px solid #d1d5db;
            padding-left:18px;
        }


        .form-control:focus{
            box-shadow:none;
            border-color:#2563eb;
        }


        .input-group-text{
            border-radius:14px;
        }


        .btn-login{
            width:100%;
            height:55px;
            border:none;
            border-radius:14px;
            background:#2563eb;
            color:white;
            font-size:17px;
            font-weight:600;
            transition:0.3s;
        }


        .btn-login:hover{
            background:#1d4ed8;
        }


        .alert{
            border-radius:14px;
        }


        .demo-account{
            margin-top:25px;
            background:#f3f4f6;
            padding:15px;
            border-radius:14px;
            font-size:14px;
            color:#374151;
            text-align:center;
        }


    </style>


</head>
<body>


<div class="bg-shape1"></div>
<div class="bg-shape2"></div>


<div class="login-card">


    <div class="logo">
        <i class="bi bi-person-workspace"></i>
    </div>


    <h1>Admin Login</h1>


    <p>
        Attendance & Payroll Management System
    </p>


    <?php if(isset($error)){ ?>


        <div class="alert alert-danger">
            <?php echo $error; ?>
        </div>


    <?php } ?>


    <form method="POST">


        <div class="mb-3">


            <label class="form-label">
                Username
            </label>


            <input
                type="text"
                name="username"
                class="form-control"
                placeholder="Enter username"
                required
            >


        </div>


        <div class="mb-4">


            <label class="form-label">
                Password
            </label>


            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter password"
                required
            >


        </div>


        <button type="submit" name="login" class="btn-login">
            <i class="bi bi-box-arrow-in-right"></i>
            Login
        </button>


    </form>


    <div class="demo-account">


   


    </div>


</div>


</body>
</html>
