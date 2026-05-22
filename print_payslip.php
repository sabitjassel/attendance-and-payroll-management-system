<?php

include 'config.php';

$id = $_GET['id'];

/* =========================
GET EMPLOYEE
========================= */

$query = "SELECT * FROM employees WHERE id='$id'";
$result = mysqli_query($conn, $query);
$employee = mysqli_fetch_assoc($result);

/* =========================
GET ATTENDANCE
========================= */

$attendance_query = "SELECT * FROM attendance WHERE employee_id='$id'";
$attendance_result = mysqli_query($conn, $attendance_query);

/* =========================
EMPLOYEE INFO
========================= */

$fullname = $employee['fullname'] ?? 'N/A';
$position = $employee['position'] ?? 'N/A';
$email = $employee['email'] ?? 'N/A';
$contact = '';

if(isset($employee['contact_number'])) {
    $contact = $employee['contact_number'];
}
elseif(isset($employee['phone'])) {
    $contact = $employee['phone'];
}
elseif(isset($employee['mobile'])) {
    $contact = $employee['mobile'];
}
elseif(isset($employee['contact'])) {
    $contact = $employee['contact'];
}
else {
    $contact = 'No Phone Number';
}

$employee_id = $employee['employee_id'] ?? $employee['emp_id'] ?? $employee['id'] ?? 'N/A';
$daily_rate = $employee['daily_rate'] ?? 0;
$date_joined = $employee['created_at'] ?? date('Y-m-d');

/* =========================
ATTENDANCE COMPUTATION
========================= */

$total_days = mysqli_num_rows($attendance_result);

$total_overtime_pay = 0;
$total_late_minutes = 0;

while($att = mysqli_fetch_assoc($attendance_result)){

    $overtime_hours = $att['overtime'] ?? 0;
    $late_minutes = $att['late_minutes'] ?? 0;

    $total_overtime_pay += $overtime_hours * 100;

    $total_late_minutes += $late_minutes;
}

/* =========================
SALARY ADVANCE
========================= */

$salary_advance_query = "SELECT SUM(amount) as total_salary_advance
FROM salary_advance
WHERE employee_id='$id'";

$salary_advance_result = mysqli_query($conn, $salary_advance_query);
$salary_advance_row = mysqli_fetch_assoc($salary_advance_result);

$salary_advance = $salary_advance_row['total_salary_advance'] ?? 0;

/* =========================
EARNINGS
========================= */

$basic_salary = $total_days * $daily_rate;

$allowance = 1000;
$bonus = 500;

$gross_salary =
    $basic_salary +
    $total_overtime_pay +
    $allowance +
    $bonus;

/* =========================
DEDUCTIONS
========================= */

$sss = 900;
$philhealth = 500;
$pagibig = 200;
$tax = 300;

$late_deduction = $total_late_minutes * 5;

$total_deductions =
    $sss +
    $philhealth +
    $pagibig +
    $tax +
    $late_deduction +
    $salary_advance;

/* =========================
NET PAY
========================= */

$net_pay = $gross_salary - $total_deductions;

?>

<!DOCTYPE html>
<html lang="en">
<head>
 
<style>

body{
    font-family: Arial, sans-serif;
    font-size: 13px;
    margin:0;
    padding:20px;
    color:#000;
}

.payslip-container{
    width:100%;
}

table{
    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
}

table th,
table td{
    padding:8px;
    border-bottom:1px solid #ccc;
    word-wrap:break-word;
    font-size:13px;
}

h1{
    font-size:40px;
    margin-bottom:10px;
}

h2{
    margin-top:30px;
}

.info-table{
    width:100%;
    margin-top:20px;
}

.info-table td{
    border:none;
    padding:6px;
    vertical-align:top;
}

.net-pay{
    text-align:right;
    font-size:32px;
    font-weight:bold;
    margin-top:30px;
}

.signature-section{
    margin-top:80px;
    width:100%;
}

.signature-table{
    width:100%;
}

.signature-table td{
    border:none;
    text-align:center;
    padding-top:50px;
}

.signature-line{
    border-top:1px solid #000;
    width:200px;
    margin:auto;
    padding-top:5px;
}

.no-print{
    display:none;
}

/* VERY IMPORTANT */

@page{
    margin:20px;
}

</style>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Print Payslip</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial,sans-serif;
    background:#f3f4f6;
}

.actions{
    text-align:center;
    padding:15px;
}

.btn{
    display:inline-block;
    padding:10px 20px;
    border-radius:8px;
    text-decoration:none;
    color:white;
    margin:5px;
    border:none;
    cursor:pointer;
    font-size:14px;
}

.print-btn{
    background:#2563eb;
}

.back-btn{
    background:#111827;
}

.payslip{
    width:800px;
    margin:auto;
    background:white;
    padding:40px;
}

.header{
    text-align:center;
    margin-bottom:30px;
}

