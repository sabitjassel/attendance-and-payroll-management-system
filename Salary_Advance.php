<?php

include 'config.php';

/* ADD SALARY ADVANCE */

if(isset($_POST['add_advance'])){

    $employee_id = $_POST['employee_id'];
    $amount = $_POST['amount'];
    $reason = $_POST['reason'];
    $advance_date = $_POST['advance_date'];

    mysqli_query($conn, "

        INSERT INTO salary_advance
        (
            employee_id,
            amount,
            reason,
            advance_date,
            status
        )

        VALUES
        (
            '$employee_id',
            '$amount',
            '$reason',
            '$advance_date',
            'Pending'
        )

    ");

}

/* APPROVE */

if(isset($_GET['approve'])){

    $id = $_GET['approve'];

    mysqli_query($conn, "

        UPDATE salary_advance
        SET status='Approved'
        WHERE id='$id'

    ");

}

/* REJECT */

if(isset($_GET['reject'])){

    $id = $_GET['reject'];

    mysqli_query($conn, "

        UPDATE salary_advance
        SET status='Rejected'
        WHERE id='$id'

    ");

}

/* FETCH EMPLOYEES */

$employees = mysqli_query($conn, "

    SELECT *
    FROM employees
    ORDER BY fullname ASC

");

/* FETCH ADVANCES */

$advances = mysqli_query($conn, "

    SELECT
        salary_advance.*,
        employees.fullname,
        employees.employee_id

    FROM salary_advance

    INNER JOIN employees
    ON salary_advance.employee_id = employees.id

    ORDER BY salary_advance.id DESC

");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Salary Advance</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="style.css">

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main" id="main">

    <!-- FORM -->

    <div class="card-box">

        <h1 class="page-title">
            Salary Advance
        </h1>

        <form method="POST" class="row g-4">

            <div class="col-md-6">

                <label class="form-label">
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

                    <?php while($row = mysqli_fetch_assoc($employees)) { ?>

                        <option value="<?php echo $row['id']; ?>">

                            <?php echo $row['employee_id']; ?>

                            -

                            <?php echo $row['fullname']; ?>

                        </option>

                    <?php } ?>

                </select>

            </div>

            <div class="col-md-6">

                <label class="form-label">
                    Amount
                </label>

                <input
                    type="number"
                    step="0.01"
                    name="amount"
                    class="form-control"
                    placeholder="Enter Amount"
                    required
                >

            </div>

            <div class="col-md-6">

                <label class="form-label">
                    Advance Date
                </label>

                <input
                    type="date"
                    name="advance_date"
                    class="form-control"
                    required
                >

            </div>

            <div class="col-12">

                <label class="form-label">
                    Reason
                </label>

                <textarea
                    name="reason"
                    class="form-control"
                    placeholder="Enter Reason"
                ></textarea>

            </div>

            <div class="col-12">

                <button
                    type="submit"
                    name="add_advance"
                    class="btn btn-primary"
                >
                    Save Salary Advance
                </button>

            </div>

        </form>

    </div>

    <!-- TABLE -->

    <div class="card-box">

        <h2 class="section-title">
            Salary Advance Records
        </h2>

        <table class="table table-hover align-middle">

            <thead class="table-dark">

                <tr>

                    <th>Employee ID</th>
                    <th>Employee</th>
                    <th>Amount</th>
                    <th>Reason</th>
                    <th>Advance Date</th>
                    <th>Status</th>

                </tr>

            </thead>

            <tbody>

            <?php while($row = mysqli_fetch_assoc($advances)) { ?>

                <tr>

                    <td>

                        <?php echo $row['employee_id']; ?>

                    </td>

                    <td>

                        <?php echo $row['fullname']; ?>

                    </td>

                    <td>

                        ₱<?php

                        echo number_format(
                            $row['amount'] ?? 0,
                            2
                        );

                        ?>

                    </td>

                    <td>

                        <?php echo $row['reason']; ?>

                    </td>

                    <td>

                        <?php

                        echo date(
                            'F d, Y',
                            strtotime($row['advance_date'])
                        );

                        ?>

                    </td>

                    <td>

                    <?php

                    if($row['status'] == 'Pending'){

                    ?>

                        <a
                            href="?approve=<?php echo $row['id']; ?>"
                            class="btn btn-success btn-sm"
                        >
                            Approve
                        </a>

                        <a
                            href="?reject=<?php echo $row['id']; ?>"
                            class="btn btn-danger btn-sm"
                        >
                            Reject
                        </a>

                    <?php

                    }elseif($row['status'] == 'Approved'){

                        echo "
                        <span class='badge bg-success'>
                            Approved
                        </span>
                        ";

                    }else{

                        echo "
                        <span class='badge bg-danger'>
                            Rejected
                        </span>
                        ";

                    }

                    ?>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<script src="script.js"></script>

<script src="script.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<body>

<?php include 'sidebar.php'; ?>

<div class="main" id="main">


</div>

<script src="script.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>