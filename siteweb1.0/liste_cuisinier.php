<?php 
$serveur="localhost";
$user = "root";
$pw = "";
$bdd="projet";
  $conn = new mysqli($serveur,$user,$pw,$bdd);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <title>commandes </title>
    <meta charset="utf-8">
    <link rel="shortcut icon" href="img/home.jpg" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <style>

    .commander_style {
        width: 100%;
        border-color: transparent;
        background-color: #09ab09;
        color: white;
        font-size: 18px;
        font-weight: 700;
    }

    .annuler_style {
        width: 100%;
        border-color: transparent;
        background-color: #f30404;
        color: white;
        font-size: 18px;
        font-weight: 700;
    }
    </style>
</head>

<body>

    <div class="container pt-5">
    <h2 style="margin-top: 32px;margin-bottom: 32px;text-align: center;font-size: 48px;">Liste Des Cuisineur</h2>
        <?php
$filterByRegion = isset($_GET['region']) ? $_GET['region'] : false;
$aff=mysqli_query($conn,"SELECT * FROM cusine WHERE region='$filterByRegion'");
echo '<div class="row d-flex justify-content-center">';
while($linge=mysqli_fetch_assoc($aff)){
?>
        <div class="card col-md-4 m-1" style="width: 18rem;">
            <img class="card-img-top" src="img/chef-cus.jpg" alt="Card image cap" height="200">
            <div class="card-body">
                <h5 class="card-title"><?php echo $linge['nom']." ". $linge['prenom']?></h5>
                <p class="card-text"><?php echo $linge['email'] ?></p>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">
                    <form method="GET" action="commande.php">
                        <input type="hidden" name="cusine_id" value="<?php echo $linge['id']?>">
                        <button class="commander_style" style="width: 100%">Voire</button>
                    </form>
                </li>
            </ul>
        </div>
        <?php }?>
    </div>

    </div>

</body>

</html>