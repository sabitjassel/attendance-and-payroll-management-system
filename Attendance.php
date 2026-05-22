<?php




date_default_timezone_set('Asia/Manila');




include 'config.php';




/*
========================================
AUTO ABSENT SYSTEM
========================================
*/




$today = date('Y-m-d');




$employees = mysqli_query($conn,"
    SELECT * FROM employees
");




while($emp = mysqli_fetch_assoc($employees)){




    $employee_id = $emp['id'];




    $check_attendance = mysqli_query($conn,"
        SELECT *
        FROM attendance
        WHERE employee_id='$employee_id'
        AND work_date='$today'
    ");




    if(
        mysqli_num_rows($check_attendance) == 0
        &&
        date('H:i:s') >= '17:00:00'
    ){




        mysqli_query($conn,"
            INSERT INTO attendance(
                employee_id,
                work_date,
                status,
                remarks,
                late_minutes,
                overtime_hours,
                overtime_pay
            )
            VALUES(
                '$employee_id',
                '$today',
                'Absent',
                'No Time In / Time Out',
                0,
                0,
                0
            )
        ");




    }




}




/*
========================================
TIME IN
========================================
*/




if(isset($_POST['time_in'])){




    $employee_id = $_POST['employee_id'];




    $today = date('Y-m-d');




    $time_in = date('H:i:s');




    $official_time_in = strtotime('09:00:00');




    $current_time = strtotime($time_in);




    $late_minutes = 0;




    $status = "Present";




    $remarks = "On Time";




    /*
    ========================================
    CHECK LATE
    ========================================
    */




    if($current_time > $official_time_in){




        $late_minutes =
        floor(
            ($current_time - $official_time_in)
            / 60
        );




        $status = "Late";




        $remarks = "Late";




    }




    /*
    ========================================
    PREVENT DUPLICATE TIME IN
    ========================================
    */




    $check_existing = mysqli_query($conn,"
   
        SELECT *
        FROM attendance
       
        WHERE employee_id='$employee_id'
        AND work_date='$today'
   
    ");




    if(mysqli_num_rows($check_existing) == 0){




        if(mysqli_query($conn,"




            INSERT INTO attendance(




                employee_id,
                time_in,
                work_date,
                status,
                remarks,
                late_minutes




            )




            VALUES(




                '$employee_id',
                '$time_in',
                '$today',
                '$status',
                '$remarks',
                '$late_minutes'




            )




        ")){




            echo "TIME IN SAVED";




        } else {




            echo mysqli_error($conn);




        }




    } else {




        echo "Employee already timed in today.";




    }




}




/*
========================================
TIME OUT
========================================
*/




if(isset($_POST['time_out'])){




    $employee_id = $_POST['employee_id'];




    $today = date('Y-m-d');




    $time_out = date('H:i:s');




    /*
    ========================================
    GET EMPLOYEE DAILY RATE
    ========================================
    */




    $employee_query = mysqli_query($conn,"
        SELECT *
        FROM employees
        WHERE id='$employee_id'
    ");




    $employee = mysqli_fetch_assoc($employee_query);




    $daily_rate = $employee['daily_rate'];




    /*
    ========================================
    CHECK OVERTIME
    ========================================
    */




    $official_timeout = strtotime('17:00:00');




    $current_timeout = strtotime($time_out);




    $overtime_hours = 0;




    $overtime_pay = 0;




    $remarks = "Completed";




    if($current_timeout > $official_timeout){




        $overtime_seconds =
        $current_timeout - $official_timeout;




        $overtime_hours =
        round($overtime_seconds / 3600,2);




        $hourly_rate = $daily_rate / 8;




        $overtime_pay =
        round(
            $hourly_rate * $overtime_hours,
            2
        );




        $remarks = "Overtime";




    }




    /*
    ========================================
    UPDATE TIME OUT
    ========================================
    */




    mysqli_query($conn,"
        UPDATE attendance
        SET
        time_out='$time_out',
        overtime_hours='$overtime_hours',
        overtime_pay='$overtime_pay',
        remarks='$remarks'
        WHERE employee_id='$employee_id'
        AND work_date='$today'
    ");




}




/*
========================================
AUTO TIME OUT
========================================
*/




$auto_timeout = mysqli_query($conn,"
    SELECT *
    FROM attendance
    WHERE work_date='$today'
    AND time_in IS NOT NULL
    AND (time_out IS NULL OR time_out='')
");




while($row = mysqli_fetch_assoc($auto_timeout)){




    if(date('H:i:s') >= '23:00:00'){




        mysqli_query($conn,"
            UPDATE attendance
            SET
            time_out='17:00:00',
            remarks='Auto Time Out'
            WHERE id='{$row['id']}'
        ");




    }




}




/*
========================================
FETCH EMPLOYEES
========================================
*/




$employee_list = mysqli_query($conn,"
    SELECT *
    FROM employees
    ORDER BY fullname ASC
");




/*
========================================
FETCH ATTENDANCE RECORDS
========================================
*/




$attendance_records = mysqli_query($conn,"
   
    SELECT
        attendance.*,
        employees.employee_id,
        employees.fullname
   
    FROM attendance
   
    INNER JOIN employees
    ON attendance.employee_id = employees.id
   
    ORDER BY attendance.work_date DESC
   
");




?>




<!DOCTYPE html>
<html lang="en">




<head>




<meta charset="UTF-8">




<meta name="viewport" content="width=device-width, initial-scale=1.0">




<title>Attendance System</title>




<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">




<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">




<link rel="stylesheet" href="style.css">


<style>


/* ATTENDANCE TABLE CARD */
.attendance-card{
    background:#fff;
    border-radius:30px;
    padding:28px;
    box-shadow:0 5px 20px rgba(0,0,0,0.04);
    overflow-x:auto;
}


/* TABLE */
.attendance-table{
    width:100%;
    border-collapse:collapse;
    min-width:1100px;
}


/* HEADER */
.attendance-table thead{
    background:#1f242d;
    color:white;
}


.attendance-table thead th{
    padding:18px 14px;
    font-size:15px;
    font-weight:600;
    text-align:left;
    white-space:nowrap;
}


/* ROUND HEADER */
.attendance-table thead th:first-child{
    border-top-left-radius:20px;
}


.attendance-table thead th:last-child{
    border-top-right-radius:20px;
}


/* BODY */
.attendance-table tbody td{
    padding:18px 14px;
    font-size:15px;
    color:#111827;
    border-bottom:1px solid #e5e7eb;
    vertical-align:middle;
    line-height:1.5;
}


/* EMPLOYEE NAME */
.employee-name-cell{
    font-weight:600;
    min-width:150px;
}


/* STATUS BADGE */
.status-badge{
    background:#facc15;
    color:#fff;
    padding:6px 14px;
    border-radius:12px;
    font-size:13px;
    font-weight:600;
    display:inline-block;
}


/* REMARKS */
.remarks-cell{
    white-space:nowrap;
}


</style>


</head>




<body>




<?php include 'sidebar.php'; ?>




<div class="main">




    <!-- ATTENDANCE FORM -->




    <div class="card-box">




        <h1 class="page-title">
            Attendance System
        </h1>




        <h4 class="mb-4">




            Current Date & Time:




            <span id="liveClock"></span>




        </h4>




        <form method="POST">




            <div class="mb-4">




                <label class="form-label mb-3">




                    Select Employee




                </label>




                <select
                    name="employee_id"
                    class="form-select"
                    required
                >




                    <option value="">
                        -- Select Employee --
                    </option>




                    <?php while($emp = mysqli_fetch_assoc($employee_list)) { ?>




                        <option value="<?php echo $emp['id']; ?>">




                            <?php echo $emp['employee_id']; ?>




                            -




                            <?php echo $emp['fullname']; ?>




                        </option>




                    <?php } ?>




                </select>




            </div>




            <div class="d-flex gap-3">




                <button
                    type="submit"
                    name="time_in"
                    class="btn btn-success"
                >
                    Time In
                </button>




                <button
                    type="submit"
                    name="time_out"
                    class="btn btn-danger"
                >
                    Time Out
                </button>




            </div>




        </form>




    </div>




    <!-- ATTENDANCE TABLE -->




    <div class="card-box">




        <h2 class="section-title">
            Attendance Records
        </h2>




        <div class="attendance-card">


<table class="attendance-table">




            <thead class="table-dark">




                <tr>




                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Time In</th>
                    <th>Time Out</th>
                    <th>Late Minutes</th>
                    <th>Overtime Hours</th>
                    <th>Overtime Pay</th>
                    <th>Work Date</th>
                    <th>Status</th>
                    <th>Remarks</th>




                </tr>




            </thead>




            <tbody>




                <?php while($row = mysqli_fetch_assoc($attendance_records)) { ?>




                <tr>




                    <td>
                        <?php echo $row['employee_id']; ?>
                    </td>




                    <td>
                        <?php echo $row['fullname']; ?>
                    </td>




                    <td>




                        <?php




                        if($row['time_in']){




                            echo date(
                                'h:i:s A',
                                strtotime($row['time_in'])
                            );




                        }else{




                            echo '-';




                        }




                        ?>




                    </td>




                    <td>




                        <?php




                        if($row['time_out']){




                            echo date(
                                'h:i:s A',
                                strtotime($row['time_out'])
                            );




                        }else{




                            echo '-';




                        }




                        ?>




                    </td>




                    <td>




                        <?php
                        echo $row['late_minutes'];
                        ?>




                        mins




                    </td>




                    <td>




                        <?php
                        echo $row['overtime_hours'];
                        ?>




                        hrs




                    </td>




                    <td>




                        ₱<?php
                        echo number_format(
                            $row['overtime_pay'],
                            2
                        );
                        ?>




                    </td>




                    <td>




                        <?php
                        echo date(
                            'F d, Y',
                            strtotime($row['work_date'])
                        );
                        ?>




                    </td>




                    <td>




                        <?php




                        if($row['status'] == 'Late'){




                            echo '
                            <span class="badge bg-warning">
                            Late
                            </span>
                            ';




                        }elseif($row['status'] == 'Absent'){




                            echo '
                            <span class="badge bg-danger">
                            Absent
                            </span>
                            ';




                        }else{




                            echo '
                            <span class="badge bg-success">
                            Present
                            </span>
                            ';




                        }




                        ?>




                    </td>




                    <td>




                        <?php
                        echo $row['remarks'];
                        ?>




                    </td>




                </tr>




                <?php } ?>




            </tbody>




        </table>




    </div>




</div>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>




<script>




function updateClock(){




    const now = new Date();




    const options = {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    };




    document.getElementById("liveClock").innerHTML =
        now.toLocaleString('en-US', options);




}




updateClock();




setInterval(updateClock, 1000);




</script>




</body>
</html>


