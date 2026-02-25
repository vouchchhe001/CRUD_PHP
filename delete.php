<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_GET["id"])) {

    $id = $_GET["id"];

    $conn = mysqli_connect("localhost", "root", "", "crud");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "DELETE FROM clients WHERE id = $id";

    if (!mysqli_query($conn, $sql)) {
        die("Delete failed: " . mysqli_error($conn));
    }
}

//Correct redirect syntax
header("Location: /index.php");
exit;
