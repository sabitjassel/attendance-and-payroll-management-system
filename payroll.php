<?php

include 'config.php';

/* AUTO GENERATE PAYROLL */

$employees = mysqli_query($conn, "

    SELECT *
    FROM employees

");

while($emp = mysqli_fetch_assoc($employees)){

    $employee_id = $emp['id'];

    /* CHECK EXISTING PAYROLL */

    $check = mysqli_query($conn, "

        SELECT *
        FROM payroll
        WHERE employee_id='$employee_id'

    ");

    if(mysqli_num_rows($check) == 0){

        /* COUNT ATTENDANCE */

        $attendance = mysqli_query($conn, "

          SELECT COUNT(*) as total_days
          FROM attendance
          WHERE employee_id='$employee_id'
          AND status='Present'

        ");

        $attendance_data = mysqli_fetch_assoc($attendance);

        $days_worked = $attendance_data['total_days'];

        /* BASIC SALARY */

        $basic_salary =
        $days_worked * $emp['daily_rate'];

        /* SALARY ADVANCE */

        $advance = mysqli_query($conn, "

            SELECT SUM(amount) as total_advance

            FROM salary_advance

            WHERE employee_id='$employee_id'
            AND status='Approved'

        ");

        $advance_data = mysqli_fetch_assoc($advance);

        $salary_advance =
        $advance_data['total_advance'] ?? 0;

        /* DEDUCTIONS */

        $sss = 500;
        $philhealth = 300;
        $pagibig = 200;
        $tax = 1000;

        $total_deductions =
        $sss +
        $philhealth +
        $pagibig +
        $tax +
        $salary_advance;

        /* NET SALARY */

        $net_salary =
        $basic_salary - $total_deductions;

        /* INSERT PAYROLL */

        mysqli_query($conn, "

            INSERT INTO payroll
            (
                employee_id,
                payroll_date,
                days_worked,
                basic_salary,
                sss,
                philhealth,
                pagibig,
                tax,
                salary_advance,
                total_deductions,
                net_salary,
                status
            )

            VALUES
            (
                '$employee_id',
                CURDATE(),
                '$days_worked',
                '$basic_salary',
                '$sss',
                '$philhealth',
                '$pagibig',
                '$tax',
                '$salary_advance',
                '$total_deductions',
                '$net_salary',
                'Paid'
            )

        ");

    }

}

/* FETCH PAYROLL */

$result = mysqli_query($conn, "

    SELECT
        payroll.*,
        employees.fullname

    FROM payroll

    INNER JOIN employees
    ON payroll.employee_id = employees.id

    ORDER BY payroll.id DESC

");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Payroll</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="style.css">

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main" id="main">

<div class="card-box">

<h1 class="page-title">
    Payroll List
</h1>

<table class="table table-hover align-middle">

<thead class="table-dark">

<tr>

<th>Employee</th>
<th>Days Worked</th>
<th>Basic Salary</th>
<th>Total Deductions</th>
<th>Net Salary</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td>
    <?php echo $row['fullname']; ?>
</td>

<td>
    <?php echo $row['days_worked']; ?>
</td>

<td>

    ₱<?php

    echo number_format(
        $row['basic_salary'],
        2
    );

    ?>

</td>

<td>

    ₱<?php

    echo number_format(
        $row['total_deductions'],
        2
    );

    ?>

</td>

<td>

    ₱<?php

    echo number_format(
        $row['net_salary'],
        2
    );

    ?>

</td>

<td>

<span class="badge bg-success">

    <?php echo $row['status']; ?>

</span>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

<script src="script.js"></script>
<body>

<?php include 'sidebar.php'; ?>

<div class="main" id="main">


</div>

<script src="script.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>