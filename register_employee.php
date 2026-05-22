<?php

include 'config.php';

if(isset($_POST['add_employee'])){

    $employee_id = $_POST['employee_id'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $contact_number = $_POST['contact_number'];
    $address = $_POST['address'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $position = $_POST['position'];
    $daily_rate = $_POST['daily_rate'];

    $profile_image = $_FILES['profile_image']['name'];

    move_uploaded_file(
        $_FILES['profile_image']['tmp_name'],
        "uploads/".$profile_image
    );
    
$employee_id = $_POST['employee_id'];

/* CHECK DUPLICATE EMPLOYEE ID */

$check = mysqli_query($conn, "
    SELECT * FROM employees 
    WHERE employee_id='$employee_id'
");

if(mysqli_num_rows($check) > 0){

    echo "
    <script>
        alert('Employee ID already exists!');
        window.history.back();
    </script>
    ";

    exit();

}
    mysqli_query($conn, "

        INSERT INTO employees
        (
            employee_id,
            fullname,
            email,
            contact_number,
            address,
            gender,
            age,
            position,
            daily_rate,
            profile_image
        )

        VALUES
        (
            '$employee_id',
            '$fullname',
            '$email',
            '$contact_number',
            '$address',
            '$gender',
            '$age',
            '$position',
            '$daily_rate',
            '$profile_image'
        )

    ");

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register Employee</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="style.css">

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main" id="main">

<div class="card-box">

<h1 class="page-title">
    Register Employee
</h1>

<form
    method="POST"
    enctype="multipart/form-data"
    class="row g-4"
>

    <div class="col-md-4">

        <input
            type="text"
            name="employee_id"
            class="form-control"
            placeholder="Employee ID"
            required
        >

    </div>

    <div class="col-md-4">

        <input
            type="text"
            name="fullname"
            class="form-control"
            placeholder="Full Name"
            required
        >

    </div>

    <div class="col-md-4">

        <input
            type="email"
            name="email"
            class="form-control"
            placeholder="Email"
        >

    </div>

    <div class="col-md-4">

        <input
            type="text"
            name="contact_number"
            class="form-control"
            placeholder="Contact Number"
        >

    </div>

    <div class="col-md-4">

        <input
            type="text"
            name="position"
            class="form-control"
            placeholder="Position"
        >

    </div>

    <div class="col-md-4">

        <input
            type="number"
            step="0.01"
            name="daily_rate"
            class="form-control"
            placeholder="Daily Rate"
        >

    </div>

    <div class="col-md-4">

        <select
            name="gender"
            class="form-select"
        >

            <option value="">
                Select Gender
            </option>

            <option>
                Male
            </option>

            <option>
                Female
            </option>

        </select>

    </div>

    <div class="col-md-4">

        <input
            type="number"
            name="age"
            class="form-control"
            placeholder="Age"
        >

    </div>

    <div class="col-md-4">

        <input
            type="file"
            name="profile_image"
            class="form-control"
        >

    </div>

    <div class="col-12">

        <textarea
            name="address"
            class="form-control"
            placeholder="Address"
        ></textarea>

    </div>

    <div class="col-12">

        <button
            type="submit"
            name="add_employee"
            class="btn btn-primary"
        >
            Add Employee
        </button>

    </div>

</form>

</div>

</div>

<script src="script.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<body>

<?php include 'sidebar.php'; ?>

<div class="main" id="main">


</div>

<script src="script.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>