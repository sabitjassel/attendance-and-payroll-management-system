<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- SIDEBAR -->

<div class="sidebar" id="sidebar">

    <!-- LOGO -->

    <div class="logo">

        <div class="logo-left">

            <div class="logo-icon">

                <i class="bi bi-person-badge-fill"></i>

            </div>

            <h2 class="logo-text">

                Attendance <br>
                & Payroll

            </h2>

        </div>

        <!-- TOGGLE -->

        <button
            class="toggle-btn"
            id="toggleBtn"
        >

            <i class="bi bi-list"></i>

        </button>

    </div>

    <!-- MENU -->

    <ul class="sidebar-menu">

        <!-- DASHBOARD -->

        <li class="menu-title">
            DASHBOARD
        </li>

        <li>

            <a
                href="index.php"
                class="sidebar-link <?= ($current_page == 'index.php') ? 'active' : ''; ?>"
            >

                <div class="sidebar-link-left">

                    <i class="bi bi-grid-fill"></i>

                    <span>Dashboard</span>

                </div>

            </a>

        </li>

        <!-- ATTENDANCE -->

        <li class="menu-title">
            ATTENDANCE
        </li>

        <li>

            <a
                href="Attendance.php"
                class="sidebar-link <?= ($current_page == 'Attendance.php') ? 'active' : ''; ?>"
            >

                <div class="sidebar-link-left">

                    <i class="bi bi-calendar-check"></i>

                    <span>Attendance</span>

                </div>

            </a>

        </li>

        <!-- PAYROLL -->

        <li class="menu-title">
            PAYROLL
        </li>

        <li>

            <a
                href="payroll.php"
                class="sidebar-link <?= ($current_page == 'payroll.php') ? 'active' : ''; ?>"
            >

                <div class="sidebar-link-left">

                    <i class="bi bi-wallet2"></i>

                    <span>Payroll</span>

                </div>

            </a>

        </li>

        <li>

            <a
                href="Salary_Advance.php"
                class="sidebar-link <?= ($current_page == 'Salary_Advance.php') ? 'active' : ''; ?>"
            >

                <div class="sidebar-link-left">

                    <i class="bi bi-cash-stack"></i>

                    <span>Salary Advance</span>

                </div>

            </a>

        </li>

        <!-- MANAGEMENT -->

        <li class="menu-title">
            MANAGEMENT
        </li>

        <li>

            <a
                class="sidebar-link <?= in_array($current_page, ['register_employee.php', 'employee_list.php', 'view_employee.php', 'employee_profile.php']) ? 'active' : ''; ?>"
                data-bs-toggle="collapse"
                href="#employeeMenu"
            >

                <div class="sidebar-link-left">

                    <i class="bi bi-people"></i>

                    <span>Employees</span>

                </div>

                <i class="bi bi-chevron-down"></i>

            </a>

            <!-- SUBMENU -->

            <ul
                class="collapse submenu-list <?= in_array($current_page, ['register_employee.php', 'employee_list.php', 'view_employee.php', 'employee_profile.php']) ? 'show' : ''; ?>"
                id="employeeMenu"
            >

                <li>

                    <a
                        href="register_employee.php"
                        class="sidebar-sublink <?= ($current_page == 'register_employee.php') ? 'active' : ''; ?>"
                    >

                        <i class="bi bi-person-plus"></i>

                        Register Employee

                    </a>

                </li>

                <li>

                    <a
                        href="employee_list.php"
                        class="sidebar-sublink <?= ($current_page == 'employee_list.php') ? 'active' : ''; ?>"
                    >

                        <i class="bi bi-card-list"></i>

                        Employee List

                    </a>

                </li>

            </ul>

        </li>

    </ul>

</div>