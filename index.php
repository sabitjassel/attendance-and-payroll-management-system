<?php


include 'config.php';


session_start();


?>


<!DOCTYPE html>
<html lang="en">


<head>


<meta charset="UTF-8">


<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>Dashboard</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


<link rel="stylesheet" href="style.css">


</head>


<body>


<?php include 'sidebar.php'; ?>


<div class="main" id="main">


    <!-- WELCOME CARD -->


    <div class="card-box mb-4">


        <div class="d-flex justify-content-between align-items-center flex-wrap">


            <!-- LEFT -->


            <div>


                <h1
                    style="
                        font-size:58px;
                        font-weight:800;
                        color:#111827;
                    "
                >


                    Welcome back, Admin 👋


                </h1>


                <p
                    style="
                        font-size:24px;
                        color:#6b7280;
                        margin-top:10px;
                    "
                >


                    Manage attendance and payroll with ease.


                </p>


            </div>


            <!-- RIGHT PROFILE -->


            <div
                class="d-flex align-items-center gap-3 mt-3"
            >


                <!-- PROFILE ICON -->


                <div
                    style="
                        width:70px;
                        height:70px;
                        border-radius:50%;
                        background:#dbeafe;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                    "
                >


                    <i
                        class="bi bi-person-fill"
                        style="
                            font-size:35px;
                            color:#2563eb;
                        "
                    ></i>


                </div>


                <!-- ADMIN INFO -->


                <div>


                    <h4 class="mb-1 fw-bold">
                        Admin
                    </h4>


                    <p class="text-muted mb-0">
                        Administrator
                    </p>


                </div>


                <!-- DROPDOWN -->


                <div class="dropdown">


                    <button
                        class="btn"
                        data-bs-toggle="dropdown"
                    >


                        <i class="bi bi-chevron-down"></i>


                    </button>


                    <ul class="dropdown-menu dropdown-menu-end">


                        <!-- PROFILE -->


                        <li>


                            <a
                                class="dropdown-item"
                                href="profile.php"
                            >


                                <i class="bi bi-person me-2"></i>


                                Profile


                            </a>


                        </li>


                        <li>


                            <hr class="dropdown-divider">


                        </li>


                        <!-- LOGOUT -->


                        <li>


                            <a
                                class="dropdown-item text-danger"
                                href="logout.php"
                            >


                                <i class="bi bi-box-arrow-right me-2"></i>


                                Logout


                            </a>


                        </li>


                    </ul>


                </div>


            </div>


        </div>


    </div>


<!-- DASHBOARD CARDS -->


<div class="row g-4">


    <!-- ATTENDANCE CARD -->


    <div class="col-lg-6">


        <div
            class="card-box position-relative overflow-hidden"
            style="
                min-height:240px;
                padding:28px;
                border-radius:24px;
            "
        >


            <!-- TOP ICON -->


            <div
                style="
                    width:60px;
                    height:60px;
                    border-radius:18px;
                    background:#dbeafe;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    margin-bottom:18px;
                "
            >


                <i
                    class="bi bi-calendar-check"
                    style="
                        font-size:28px;
                        color:#2563eb;
                    "
                ></i>


            </div>


            <!-- TITLE -->


            <h1
                style="
                    font-size:34px;
                    font-weight:800;
                    color:#111827;
                    line-height:1.1;
                "
            >


                Attendance
                System


            </h1>


            <!-- DESCRIPTION -->


            <p
                style="
                    font-size:16px;
                    color:#6b7280;
                    margin-top:14px;
                    max-width:380px;
                    line-height:1.5;
                "
            >


                Manage employee attendance records
                quickly and accurately.


            </p>


            <!-- BUTTON -->


            <a
                href="Attendance.php"
                class="btn btn-primary mt-2"
                style="
                    padding:10px 22px;
                    font-size:14px;
                    border-radius:12px;
                    font-weight:600;
                "
            >


                Open Attendance


                <i class="bi bi-arrow-right"></i>


            </a>


            <!-- BG ICON -->


            <i
                class="bi bi-clipboard-check"
                style="
                    position:absolute;
                    right:20px;
                    bottom:5px;
                    font-size:90px;
                    color:#f3f4f6;
                "
            ></i>


        </div>


    </div>


    <!-- PAYROLL CARD -->


    <div class="col-lg-6">


        <div
            class="card-box position-relative overflow-hidden"
            style="
                min-height:240px;
                padding:28px;
                border-radius:24px;
            "
        >


            <!-- TOP ICON -->


            <div
                style="
                    width:60px;
                    height:60px;
                    border-radius:18px;
                    background:#dcfce7;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    margin-bottom:18px;
                "
            >


                <i
                    class="bi bi-cash-stack"
                    style="
                        font-size:28px;
                        color:#16a34a;
                    "
                ></i>


            </div>


            <!-- TITLE -->


            <h1
                style="
                    font-size:34px;
                    font-weight:800;
                    color:#111827;
                    line-height:1.1;
                "
            >


                Payroll
                System


            </h1>


            <!-- DESCRIPTION -->


            <p
                style="
                    font-size:16px;
                    color:#6b7280;
                    margin-top:14px;
                    max-width:380px;
                    line-height:1.5;
                "
            >


                Compute salaries and manage employee
                payroll easily.


            </p>


            <!-- BUTTON -->


            <a
                href="payroll.php"
                class="btn btn-success mt-2"
                style="
                    padding:10px 22px;
                    font-size:14px;
                    border-radius:12px;
                    font-weight:600;
                "
            >


                Open Payroll


                <i class="bi bi-arrow-right"></i>


            </a>


            <!-- BG ICON -->


            <i
                class="bi bi-wallet2"
                style="
                    position:absolute;
                    right:20px;
                    bottom:5px;
                    font-size:90px;
                    color:#f3f4f6;
                "
                ></i>


            </div>


        </div>


    </div>


</div>


<script src="script.js"></script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>