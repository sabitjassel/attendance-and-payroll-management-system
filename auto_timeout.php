<?php

include 'config.php';

$date_today = date('Y-m-d');

$query = mysqli_query($conn,"
    SELECT *
    FROM attendance
    WHERE work_date='$date_today'
    AND time_in IS NOT NULL
    AND (time_out IS NULL OR time_out='')
");

while($row = mysqli_fetch_assoc($query)){

    mysqli_query($conn,"
        UPDATE attendance
        SET

        time_out='17:00:00',
        remarks='Auto Timeout'

        WHERE id='{$row['id']}'
    ");

}
?>