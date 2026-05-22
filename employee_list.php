<?php
include 'config.php';

/* DELETE EMPLOYEE */

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    mysqli_query($conn,"
        DELETE FROM employees
        WHERE id='$id'
    ");

    header("Location: employee_list.php");
}

/* FETCH EMPLOYEES */

$employees = mysqli_query($conn,"
    SELECT *
    FROM employees
    ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Employee List
    </title>

    <!-- BOOTSTRAP -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- ICONS -->

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <!-- CSS -->

    <link
        rel="stylesheet"
        href="style.css"
    >

</head>

<body>

<!-- SIDEBAR -->

<?php include 'sidebar.php'; ?>

<!-- MAIN -->

<div
    class="main"
    id="main"
>

    <!-- PAGE -->

    <div class="card-box">

        <!-- TOP -->

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">

            <div>

                <h1 class="page-title mb-2">
                    Employee List
                </h1>

                <p
                    class="text-muted"
                    style="font-size:20px;"
                >
                    Manage all registered employees
                </p>

            </div>

            <a
                href="register_employee.php"
                class="btn btn-primary"
            >

                <i class="bi bi-plus-lg"></i>

                Add Employee

            </a>

        </div>

        <!-- TABLE -->

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>
                            Employee ID
                        </th>

                        <th>
                            Photo
                        </th>

                        <th>
                            Name
                        </th>

                        <th>
                            Email
                        </th>

                        <th>
                            Position
                        </th>

                        <th>
                            Daily Rate
                        </th>

                        <th>
                            Status
                        </th>

                        <th>
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                <?php
                while($row = mysqli_fetch_assoc($employees)){
                ?>

                    <tr>

                        <!-- EMPLOYEE ID -->

                        <td
                            style="
                                font-weight:700;
                                font-size:22px;
                            "
                        >
                            <?php echo $row['employee_id']; ?>
                        </td>

                        <!-- PHOTO -->

                        <td>

                            <?php
                            if(!empty($row['profile_image']) && file_exists("uploads/".$row['profile_image'])){
                            ?>

                                <img
                                    src="uploads/<?php echo $row['profile_image']; ?>"
                                    width="60"
                                    height="60"
                                    style="
                                        border-radius:50%;
                                        object-fit:cover;
                                    "
                                >

                            <?php
                            }else{
                            ?>

                                <div
                                    style="
                                        width:60px;
                                        height:60px;
                                        border-radius:50%;
                                        background:#dbeafe;
                                        display:flex;
                                        align-items:center;
                                        justify-content:center;
                                        color:#2563eb;
                                        font-size:28px;
                                    "
                                >

                                    <i class="bi bi-person-fill"></i>

                                </div>

                            <?php } ?>

                        </td>

                        <!-- NAME -->

                        <td
                            style="
                                font-size:18px;
                                font-weight:600;
                            "
                        >
                            <?php echo $row['fullname']; ?>
                        </td>

                        <!-- EMAIL -->

                        <td>
                            <?php echo $row['email']; ?>
                        </td>

                        <!-- POSITION -->

                        <td>
                            <?php echo $row['position']; ?>
                        </td>

                        <!-- DAILY RATE -->

                        <td>

                            ₱<?php echo number_format($row['daily_rate'],2); ?>

                        </td>

                        <!-- STATUS -->

                        <td>

                            <span
                                class="badge bg-success"
                                style="
                                    padding:10px 15px;
                                    border-radius:12px;
                                    font-size:14px;
                                "
                            >

                                <?php echo $row['status']; ?>

                            </span>

                        </td>

                        <!-- ACTION -->

                        <td>

                            <div class="d-flex gap-2">

                                <!-- VIEW -->

                                <a
                                    href="view_employee.php?id=<?php echo $row['id']; ?>"
                                    class="btn btn-primary btn-sm"
                                >

                                    <i class="bi bi-eye-fill"></i>

                                </a>

                                <!-- DELETE -->

                                <a
                                    href="?delete=<?php echo $row['id']; ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Delete employee?')"
                                >

                                    <i class="bi bi-trash-fill"></i>

                                </a>

                            </div>

                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<!-- JS -->

<script src="script.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>