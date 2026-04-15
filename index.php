<?php
session_start(); 
if(!isset($_SESSION["admin"])) { 
    header("Location: login.php"); 
    exit();
}

echo "Selamat datang " . $_SESSION["admin"];
?>

<form method="POST">
</form>

<?php
if(isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
}
?>