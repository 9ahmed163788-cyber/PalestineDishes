<?php 
$serveur="localhost";
$user = "root";
$pw = "";
$bdd="projet";
  $conn = new mysqli($serveur,$user,$pw,$bdd);
?>

<!DOCTYPE html>
<head>    
<title>inscrie</title>
<link rel="shortcut icon" href="img/inscription.png" type="image/x-icon">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
<style>
   h1{
     text-align: center;
     font-size: 30px;
     color: black;
     
   } 
   #from-control{
width: 400px;
margin: 1% auto;
margin-top: 1%;
    }
</style>
</head>
<body>
<?php
require_once'navbar.php'
?>
<h1>INSCRIE</h1>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
<div class="container">
<form method="POST" action="" enctype="multipart/form-data">
<div class="form-group">
      <label for="email">Name:</label>
      <input type="text" class="form-control" id="email" placeholder="Enter le nom" name="nom">
    </div><br>
    <div class="form-group">
      <label for="email">Prenom:</label>
      <input type="text" class="form-control" id="email" placeholder="Enter le prenom" name="prenom">
    </div><br>
    <div class="form-group">
      <label for="email">Email:</label>
      <input type="email" class="form-control" id="email" placeholder="Enter email" name="email">
    </div><br>
    <div class="form-group">
      <label for="pwd">Password:</label>
      <input type="password" class="form-control" id="pwd" placeholder="Enter password" name="password">
    </div><br>
<div class="form-group">
      <label for="email">addresse:</label>
      <input type="text" class="form-control" id="email" placeholder="Enter addresse" name="addresse">
    </div><br>
<label for="region">Quelle est votre region ? :</label><br/>
                    <select name="region" id="region" >
                    
                        <option value="CHLEF">CHLEF</option>
                        <option value="Labiod Medjadja ">Labiod Medjadja  </option>
                        <option value="Ouled Ben Abdelkader">Ouled Ben Abdelkader</option>
                        <option value="El Hadjadj">El Hadjadj </option>
                        <option value="Oued Fodda<">Oued Fodda</option>
                        <option value="Ouled Fares">Ouled Fares </option>
                        <option value="Sendjas">Sendjas </option>
                        <option value="Ouled Abbes">Ouled Abbes</option>
                        <option value="Oued Sly">Oued Sly</option>
                        <option value="Oum Drou">Oum Drou  </option>
                        <option value="Abu Al-Hasan">Abu Al-Hasan  </option>
                        <option value="Boukadir">Boukadir</option>
                        <option value="El Karimia">El Karimia </option>
                        <option value="Bénairia"> Bénairia </option>
                        <option value="Tadjena"> Tadjena </option>
                        <option value="Taougrite">Taougrite </option>
                        <option value="Beni Haoua">Beni Haoua </option>
                        <option value="Sobha">Sobha </option>
                        <option value="Harchoun">Harchoun </option>
                        <option value="Sidi Akkacha">Sidi Akkacha </option>
                        <option value="Beni Rached">Beni Rached </option>
                        <option value="Talassa">Talassa </option>
                        <option value="Harenfa">Harenfa   </option>
                        <option value="Oued Goussine "> Oued Goussine </option>
                        <option value="Dahra"> Dahra </option>


                    </select> <br>
<button class="btn btn-dark mt-3 mb-5" type="submit" name="inscrie">inscrie</button></form>
</div>
</body>
</html>
<?php 
if(isset($_POST['inscrie'])){
$nom=$_POST['nom'];
$prenom=$_POST['prenom'];
$email=$_POST['email'];
$password=$_POST['password'];
$address=$_POST['addresse'];

$region=$_POST['region'];
$reqAdd="INSERT INTO livere(nom,prenom,email,password,addresse,region) VALUE ('$nom','$prenom','$email','$password','$address','$region')";
$res=mysqli_query($conn,$reqAdd);
if($res){
  echo'<div class="alert alert-success" role="alert">
  INSERTOIN DES DONNE VALIDE
      </div>';
}else{ 
  echo'<div class="alert alert-danger" role="alert">
  ECHEC DE INSRTION DES DONNE
      </div>';
   
}
}
?>