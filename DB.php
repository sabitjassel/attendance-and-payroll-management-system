<?php

include 'config.php';

$id = $_GET['id'];

$query = "SELECT * FROM employees WHERE id='$id'";

$result = mysqli_query($conn, $query);

$employee = mysqli_fetch_assoc($result);

?>