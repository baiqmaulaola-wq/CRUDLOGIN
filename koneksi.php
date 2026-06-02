<?php
$conn = mysqli_connect("localhost","root","","crudlogin");

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}

?>