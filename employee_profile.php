<?php

session_start();

if(!isset($_SESSION['admin'])){

    header("Location: login.php");

}

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Employee Profile</title>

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
    background:#f5f7fb;
    overflow-x:hidden;
}

/* SIDEBAR */

.sidebar{
    width:260px;
    height:100vh;
    background:white;
    position:fixed;
    left:0;
    top:0;
    border-right:1px solid #e5e7eb;
    padding:20px;
    transition:.3s;
    overflow:hidden;
    z-index:1000;
}

.sidebar.collapsed{
    width:90px;
}

.sidebar.collapsed .logo-text,
.sidebar.collapsed span,
.sidebar.collapsed .menu-title{
    display:none;
}

.sidebar.collapsed a{
    justify-content:center;
}

.sidebar.collapsed .top-logo{
    justify-content:center;
}

.top-logo{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:35px;
}

.logo{
    display:flex;
    align-items:center;
    gap:15px;
}

.logo i{
    font-size:40px;
    color:#2563eb;
}

.logo h4{
    font-weight:700;
    margin:0;
    font-size:28px;
    color:#111827;
}

.toggle-btn{
    border:none;
    background:#eef2ff;
    width:40px;
    height:40px;
    border-radius:10px;
    color:#2563eb;
    font-size:20px;
}

.menu-title{
    font-size:13px;
    color:#9ca3af;
    margin:25px 0 10px;
    text-transform:uppercase;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:15px;
    text-decoration:none;
    color:#374151;
    padding:14px 15px;
    border-radius:14px;
    margin-bottom:10px;
    transition:.3s;
    font-size:16px;
    font-weight:500;
}

.sidebar a:hover,
.sidebar a.active{
    background:#eef2ff;
    color:#2563eb;
}

.sidebar a i{
    font-size:22px;
}

/* MAIN */

.main{
    margin-left:260px;
    padding:30px;
    transition:.3s;
}

.main.expanded{
    margin-left:90px;
}

/* PROFILE CARD */

.profile-card{
    background:white;
    border-radius:28px;
    padding:35px;
    margin-bottom:30px;
    box-shadow:0 4px 15px rgba(0,0,0,.05);
}

.profile-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
}

.profile-left{
    display:flex;
    align-items:center;
    gap:20px;
}

.profile-img{
    width:100px;
    height:100px;
    border-radius:50%;
    object-fit:cover;
}

.employee-name{
    font-size:40px;
    font-weight:700;
    color:#111827;
}

.badge-active{
    background:#dcfce7;
    color:#16a34a;
    padding:8px 16px;
    border-radius:30px;
    font-size:13px;
    font-weight:600;
}

.info-box{
    display:flex;
    gap:40px;
    margin-top:25px;
    flex-wrap:wrap;
}

.info-item h6{
    color:#9ca3af;
    font-size:14px;
}

.info-item h5{
    font-weight:700;
    color:#111827;
}

/* BUTTONS */

.action-buttons{
    display:flex;
    gap:12px;
}

.btn-print{
    background:#2563eb;
    color:white;
    border:none;
    padding:14px 24px;
    border-radius:14px;
    font-weight:600;
    text-decoration:none;
}

.btn-email{
    background:#16a34a;
    color:white;
    border:none;
    padding:14px 24px;
    border-radius:14px;
    font-weight:600;
    text-decoration:none;
}

.btn-print:hover,
.btn-email:hover{
    opacity:.9;
    color:white;
}

/* TABS */

.nav-tabs{
    border:none;
    margin-top:30px;
}

.nav-tabs .nav-link{
    border:none;
    padding:14px 24px;
    color:#6b7280;
    font-weight:600;
    border-radius:14px;
}

.nav-tabs .nav-link.active{
    background:#2563eb;
    color:white;
}

/* CONTENT CARD */

.content-card{
    background:white;
    border-radius:28px;
    padding:35px;
    margin-top:25px;
    box-shadow:0 4px 15px rgba(0,0,0,.05);
}

.section-title{
    font-size:32px;
    font-weight:700;
    margin-bottom:25px;
    color:#111827;
}

/* STATS */

.stats-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:20px;
}