.header h1{
    font-size:38px;
    margin-bottom:10px;
}

.header p{
    line-height:1.5;
    font-size:14px;
}

.info-table{
    width:100%;
    margin-top:30px;
    margin-bottom:30px;
}

.info-table td{
    padding:8px;
    font-size:15px;
}

.section-title{
    font-size:22px;
    font-weight:bold;
    margin:20px 0 10px;
}

.salary-table{
    width:100%;
    border-collapse:collapse;
    margin-bottom:25px;
}

.salary-table th{
    text-align:left;
    padding:10px;
    border-bottom:2px solid black;
}

.salary-table td{
    padding:10px;
    border-bottom:1px solid #ccc;
}

.salary-table .amount{
    text-align:right;
}

.total-row{
    font-weight:bold;
}

.net-pay{
    text-align:right;
    font-size:26px;
    font-weight:bold;
    margin-top:20px;
}

.signature{
    display:flex;
    justify-content:space-between;
    margin-top:80px;
}

.signature div{
    width:220px;
    text-align:center;
    border-top:1px solid black;
    padding-top:8px;
}

.footer{
    text-align:center;
    margin-top:40px;
    font-size:12px;
}

@media print{

    body{
        background:white;
    }

    .actions{
        display:none;
    }

    .payslip{
        width:100%;
        margin:0;
        padding:20px;
    }

    @page{
        size:A4;
        margin:10mm;
    }
}

</style>

</head>
<body>

<div class="actions">

<button onclick="window.print()" class="btn print-btn">
Print Payslip
</button>

<a href="view_employee.php?id=<?php echo $id; ?>" class="btn back-btn">
Back
</a>

</div>

<div class="payslip">

<div class="header">

<h1>Payslip</h1>

<p>
Attendance & Payroll System<br>
123 Main Street, Manila Philippines<br>
09123456789
</p>

</div>

<table class="info-table">

<tr>
    <td><b>Date of Joining</b></td>
    <td>: <?php echo $date_joined; ?></td>

    <td><b>Employee ID</b></td>
    <td>: <?php echo $employee_id; ?></td>
</tr>

<tr>
    <td><b>Pay Period</b></td>
    <td>: <?php echo date('F Y'); ?></td>

    <td><b>Employee Name</b></td>
    <td>: <?php echo $fullname; ?></td>
</tr>

<tr>
    <td><b>Worked Days</b></td>
    <td>: <?php echo $total_days; ?></td>

    <td><b>Designation</b></td>
    <td>: <?php echo $position; ?></td>
</tr>

<tr>
    <td><b>Contact</b></td>
    <td>: <?php echo $contact; ?></td>
</tr>

</table>

<div class="section-title">Earnings</div>

<table class="salary-table">
<tr>
<th>Earnings</th>
<th class="amount">Amount</th>
</tr>

<tr>
<td>Basic Salary</td>
<td class="amount">₱<?php echo number_format($basic_salary,2); ?></td>
</tr>

<tr>
<td>Overtime Pay</td>
<td class="amount">₱<?php echo number_format($total_overtime_pay,2); ?></td>
</tr>

<tr>
<td>Allowance</td>
<td class="amount">₱<?php echo number_format($allowance,2); ?></td>
</tr>

<tr>
<td>Bonus</td>
<td class="amount">₱<?php echo number_format($bonus,2); ?></td>
</tr>

<tr class="total-row">
<td>Total Earnings</td>
<td class="amount">₱<?php echo number_format($gross_salary,2); ?></td>
</tr>

</table>

<div class="section-title">Deductions</div>

<table class="salary-table">
<tr>
<th>Deductions</th>
<th class="amount">Amount</th>
</tr>

<tr>
<td>SSS</td>
<td class="amount">₱<?php echo number_format($sss,2); ?></td>
</tr>

<tr>
<td>PhilHealth</td>
<td class="amount">₱<?php echo number_format($philhealth,2); ?></td>
</tr>

<tr>
<td>Pag-IBIG</td>
<td class="amount">₱<?php echo number_format($pagibig,2); ?></td>
</tr>

<tr>
<td>Tax</td>
<td class="amount">₱<?php echo number_format($tax,2); ?></td>
</tr>

<tr>
<td>Late Deduction</td>
<td class="amount">₱<?php echo number_format($late_deduction,2); ?></td>
</tr>

<tr>
<td>Salary Advance</td>
<td class="amount">₱<?php echo number_format($salary_advance,2); ?></td>
</tr>

<tr class="total-row">
<td>Total Deductions</td>
<td class="amount">₱<?php echo number_format($total_deductions,2); ?></td>
</tr>

</table>

<div class="net-pay">
NET PAY : ₱<?php echo number_format($net_pay,2); ?>
</div>

<div class="signature">
<div>Employer Signature</div>
<div>Employee Signature</div>
</div>

<div class="footer">
This is system generated payslip
</div>

</div>

</body>
</html>
