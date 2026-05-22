<?php

session_start();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<link rel="stylesheet" href="style.css">

</head>

<body>

<?php include 'sidebar.php'; ?>

<div class="main" id="main">

    <div class="card-box">

        <!-- TITLE -->

        <div class="d-flex justify-content-between align-items-center mb-5">

            <h1 class="page-title">
                Edit Profile
            </h1>

            <a
                href="profile.php"
                class="btn btn-secondary"
            >

                <i class="bi bi-arrow-left"></i>

                Back

            </a>

        </div>

        <!-- FORM -->

        <form>

            <div class="row g-4">

                <!-- FULL NAME -->

                <div class="col-md-6">

                    <label class="form-label fw-bold">

                        Full Name

                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="Admin User"
                    >

                </div>

                <!-- USERNAME -->

                <div class="col-md-6">

                    <label class="form-label fw-bold">

                        Username

                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="admin"
                    >

                </div>

                <!-- EMAIL -->

                <div class="col-md-6">

                    <label class="form-label fw-bold">

                        Email Address

                    </label>

                    <input
                        type="email"
                        class="form-control"
                        value="admin@gmail.com"
                    >

                </div>

                <!-- CONTACT -->

                <div class="col-md-6">

                    <label class="form-label fw-bold">

                        Contact Number

                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="+63 912 345 6789"
                    >

                </div>

                <!-- PASSWORD -->

                <div class="col-md-6">

                    <label class="form-label fw-bold">

                        New Password

                    </label>

                    <input
                        type="password"
                        class="form-control"
                        placeholder="Enter new password"
                    >

                </div>

                <!-- CONFIRM PASSWORD -->

                <div class="col-md-6">

                    <label class="form-label fw-bold">

                        Confirm Password

                    </label>

                    <input
                        type="password"
                        class="form-control"
                        placeholder="Confirm password"
                    >

                </div>

            </div>

            <!-- BUTTONS -->

            <div class="mt-5 d-flex gap-3">

                <button
                    type="submit"
                    class="btn btn-primary"
                >

                    <i class="bi bi-check-circle"></i>

                    Save Changes

                </button>

                <a
                    href="profile.php"
                    class="btn btn-danger"
                >

                    Cancel

                </a>

            </div>

        </form>

    </div>

</div>

<script src="script.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>