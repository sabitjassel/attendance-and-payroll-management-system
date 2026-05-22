<?php




require 'vendor/autoload.php';
include 'DB.php';


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Dompdf\Dompdf;


$id = $_GET['id'] ?? null;


if (!$id) {
    die("Employee ID missing.");
}


/* GET EMPLOYEE */


$query = mysqli_query($conn, "
    SELECT * FROM employees
    WHERE id='$id'
");


$employee = mysqli_fetch_assoc($query);


if (!$employee) {
    die("Employee not found.");
}


/* EMPLOYEE DETAILS */


$name = $employee['fullname'];
$email = $employee['email'];
$employee_id = $employee['employee_id'];
$contact = $employee['contact_number'];
$position = $employee['position'];


$daily_rate = floatval($employee['daily_rate']);


/* DATABASE VALUES */


$allowance = floatval($employee['allowance'] ?? 1000);
$bonus = floatval($employee['bonus'] ?? 500);


$sss = floatval($employee['sss'] ?? 900);
$philhealth = floatval($employee['philhealth'] ?? 500);
$pagibig = floatval($employee['pagibig'] ?? 200);
$tax = floatval($employee['tax'] ?? 300);


/* SALARY ADVANCE */


$advance_query = mysqli_query($conn, "
    SELECT SUM(amount) AS total_advance
    FROM salary_advance
    WHERE employee_id='$employee_id'
");


$advance = mysqli_fetch_assoc($advance_query);


$salary_advance = floatval($advance['total_advance'] ?? 0);


/* ATTENDANCE */


$attendance_query = mysqli_query($conn, "
    SELECT COUNT(*) AS total_days
    FROM attendance
    WHERE employee_id='$employee_id'
    AND (
        status='Present'
        OR status='Late'
    )
");


$attendance = mysqli_fetch_assoc($attendance_query);


$total_days = intval($attendance['total_days'] ?? 0);


/* OTHER VALUES */


$overtime_pay = 0;
$late_deduction = 0;


/* COMPUTATIONS */


$basic_salary = $daily_rate * $total_days;


$total_earnings =
    $basic_salary +
    $overtime_pay +
    $allowance +
    $bonus;


$total_deductions =
    $sss +
    $philhealth +
    $pagibig +
    $tax +
    $late_deduction +
    $salary_advance;


$net_pay = $total_earnings - $total_deductions;


/* PDF LAYOUT */


$html = '


<meta charset="UTF-8">


<style>


body{
    font-family: DejaVu Sans, sans-serif;
    padding:30px;
    font-size:12px;
    color:#000;
}


.title{
    text-align:center;
    font-size:48px;
    font-weight:bold;
    margin-bottom:5px;
}


.company{
    text-align:center;
    line-height:18px;
    margin-bottom:40px;
}


table{
    width:100%;
    border-collapse:collapse;
}


.info td{
    padding:8px 10px;
    vertical-align:top;
}


.section-title{
    font-size:22px;
    font-weight:bold;
    margin-top:40px;
    margin-bottom:10px;
}


.salary-table{
    margin-top:10px;
}


.salary-table th{
    text-align:left;
    border-bottom:1px solid #000;
    padding:8px;
}


.salary-table td{
    padding:10px 8px;
    border-bottom:1px solid #ccc;
}


.amount{
    text-align:right;
}


.total{
    font-weight:bold;
}


.netpay{
    margin-top:40px;
    text-align:right;
    font-size:26px;
    font-weight:bold;
}


.signature-table{
    margin-top:80px;
}


.signature-table td{
    width:50%;
    text-align:center;
}


.signature-line{
    border-top:1px solid #000;
    width:220px;
    margin:auto;
    margin-bottom:8px;
}


</style>


<div class="title">
Payslip
</div>


<div class="company">
Attendance & Payroll System<br>
123 Main Street, Manila Philippines<br>
09123456789
</div>


<table class="info">


<tr>


<td>
<b>Date of Joining</b>
</td>


<td>
: '.$employee['created_at'].'
</td>


<td>
<b>Employee ID</b>
</td>


<td>
: '.$employee_id.'
</td>


</tr>


<tr>


<td>
<b>Pay Period</b>
</td>


<td>
: '.date("F Y").'
</td>


<td>
<b>Employee Name</b>
</td>


<td>
: '.$name.'
</td>


</tr>


<tr>


<td>
<b>Worked Days</b>
</td>


<td>
: '.$total_days.'
</td>


<td>
<b>Designation</b>
</td>


<td>
: '.$position.'
</td>


</tr>


<tr>


<td>
<b>Contact</b>
</td>


<td>
: '.$contact.'
</td>


<td></td>
<td></td>


</tr>


</table>


<div class="section-title">
Earnings

</div>


<table class="salary-table">


<tr>
<th>Earnings</th>
<th class="amount">Amount</th>
</tr>


<tr>
<td>Basic Salary</td>
<td class="amount">PHP'.number_format($basic_salary,2).'</td>
</tr>


<tr>
<td>Overtime Pay</td>
<td class="amount">PHP'.number_format($overtime_pay,2).'</td>
</tr>


<tr>
<td>Allowance</td>
<td class="amount">PHP'.number_format($allowance,2).'</td>
</tr>


<tr>
<td>Bonus</td>
<td class="amount">PHP'.number_format($bonus,2).'</td>
</tr>


<tr class="total">
<td>Total Earnings</td>
<td class="amount">PHP'.number_format($total_earnings,2).'</td>
</tr>


</table>


<div class="section-title">
Deductions
</div>


<table class="salary-table">


<tr>
<th>Deductions</th>
<th class="amount">Amount</th>
</tr>


<tr>
<td>SSS</td>
<td class="amount">PHP'.number_format($sss,2).'</td>
</tr>


<tr>
<td>PhilHealth</td>
<td class="amount">PHP'.number_format($philhealth,2).'</td>
</tr>


<tr>
<td>Pag-IBIG</td>
<td class="amount">PHP'.number_format($pagibig,2).'</td>
</tr>


<tr>
<td>Tax</td>
<td class="amount">PHP'.number_format($tax,2).'</td>
</tr>


<tr>
<td>Late Deduction</td>
<td class="amount">PHP'.number_format($late_deduction,2).'</td>
</tr>


<tr>
<td>Salary Advance</td>
<td class="amount">PHP'.number_format($salary_advance,2).'</td>
</tr>


<tr class="total">
<td>Total Deductions</td>
<td class="amount">PHP'.number_format($total_deductions,2).'</td>
</tr>


</table>


<div class="netpay">
NET PAY : PHP'.number_format($net_pay,2).'
</div>


<table class="signature-table">


<tr>


<td>
<div class="signature-line"></div>
Employer Signature
</td>


<td>
<div class="signature-line"></div>
Employee Signature
</td>


</tr>


</table>


<div style="
    text-align:center;
    margin-top:50px;
    font-size:14px;
">
    This is system generated payslip
</div>


';


/* GENERATE PDF */


$dompdf = new Dompdf();


$dompdf->loadHtml($html);


$dompdf->setPaper('A4', 'portrait');


$dompdf->render();


/* CREATE FOLDER */


if (!file_exists('payslips')) {
    mkdir('payslips');
}


/* SAVE PDF */


$file_path = 'payslips/payslip_'.$employee_id.'.pdf';


file_put_contents($file_path, $dompdf->output());


/* SEND EMAIL */


$mail = new PHPMailer(true);


try {


    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;


    $mail->Username   = 'YOUR_GMAIL@gmail.com';
    $mail->Password   = 'YOUR_16_CHARACTER_APP_PASSWORD';


    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;


    $mail->setFrom('YOUR_GMAIL@gmail.com', 'Attendance and Payroll');


    $mail->addAddress($email, $name);


    $mail->isHTML(true);


    $mail->Subject = 'Employee Payslip';


    $mail->Body = '
        Hello '.$name.',<br><br>
        Attached is your payslip.<br><br>
        Thank you.
    ';


    $mail->addAttachment($file_path);


    $mail->send();


    echo "
    <script>
        alert('Payslip sent successfully!');
        window.location.href='view_employee.php?id=$id';
    </script>
    ";


} catch (Exception $e) {


    echo "Mailer Error: " . $mail->ErrorInfo;


}

/* SAVE PDF */

if(!is_dir('payslips')){
    mkdir('payslips', 0777, true);
}

$pdf_file = 'payslips/payslip_'.$id.'.pdf';

file_put_contents(
    $pdf_file,
    $dompdf->output()
);

echo "PDF Generated Successfully";

?>
