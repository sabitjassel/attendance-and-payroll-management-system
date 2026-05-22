<?php

include 'config.php';

$date_today = date('Y-m-d');

$employees = mysqli_query($conn,"
    SELECT *
    FROM employees
");

while($emp = mysqli_fetch_assoc($employees)){

    $employee_id = $emp['employee_id'];

    $check = mysqli_query($conn,"
        SELECT *
        FROM attendance
        WHERE employee_id='$employee_id'
        AND work_date='$date_today'
    ");

    if(mysqli_num_rows($check) == 0){

        mysqli_query($conn,"
            INSERT INTO attendance(

                employee_id,
                employee_name,
                work_date,
                status,
                remarks

            )

            VALUES(

                '$employee_id',
                '{$emp['fullname']}',
                '$date_today',
                'Absent',
                'No Time In'

            )
        ");

    }

}
?>