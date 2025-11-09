<?php 
$serveur="localhost";
$user = "root";
$pw = "";
$bdd="projet";
  $conn = new mysqli($serveur,$user,$pw,$bdd);


if(isset($_POST['btlogin'])){
  $req="SELECT *FROM cusine where email= '".$_POST['email']."' and password='".$_POST['password']."'";
  if($res=mysqli_query($conn,$req)){
      $linge=mysqli_fetch_assoc($res);
      if($linge!=0){
          session_start();
          $_SESSION['monlogin']=$_POST['email'];
          header("location:ajoute.php");
  
      }
      else{
          echo'<div class="alert alert-danger" role="alert">
  email ou password incorrect !';
      }
  }
  
  }
  




?>