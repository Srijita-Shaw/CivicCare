<?php

$conn = mysqli_connect("localhost", "root", "", "civiccare");

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

?>
