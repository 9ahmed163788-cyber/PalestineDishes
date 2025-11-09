<?php

session_start();
$serveur="localhost";
$user = "root";
$pw = "";
$bdd="projet";
  $conn = new mysqli($serveur,$user,$pw,$bdd);
if($conn)
{
    // echo "Database Connected";
}
if(!$_SESSION['username'])
{
    header('Location: login.php');
}
?>