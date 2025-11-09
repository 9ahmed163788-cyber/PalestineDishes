<?php 
$serveur="localhost";
$user = "root";
$pw = "";
$bdd="projet";
  $conn = new mysqli($serveur,$user,$pw,$bdd);
?>

<!DOCTYPE html>

<head>
    <title>login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
    <link rel="shortcut icon" href="img/inscription.png" type="image/x-icon">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style>
    h1 {
        text-align: center;
    }

    #container {
        width: 400px;
        margin: 0% auto;
        margin-top: 10%;
    }

    #container h1 {
        width: 38%;
        margin: 0 auto;
        padding-bottom: 10px;

    }

    .formulaire {
        width: 400px;
        padding: 30px;
        border: 1px solid #f1f1f1;
        background-color: #fff;
        box-shadow: 0 0 20px 0 rgba(0, 0, 0, 0.2), 0 5px 5px 0 rgba(0, 0, 0, 0.25);
    }

    .zonetext {
        border-color: #F30;
        color: black;
        padding: 14px 20px;
        margin: 8px 12px;
        border: none;
        cursor: pointer;
        width: 100%;
    }

    .sumbit {
        border-color: #F30;
        color: black;
        padding: 14px 20px;
        margin: 8px 12px;
        border: none;
        cursor: pointer;
        width: 100%;
    }

    .sumbit :hover {
        background-color: white;
        color: tomato;
        border: 1px solid #fff;
    }
    </style>
</head>

<body>
    <?php
require_once'navbar.php'
?>
    <div class="container">
        <h1>connexion</h1>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" placeholder="Enter email" name="email">
            </div><br>
            <div class="form-group">
                <label for="pwd">Password:</label>
                <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="password">
            </div>
            <br>
            <button type="submit" class="btn btn-primary" name="btlogin">Se connecter</button><br>
            <a class="btn btn-success mt-3 " href="inscrie_cuisine.php"> inscre</a>
            <?php 
if(isset($_POST['btlogin'])){
$req="SELECT *FROM cusine where email= '".$_POST['email']."' and password='".$_POST['password']."'";
if($res=mysqli_query($conn,$req)){
    $linge=mysqli_fetch_assoc($res);
    if($linge!=0){
        session_start();
        $_SESSION['monlogin']=$_POST['email'];
        header("location:ajoute.php");
        setcookie('id',$linge['id']);
    }
    else{
        echo'<div class="alert alert-danger" role="alert">
email ou password incorrect !';
    }
}

}
?>
        </form>

    </div>
</body>

</html>