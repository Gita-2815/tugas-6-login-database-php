<?php
$servername = "localhost";
$username = "root"; 
$password = ""; // default XAMPP tidak memakai password
$dbname = "modul6-login";


$conn = mysqli_connect($servername,$username,$password,$dbname);

if(mysqli_connect_errno()) {
    die("connection failed : " . mysqli_connect_error());
}
?>