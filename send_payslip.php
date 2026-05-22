<?php

require 'vendor/autoload.php';
include 'config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$id = $_GET['id'];

/* GENERATE BEAUTIFUL PDF */
include 'generate_payslip_pdf.php';

/* FETCH EMPLOYEE */
$query = mysqli_query($conn, "SELECT * FROM employees WHERE id='$id'");
$employee = mysqli_fetch_assoc($query);

if(!$employee){
    die("Employee not found");
}

$name = $employee['fullname'];
$email = $employee['email'];

/* PDF FILE */
$pdf_file = 'payslips/payslip_'.$id.'.pdf';

/* CHECK PDF */
if(!file_exists($pdf_file)){
    die("PDF file not found.");
}

/* SEND EMAIL */
$mail = new PHPMailer(true);

try{

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    $mail->Username = 'raicajassel6@gmail.com';

    /* APP PASSWORD */
    $mail->Password = 'lhzd lyfv lywo whcf';

    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom(
        'raicajassel6@gmail.com',
        'Attendance and Payroll'
    );

    $mail->addAddress($email, $name);

    /* ATTACH PDF */
    $mail->addAttachment($pdf_file);

    $mail->isHTML(true);

    $mail->Subject = 'Employee Payslip';

    $mail->Body = "
        <h2>Hello $name,</h2>

        <p>Your payslip is attached.</p>

        <p>Thank you.</p>
    ";

    $mail->send();

    echo "
    <script>
        alert('Payslip sent successfully!');
        window.location.href='view_employee.php?id=$id';
    </script>
    ";

}catch(Exception $e){

    echo "
    <script>
        alert('Mailer Error: {$mail->ErrorInfo}');
        window.history.back();
    </script>
    ";
}
?>