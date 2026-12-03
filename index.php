<?php

function database() {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbts = "pasien";
    $conn = mysqli_connect($host, $user, $pass, $dbts);
    return $conn;
}


?>