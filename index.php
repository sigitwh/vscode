<?php

main();
main();
main();

function database() {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbts = "pasien";
    $conn = mysqli_connect($host, $user, $pass, $dbts);
    return $conn;
}

function main() {
    $sesi = $_SESSION["nama_user"];
    if ($sesi=='') {
        tampilkan_halaman_login();
    }
}

fungsion tampilkan_halaman_login() {
    echo "Ini halaman login";
}

?>
