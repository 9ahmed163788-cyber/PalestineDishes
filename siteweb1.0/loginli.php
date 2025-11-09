<!DOCTYPE html>
<head>
<title>login</title>
<link rel="shortcut icon" href="img/inscription.png" type="image/x-icon">
<style>
body {font-family: Arial, Helvetica, sans-serif;}
form {border: 3px solid #f1f1f1;}
h2{
    text-align: center;
    
}
input[type=text], input[type=password] {
  width: 100%;
  padding: 12px 20px;
  margin: 8px 0;
  display: inline-block;
  border: 1px solid #ccc;
  box-sizing: border-box;
}

button {
  background-color: #04AA6D;
  color: white;
  padding: 14px 20px;
  margin: 8px 0;
  border: none;
  cursor: pointer;
  width: 100%;
}

button:hover {
  opacity: 0.8;
}

.cancelbtn {
  width: auto;
  padding: 10px 18px;
  background-color: #f44336;
}

.imgcontainer {
  text-align: center;
  margin: 24px 0 12px 0;
}

img.avatar {
  width: 20%;
  border-radius: 30%;
}

.container {
  padding: 16px;
}

span.psw {
  float: right;
  padding-top: 16px;
}

</style>
</head>
<body>
<?php
require_once'navbar.php'
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
<main class="container">
<h2>Login </h2>

<form action="" method="POST" enctype="multipart/form-data">
  <div class="imgcontainer">
    <img src="img/avatar.png" alt="Avatar" class="avatar">
  </div>

  <div class="container">
    <label for="email"><b>Email</b></label>
    <input type="text" placeholder="Enter Email" name="email" required>

    <label for="password"><b>Password</b></label>
    <input type="password" placeholder="Enter Password" name="password" required>
        
    <button type="submit" name="login" style="width: 80%;">Login</button>
    <button name="login" style="width: 19%!important;background-color: #000000db;" onclick="window.location.href='livrer.php'">Inscrire</button>
    </a>
  </div>

</main>
</body>

</html>
<?php
if(isset($_POST['login']))
{
    $username = "root";
    $password = "";
      $conn = new PDO("mysql:host=localhost;dbname=projet;", $username, $password);
$login = $conn->prepare("SELECT * FROM livere WHERE email=:email AND password=:password");  
$login->bindParam("email",$_POST['email']);
$login->bindParam("password",$_POST['password']);
$login->execute();
if($login->rowCount()===1){
    echo'binevune';

}else{
echo'<div class="alert alert-danger" role="alert">
email ou password incorrect !
</div>';
}
}










?>