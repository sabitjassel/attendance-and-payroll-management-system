<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Admin Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="style.css">

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main" id="main">

    <div class="card-box">

        <!-- TITLE -->

        <h1 class="page-title mb-5">
            Admin Profile
        </h1>

        <!-- PROFILE SECTION -->

        <div class="row align-items-center">

            <!-- LEFT -->

            <div class="col-lg-4 text-center">

                <!-- PROFILE ICON -->

                <div
                    style="
                        width:180px;
                        height:180px;
                        border-radius:50%;
                        background:#dbeafe;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        margin:auto;
                        border:8px solid #eef2ff;
                    "
                >

                    <i
                        class="bi bi-person-fill"
                        style="
                            font-size:90px;
                            color:#2563eb;
                        "
                    ></i>

                </div>

                <!-- ADMIN NAME -->

                <h2
                    class="fw-bold mt-4"
                    style="
                        font-size:40px;
                        color:#111827;
                    "
                >

                    Admin

                </h2>

                <!-- ROLE -->

                <p
                    class="text-muted"
                    style="
                        font-size:20px;
                    "
                >

                    System Administrator

                </p>

            </div>

            <!-- RIGHT -->

            <div class="col-lg-8">

                <div class="row g-4">

                    <!-- FULL NAME -->

                    <div class="col-md-6">

                        <div class="profile-info-card">

                            <p class="profile-label">
                                Full Name
                            </p>

                            <h4 class="profile-value">
                                Admin User
                            </h4>

                        </div>

                    </div>

                    <!-- USERNAME -->

                    <div class="col-md-6">

                        <div class="profile-info-card">

                            <p class="profile-label">
                                Username
                            </p>

                            <h4 class="profile-value">
                                admin
                            </h4>

                        </div>

                    </div>

                    <!-- EMAIL -->

                    <div class="col-md-6">

                        <div class="profile-info-card">

                            <p class="profile-label">
                                Email Address
                            </p>

                            <h4 class="profile-value">
                                admin@gmail.com
                            </h4>

                        </div>

                    </div>

                    <!-- ROLE -->

                    <div class="col-md-6">

                        <div class="profile-info-card">

                            <p class="profile-label">
                                Role
                            </p>

                            <h4 class="profile-value">
                                Administrator
                            </h4>

                        </div>

                    </div>

                    <!-- CONTACT -->

                    <div class="col-md-6">

                        <div class="profile-info-card">

                            <p class="profile-label">
                                Contact Number
                            </p>

                            <h4 class="profile-value">
                                +63 912 345 6789
                            </h4>

                        </div>

                    </div>

                    <!-- STATUS -->

                    <div class="col-md-6">

                        <div class="profile-info-card">

                            <p class="profile-label">
                                Status
                            </p>

                            <h4 class="profile-value text-success">
                                Active
                            </h4>

                        </div>

                    </div>

                </div>

                <!-- BUTTONS -->

                <div class="mt-5 d-flex gap-3">

                    <!-- EDIT PROFILE -->

                    <a
                        href="edit_profile.php"
                        class="btn btn-primary"
                    >

                        <i class="bi bi-pencil-square"></i>

                        Edit Profile

                    </a>

                    <!-- LOGOUT -->

                    <a
                        href="logout.php"
                        class="btn btn-danger"
                    >

                        <i class="bi bi-box-arrow-right"></i>

                        Logout

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- STYLE -->

<style>

.profile-info-card{
    background:#f9fafb;
    border-radius:20px;
    padding:25px;
    border:1px solid #e5e7eb;
}

.profile-label{
    font-size:14px;
    color:#6b7280;
    margin-bottom:10px;
    text-transform:uppercase;
    letter-spacing:1px;
}

.profile-value{
    font-size:24px;
    font-weight:700;
    color:#111827;
}

</style>

<script src="script.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>