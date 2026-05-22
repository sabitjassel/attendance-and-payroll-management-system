<?php
include 'config.php';




$id = $_GET['id'];




$query = mysqli_query($conn,"
    SELECT *
    FROM employees
    WHERE id='$id'
");




$employee = mysqli_fetch_assoc($query);




/* DATABASE EMPLOYEE ID */




$employee_db_id = $employee['id'];




/* ATTENDANCE QUERY */




$attendance_query = mysqli_query($conn,"
    SELECT *
    FROM attendance
    WHERE employee_id='$employee_db_id'
    ORDER BY work_date DESC, id DESC
");




/* DAYS WORKED */




$days_query = mysqli_query($conn,"
    SELECT COUNT(*) AS total_days
    FROM attendance
    WHERE employee_id='$employee_db_id'
    AND (
        status='Present'
        OR status='Late'
    )
");




$days_data = mysqli_fetch_assoc($days_query);




$days_worked = $days_data['total_days'] ?? 0;




/* SALARY ADVANCE */




$advance_query = mysqli_query($conn,"
    SELECT SUM(amount) AS total_advance
    FROM salary_advance
    WHERE employee_id='$employee_db_id'
    AND status='Approved'
");




$advance_data = mysqli_fetch_assoc($advance_query);




$salary_advance = $advance_data['total_advance'] ?? 0;




/* PAYROLL */




$daily_rate = $employee['daily_rate'];




$basic_salary = $daily_rate * $days_worked;




$allowance = 1000;




$sss = 900;
$philhealth = 500;
$pagibig = 200;
$late_deduction = 100;




$total_earnings =
$basic_salary +
$allowance;




$total_deductions =
$sss +
$philhealth +
$pagibig +
$salary_advance +
$late_deduction;




$net_pay =
$total_earnings -
$total_deductions;
?>




<!DOCTYPE html>
<html lang="en">




<head>




<meta charset="UTF-8">




<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>




<title>View Employee</title>




<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet"
>




<link
rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
>




<link
rel="stylesheet"
href="style.css"
>




<style>




body{
    background:#f3f4f6;
}




.card-box{
    background:#fff;
    border-radius:35px;
    padding:40px;
}




.employee-img{
    width:110px;
    height:110px;
    border-radius:20px;
    object-fit:cover;
}




/* EMPLOYEE NAME */
.employee-name{
    font-size:42px;
    font-weight:800;
    color:#111827;
    line-height:1.1;
    margin-bottom:18px;
    word-break:break-word;
}




/* LABEL */
.info-label{
    color:#6b7280;
    font-size:15px;
}




/* VALUE */
.info-value{
    font-size:18px;
    font-weight:700;
    color:#111827;
    word-break:break-word;
    line-height:1.4;
}


.info-row{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:30px;
    margin-top:30px;
}


.info-col{
    min-width:0;
}


.info-label{
    color:#6b7280;
    font-size:14px;
    margin-bottom:6px;
}


.info-value{
    font-size:16px;
    font-weight:700;
    color:#111827;
    word-break:break-word;
    line-height:1.5;
}


@media(max-width:991px){


    .info-row{
        grid-template-columns:repeat(2,1fr);
    }


}


@media(max-width:576px){


    .info-row{
        grid-template-columns:1fr;
    }


}


/* ACTION BUTTONS */
.employee-actions button,
.employee-actions a{
    min-width:220px;
    border-radius:18px;
    font-size:18px;
    padding:14px 25px;
}




/* RESPONSIVE */
@media(max-width:991px){


    .employee-name{
        font-size:42px;
    }


}




@media(max-width:576px){


    .employee-name{
        font-size:34px;
    }


    .employee-img{
        width:90px;
        height:90px;
    }


    .info-value{
        font-size:16px;
    }


}




.tab-btn{
    border:none;
    background:none;
    color:#2563eb;
    font-weight:600;
    padding:12px 22px;
    border-radius:12px;
}




.tab-btn.active{
    background:#2563eb;
    color:#fff;
}




@media(max-width:991px){




    .employee-name{
        font-size:45px;
    }




}




</style>




</head>




<body>




<?php include 'sidebar.php'; ?>




<div class="main p-4">




<div class="card-box mb-4">




<div class="row align-items-start g-4">


<div class="col-lg-9">




<div class="d-flex gap-4 flex-wrap align-items-start">


<?php
if(
    !empty($employee['profile_image'])
    &&
    file_exists(
        "uploads/" .
        $employee['profile_image']
    )
){
?>




<img
src="uploads/<?php echo $employee['profile_image']; ?>"
class="employee-img"
>




<?php } else { ?>




<div
class="employee-img d-flex align-items-center justify-content-center"
style="
background:#dbeafe;
font-size:70px;
color:#2563eb;
"
>




<i class="bi bi-person-fill"></i>




</div>




<?php } ?>




<div style="flex:1; min-width:300px;">




<h1 class="employee-name mb-4">
<?php echo $employee['fullname']; ?>
</h1>




<span
class="badge bg-success px-4 py-3 rounded-4 fs-6"
>




Active Employee




</span>




<div class="info-row">


    <div class="info-col">


        <div class="info-label">
            Employee ID
        </div>


        <div class="info-value">
            <?php echo $employee['employee_id']; ?>
        </div>


    </div>


    <div class="info-col">


        <div class="info-label">
            Position
        </div>


        <div class="info-value">
            <?php echo $employee['position']; ?>
        </div>


    </div>


    <div class="info-col">


        <div class="info-label">
            Email
        </div>


        <div class="info-value">
            <?php echo $employee['email']; ?>
        </div>


    </div>


    <div class="info-col">


        <div class="info-label">
            Contact
        </div>


        <div class="info-value">
            <?php echo $employee['contact_number']; ?>
        </div>


    </div>


</div>




</div>




</div>




</div>




<div class="col-lg-3">




<div class="d-grid gap-3">




<a
href="print_payslip.php?id=<?php echo $employee['id']; ?>"
class="btn btn-primary btn-lg py-3 rounded-4"
target="_blank"
>




<i class="bi bi-printer"></i>




Print Payslip

<a href="send_payslip.php?id=<?php echo $employee['id']; ?>"
   class="btn btn-success"
   style="
        width:260px;
        height:65px;
        border-radius:18px;
        font-size:24px;
        font-weight:600;
        display:flex;
        align-items:center;
        justify-content:center;
        gap:10px;
        text-decoration:none;
        color:white;
   ">

    <i class="fa fa-paper-plane"></i>
    Send Payslip

</a>






</a>




</div>




</div>




</div>




</div>




<div class="card-box">




<ul
class="nav nav-pills mb-5 gap-3"
id="employeeTabs"
role="tablist"
>




<li class="nav-item">




<button
class="tab-btn active"
data-bs-toggle="tab"
data-bs-target="#personal"
>




Personal Information




</button>




</li>




<li class="nav-item">




<button
class="tab-btn"
data-bs-toggle="tab"
data-bs-target="#attendance"
>




Attendance




</button>




</li>




<li class="nav-item">




<button
class="tab-btn"
data-bs-toggle="tab"
data-bs-target="#payroll"
>




Payroll




</button>




</li>




<li class="nav-item">




<button
class="tab-btn"
data-bs-toggle="tab"
data-bs-target="#payslip"
>




Payslip




</button>




</li>




</ul>




<div class="tab-content">




<!-- PERSONAL -->




<div
class="tab-pane fade show active"
id="personal"
>




<div class="row g-4">




<div class="col-md-6">




<div class="border rounded-4 p-4">




<h4 class="mb-4">
Personal Information
</h4>




<p>
<strong>Full Name:</strong>
<?php echo $employee['fullname']; ?>
</p>




<p>
<strong>Email:</strong>
<?php echo $employee['email']; ?>
</p>




<p>
<strong>Contact:</strong>
<?php echo $employee['contact_number']; ?>
</p>




<p>
<strong>Position:</strong>
<?php echo $employee['position']; ?>
</p>




<p>
<strong>Employee ID:</strong>
<?php echo $employee['employee_id']; ?>
</p>




</div>




</div>




<div class="col-md-6">




<div class="border rounded-4 p-4">




<h4 class="mb-4">
Employment Details
</h4>




<p>
<strong>Daily Rate:</strong>




₱<?php echo number_format($employee['daily_rate'],2); ?>




</p>




<p>
<strong>Status:</strong>




<span class="badge bg-success">
Active
</span>




</p>




<p>
<strong>Total Days Worked:</strong>




<?php echo $days_worked; ?>




</p>




<p>
<strong>Salary Advance:</strong>




₱<?php echo number_format($salary_advance,2); ?>




</p>




</div>




</div>




</div>




</div>




<!-- ATTENDANCE -->




<div
class="tab-pane fade"
id="attendance"
>




<div class="table-responsive">




<table class="table align-middle">




<thead
style="
background:#111827;
color:white;
"
>




<tr>




<th>Work Date</th>
<th>Time In</th>
<th>Time Out</th>
<th>Late</th>
<th>Overtime</th>
<th>Status</th>
<th>Remarks</th>




</tr>




</thead>




<tbody>




<?php
if(mysqli_num_rows($attendance_query) > 0){




while($row = mysqli_fetch_assoc($attendance_query)){
?>




<tr>




<td>
<?php echo date('F d, Y',strtotime($row['work_date'])); ?>
</td>




<td>
<?php echo !empty($row['time_in']) ? date('h:i A',strtotime($row['time_in'])) : '--'; ?>
</td>




<td>
<?php echo !empty($row['time_out']) ? date('h:i A',strtotime($row['time_out'])) : '--'; ?>
</td>




<td>
<?php echo $row['late_minutes']; ?> mins
</td>




<td>
<?php echo $row['overtime_hours']; ?> hrs
</td>




<td>




<?php




if($row['status'] == 'Present'){




echo "<span class='badge bg-success'>Present</span>";




}elseif($row['status'] == 'Late'){




echo "<span class='badge bg-warning text-dark'>Late</span>";




}else{




echo "<span class='badge bg-danger'>Absent</span>";




}




?>




</td>




<td>
<?php echo $row['remarks']; ?>
</td>




</tr>




<?php } } ?>




</tbody>




</table>




</div>




</div>




<!-- PAYROLL -->




<div
class="tab-pane fade"
id="payroll"
>




<div class="row g-4">




<div class="col-md-3">




<div class="border rounded-4 p-4 text-center">




<h5>Total Days Worked</h5>




<h1 class="text-primary fw-bold mt-3">
<?php echo $days_worked; ?>
</h1>




</div>




</div>




<div class="col-md-3">




<div class="border rounded-4 p-4 text-center">




<h5>Daily Rate</h5>




<h1 class="text-success fw-bold mt-3">




₱<?php echo number_format($daily_rate,2); ?>




</h1>




</div>




</div>




<div class="col-md-3">




<div class="border rounded-4 p-4 text-center">




<h5>Salary Advance</h5>




<h1 class="text-danger fw-bold mt-3">




₱<?php echo number_format($salary_advance,2); ?>




</h1>




</div>




</div>




<div class="col-md-3">




<div class="border rounded-4 p-4 text-center">




<h5>Net Pay</h5>




<h1 class="text-dark fw-bold mt-3">




₱<?php echo number_format($net_pay,2); ?>




</h1>




</div>




</div>




</div>




</div>




<!-- PAYSLIP -->


<div
class="tab-pane fade"
id="payslip"
>


<div class="mt-5">




<div class="payslip-card">


<?php




/* =========================
   COMPUTATIONS
========================= */




$employee_db_id = $employee['id'];












/* ATTENDANCE */




$attendance_query = mysqli_query($conn,"
    SELECT *
    FROM attendance
    WHERE employee_id='$employee_db_id'
");




$total_days = mysqli_num_rows($attendance_query);












/* OVERTIME */




$overtime_query = mysqli_query($conn,"
    SELECT SUM(overtime_hours) AS total_overtime
    FROM attendance
    WHERE employee_id='$employee_db_id'
");




$overtime_data = mysqli_fetch_assoc($overtime_query);




$total_overtime_hours =
$overtime_data['total_overtime'] ?? 0;












/* LATE */




$late_query = mysqli_query($conn,"
    SELECT SUM(late_minutes) AS total_late
    FROM attendance
    WHERE employee_id='$employee_db_id'
");




$late_data = mysqli_fetch_assoc($late_query);




$total_late_minutes =
$late_data['total_late'] ?? 0;












/* SALARY ADVANCE */




$salary_query = mysqli_query($conn,"
    SELECT SUM(amount) AS total_salary_advance
    FROM salary_advance
    WHERE employee_id='$employee_db_id'
");




$salary_data = mysqli_fetch_assoc($salary_query);




$salary_advance =
$salary_data['total_salary_advance'] ?? 0;












/* EMPLOYEE VALUES */




$daily_rate = $employee['daily_rate'] ?? 0;




$allowance = $employee['allowance'] ?? 1000;




$bonus = $employee['bonus'] ?? 500;




$sss = $employee['sss'] ?? 900;




$philhealth = $employee['philhealth'] ?? 500;




$pagibig = $employee['pagibig'] ?? 200;




$tax = $employee['tax'] ?? 300;












/* EARNINGS */




$basic_salary =
$total_days * $daily_rate;




$hourly_rate =
$daily_rate / 8;




$total_overtime_pay =
$total_overtime_hours * $hourly_rate;




$gross_salary =
$basic_salary +
$allowance +
$bonus +
$total_overtime_pay;












/* DEDUCTIONS */




$late_deduction =
($daily_rate / 8 / 60) *
$total_late_minutes;




$total_deductions =
$sss +
$philhealth +
$pagibig +
$tax +
$salary_advance +
$late_deduction;












/* NET PAY */




$net_pay =
$gross_salary -
$total_deductions;




?>












<div class="table-responsive">




<h2 class="mb-4">
Employee Payslip
</h2>




<table class="table">




<thead>
<tr>
<th>Earnings</th>
<th>Amount</th>
</tr>
</thead>




<tbody>




<tr>
<td>Basic Salary</td>
<td>₱<?php echo number_format($basic_salary,2); ?></td>
</tr>




<tr>
<td>Overtime Pay</td>
<td>₱<?php echo number_format($total_overtime_pay,2); ?></td>
</tr>




<tr>
<td>Allowance</td>
<td>₱<?php echo number_format($allowance,2); ?></td>
</tr>




<tr>
<td>Bonus</td>
<td>₱<?php echo number_format($bonus,2); ?></td>
</tr>




<tr class="fw-bold">
<td>Total Earnings</td>
<td>₱<?php echo number_format($gross_salary,2); ?></td>
</tr>




</tbody>












<thead>
<tr>
<th>Deductions</th>
<th>Amount</th>
</tr>
</thead>




<tbody>




<tr>
<td>SSS</td>
<td>₱<?php echo number_format($sss,2); ?></td>
</tr>




<tr>
<td>PhilHealth</td>
<td>₱<?php echo number_format($philhealth,2); ?></td>
</tr>




<tr>
<td>Pag-IBIG</td>
<td>₱<?php echo number_format($pagibig,2); ?></td>
</tr>




<tr>
<td>Tax</td>
<td>₱<?php echo number_format($tax,2); ?></td>
</tr>




<tr>
<td>Salary Advance</td>
<td>₱<?php echo number_format($salary_advance,2); ?></td>
</tr>




<tr>
<td>Late Deduction</td>
<td>₱<?php echo number_format($late_deduction,2); ?></td>
</tr>




<tr class="fw-bold">
<td>Total Deductions</td>
<td>₱<?php echo number_format($total_deductions,2); ?></td>
</tr>




<tr class="table-success fw-bold">
<td>Net Pay</td>
<td>₱<?php echo number_format($net_pay,2); ?></td>
</tr>




</tbody>




</table>




</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>




</body>
</html>