.stat-box{
    background:#f9fafb;
    padding:25px;
    border-radius:20px;
}

.stat-box h6{
    color:#6b7280;
}

.stat-box h2{
    font-size:38px;
    font-weight:700;
    margin-top:10px;
}

/* TABLE */

table{
    width:100%;
}

table thead{
    background:#111827;
    color:white;
}

table thead th{
    padding:16px;
}

table tbody td{
    padding:16px;
    border-bottom:1px solid #e5e7eb;
}

</style>

</head>
<body>

<!-- SIDEBAR -->

<div class="sidebar" id="sidebar">

<div class="top-logo">

<div class="logo">

<i class="bi bi-person-workspace"></i>

<h4 class="logo-text">
Attendance & Payroll
</h4>

</div>

<button class="toggle-btn" id="toggleBtn">

<i class="bi bi-list"></i>

</button>

</div>

<div class="menu-title">Dashboard</div>

<a href="index.php">

<i class="bi bi-grid-fill"></i>

<span>Dashboard</span>

</a>

<div class="menu-title">Attendance</div>

<a href="Attendance.php">

<i class="bi bi-calendar-check"></i>

<span>Attendance</span>

</a>

<div class="menu-title">Payroll</div>

<a href="payroll.php">

<i class="bi bi-wallet2"></i>

<span>Payroll</span>

</a>

<a href="Salary_Advance.php">

<i class="bi bi-cash-stack"></i>

<span>Salary Advance</span>

</a>

<div class="menu-title">Management</div>

<a href="employees.php" class="active">

<i class="bi bi-people"></i>

<span>Employees</span>

</a>

</div>

<!-- MAIN -->

<div class="main" id="main">

<!-- PROFILE CARD -->

<div class="profile-card">

<div class="profile-top">

<div class="profile-left">

<img 
src="https://i.pravatar.cc/150?img=12"
class="profile-img"
>

<div>

<h2 class="employee-name">
Juan Dela Cruz
</h2>

<span class="badge-active">
Active Employee
</span>

</div>

</div>

<!-- ONLY ONE BUTTON SECTION -->

<div class="action-buttons">

<a 
href="print_payslip.php" 
target="_blank"
class="btn-print"
>

<i class="bi bi-printer"></i>

Print Payslip

</a>

<a 
href="mailto:juan@gmail.com?subject=Employee Payslip&body=Hello Juan, your payslip is ready."
class="btn-email"
>

<i class="bi bi-envelope"></i>

Send Payslip

</a>

</div>

</div>

<div class="info-box">

<div class="info-item">

<h6>Employee ID</h6>

<h5>EMP001</h5>

</div>

<div class="info-item">

<h6>Position</h6>

<h5>Payroll Staff</h5>

</div>

<div class="info-item">

<h6>Email</h6>

<h5>juan@gmail.com</h5>

</div>

<div class="info-item">

<h6>Contact</h6>

<h5>09123456789</h5>

</div>

</div>

<!-- TABS -->

<ul class="nav nav-tabs" id="myTab">

<li class="nav-item">

<button 
class="nav-link active"
data-bs-toggle="tab"
data-bs-target="#personal"
>

Personal Information

</button>

</li>

<li class="nav-item">

<button 
class="nav-link"
data-bs-toggle="tab"
data-bs-target="#attendance"
>

Attendance

</button>

</li>

<li class="nav-item">

<button 
class="nav-link"
data-bs-toggle="tab"
data-bs-target="#leaves"
>

Leaves

</button>

</li>

<li class="nav-item">

<button 
class="nav-link"
data-bs-toggle="tab"
data-bs-target="#payroll"
>

Payroll

</button>

</li>

<li class="nav-item">

<button 
class="nav-link"
data-bs-toggle="tab"
data-bs-target="#payslip"
>

Payslip

</button>

</li>

</ul>

</div>

<!-- TAB CONTENT -->

<div class="tab-content">

<!-- PERSONAL -->

<div class="tab-pane fade show active" id="personal">

<div class="content-card">

<h3 class="section-title">
Personal Information
</h3>

<div class="row">

<div class="col-md-6 mb-4">

<h6>Full Name</h6>

<h5>Juan Dela Cruz</h5>

</div>

<div class="col-md-6 mb-4">

