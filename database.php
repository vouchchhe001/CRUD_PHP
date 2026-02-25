<?php
try {
    $db_server = "localhost";
    $db_user = "root";
    $db_pass = "";
    $db_name = "procode";

    $conn = mysqli_connect("localhost", "root", "", "procode");
} catch (mysqli_sql_exception) {
    echo "could not connect it";
}

if ($conn) {
    echo "Connected";
}
