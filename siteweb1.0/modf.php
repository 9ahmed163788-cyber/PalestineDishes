<?php 
$serveur="localhost";
$user = "root";
$pw = "";
$bdd="projet";
  $conn = new mysqli($serveur,$user,$pw,$bdd);

$id = $_GET['mod'];
?>

<html>
<head>
    <title>modifier article</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
<link rel="shortcut icon" href="img/home.jpg" type="image/x-icon">
<style>
h1{
        text-align: center;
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


<div class="container">
<form name="fromAdd" action="" method="POST" class="formilaire" enctype="multipart/form-data">
  <?php
    $sql = "SELECT * FROM `posts` WHERE `id` = $id";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result)
  ?>
  <h1>modifier un article</h1>
    <input type="hidden" value="<?php echo $id; ?>" name="id_post">
    <div class="form-group">
      <label >Titre:</label>
      <input type="text" class="form-control"   name="titre" value="<?php echo $row['titre'] ?>">
    </div><br>

    <div class="mb-3">
      <label for="exampleFormControlTextarea1" class="form-label">content</label>
      <textarea class="form-control" name="content"  id="exampleFormControlTextarea1" rows="3"><?php echo $row['content'] ?></textarea>
    </div>
    <div class="form-group">
      <label for="email">prix:</label>
      <input type="number" class="form-control" value="<?php echo $row['prix'] ?>" id="email" placeholder="Enter prix" name="prix">
    </div><br>
    <div class="mb-3">
      <label for="formFile" class="form-label"  >photo:</label>
      <input class="form-control" type="file" value="<?php echo $row['photo'] ?>" placeholder="choisie la photo" name="photo">
    </div>
    <input type="submit" name="btmod" value="Mettre a jour" id="sumbit" class="sumbit">
    <a class="btn btn-dark mt-4" href="ajoute.php"> retour au tableau </a>

<?php 
if(isset($_POST['btmod'])){

$id_post  = $_POST['id_post'];
$tit      = $_POST['titre'];
$con      = $_POST['content'];
$prix     = $_POST['prix'];
$image    = $_FILES['photo']['name'];



// $reqUp="UPDATE posts SET content='$con',prix='$prix',photo='$image' WHERE titre='$modifier'";
$reqUp="UPDATE `posts` SET `titre`='$tit',`content`='$con ',`prix`='$prix ', `photo` = '$image'  WHERE id = $id_post  ";
$resultat=mysqli_query($conn,$reqUp);
if($resultat){

echo"mise a jour validée";
header("Refresh:0");

}else{
    echo"mise a jour echec";

}

}
?>

</form>
<div class="d-flex justify-content-center">
  <img src="admin/upload/<?php echo $row['photo'] ?>" alt="<?php echo $row['photo'] ?>">
</div>
</div>
</body>
</html>