<h6>Address</h6>

<h5>Manila, Philippines</h5>

</div>

<div class="col-md-6 mb-4">

<h6>Gender</h6>

<h5>Male</h5>

</div>

<div class="col-md-6 mb-4">

<h6>Age</h6>

<h5>25</h5>

</div>

<div class="col-md-6 mb-4">

<h6>Contact Number</h6>

<h5>09123456789</h5>

</div>

<div class="col-md-6 mb-4">

<h6>Email</h6>

<h5>juan@gmail.com</h5>

</div>

</div>

</div>

</div>

<!-- ATTENDANCE -->

<div class="tab-pane fade" id="attendance">

<div class="content-card">

<h3 class="section-title">
Attendance Summary
</h3>

<div class="stats-grid">

<div class="stat-box">

<h6>Total Working Days</h6>

<h2>26</h2>

</div>

<div class="stat-box">

<h6>Present</h6>

<h2>24</h2>

</div>

<div class="stat-box">

<h6>Late</h6>

<h2>2</h2>

</div>

<div class="stat-box">

<h6>Absent</h6>

<h2>0</h2>

</div>

</div>

</div>

</div>

<!-- LEAVES -->

<div class="tab-pane fade" id="leaves">

<div class="content-card">

<h3 class="section-title">
Leave Information
</h3>

<table class="table">

<thead>

<tr>

<th>Leave Type</th>
<th>Days</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<tr>

<td>Service Incentive Leave</td>
<td>5 Days</td>
<td>Available</td>

</tr>

<tr>

<td>Paternity Leave</td>
<td>7 Days</td>
<td>Unused</td>

</tr>

<tr>

<td>Solo Parent Leave</td>
<td>7 Days</td>
<td>Available</td>

</tr>

<tr>

<td>VAWC Leave</td>
<td>10 Days</td>
<td>Unused</td>

</tr>

</tbody>

</table>

</div>

</div>

<!-- PAYROLL -->

<div class="tab-pane fade" id="payroll">

<div class="content-card">

<h3 class="section-title">
Payroll Summary
</h3>

<div class="stats-grid">

<div class="stat-box">

<h6>Daily Rate</h6>

<h2>₱850</h2>

</div>

<div class="stat-box">

<h6>Gross Salary</h6>

<h2>₱22,100</h2>

</div>

<div class="stat-box">

<h6>Total Deductions</h6>

<h2>₱2,200</h2>

</div>

<div class="stat-box">

<h6>Net Salary</h6>

<h2>₱19,900</h2>

</div>

</div>

</div>

</div>

<!-- PAYSLIP -->

<div class="tab-pane fade" id="payslip">

<div class="content-card">

<h3 class="section-title">
Payslip Information
</h3>

<table class="table">

<thead>

<tr>

<th>Earnings / Deductions</th>
<th>Amount</th>

</tr>

</thead>

<tbody>

<tr>
<td>Basic Salary</td>
<td>₱22,100</td>
</tr>

<tr>
<td>13th Month Pay</td>
<td>₱1,841</td>
</tr>

<tr>
<td>Allowance</td>
<td>₱1,000</td>
</tr>

<tr>
<td>Overtime Pay</td>
<td>₱1,500</td>
</tr>

<tr>
<td>Bonus</td>
<td>₱1,200</td>
</tr>

<tr>
<td>SSS</td>
<td>₱900</td>
</tr>

<tr>
<td>PhilHealth</td>
<td>₱500</td>
</tr>

<tr>
<td>Pag-IBIG</td>
<td>₱200</td>
</tr>

<tr>
<td>Salary Advance</td>
<td>₱600</td>
</tr>

<tr>
<td>Late Deduction</td>
<td>₱100</td>
</tr>

<tr>

<th>NET PAY</th>

<th>₱22,641</th>

</tr>

</tbody>

</table>

</div>

</div>

</div>

</div>

<!-- JS -->

<script>

const toggleBtn = document.getElementById("toggleBtn");
const sidebar = document.getElementById("sidebar");
const main = document.getElementById("main");

toggleBtn.addEventListener("click", ()=>{

    sidebar.classList.toggle("collapsed");

    main.classList.toggle("expanded");

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>