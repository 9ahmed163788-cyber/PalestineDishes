    <?php 
$serveur="localhost";
$user = "root";
$pw = "";
$bdd="projet";
  $conn = new mysqli($serveur,$user,$pw,$bdd);
?>

<html>
<head>
<title>Livraison repas</title>
<meta charset="UTF-8">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
<link rel="shortcut icon" href="img/home.jpg" type="image/x-icon">
<style></style>
</head>
<body>
    <?php
if(isset($_GET['suprepas'])){

    $sup=$_GET['suprepas'];
    $erqDelete="DELETE FROM posts WHERE titre='$sup'";
    $res=mysqli_query($conn,$erqDelete);
}
if($res)
{
echo"la suprission a été correctement effectuée";
}else{
    echo"la suprission a échec";


}
?>
<a class="btn btn-drak mt-4" href="ajoute.php"> retour au tableau </a>
</body>

</html>
