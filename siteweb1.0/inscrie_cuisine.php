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
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
<style>
   h1{
     text-align: center;
     font-size: 30px;
     color: black;
     text-decoration: underline;
   } 

  
    #container{
width: 600px;
margin: 100% auto;
margin-top: 100%;
    }
    
    .formulaire{
        width: 100%;
        padding: 10px;
        border: 1px solid #f1f1f1;
        background-color: white;
        box-shadow: 0 0 20px 0 rgba(0,0,0,0.2), 0 5px 5px 0 rgba(0,0,0,0.25);
    }
    .zonetext{  
        border-color: #F30;
        color: black; padding: 10px 10px; margin: 20px 12px;
        border: none;
        cursor: pointer;
        width: 100%;
    }
    .sumbit{
        border-color: #F30;
        color: black; padding: 14px 20px; margin: 8px 12px;
        border: none;
        cursor: pointer;
        width: 100%;
    }
    .sumbit :hover{
        background-color: white;
        color:tomato;
        border: 1px solid #fff;
    }
   
</style>
</head>
<body>
<?php
require_once'navbar.php'
?>
<h1>INSCRIE-تسجيل</h1>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">

<div class="container">

<form name="fromAdd" action="" method="POST" class="formilaire" enctype="multipart/form-data">
<div class="form-group">
<label for="formFile" class="form-label">Photo:</label>
<input class="form-control" type="file" id="formFile" placeholder="choisie la photo" name="photo_profile">
                    </div><br>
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
 <label>Numero de telephone</label>
 <input type="text" name="num_telephone" class="form-control" required placeholder="Enter num telephone">
 </div>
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


                    </select>
                    

<input type="submit" name="inscrie" value="inscrie" id="sumbit" class="sumbit">

<?php 
if(isset($_POST['inscrie'])){
 $image=$_FILES['photo_profile']['tmp_name'];
 $traget="img/".$_FILES['photo_profile']['name'];
 move_uploaded_file($image,$traget);
$nom=$_POST['nom'];
$prenom=$_POST['prenom'];
$email=$_POST['email'];
$password=$_POST['password'];
$num_telephone = $_POST['num_telephone'];
$address=$_POST['addresse'];
$region=$_POST['region'];

$reqAdd="INSERT INTO cusine(photo_profile,nom,prenom,email,password,num_telephone,addresse,region) VALUE ('$traget','$nom','$prenom','$email','$password','$num_telephone','$address','$region')";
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
</from>
</div>
</body>
</html>