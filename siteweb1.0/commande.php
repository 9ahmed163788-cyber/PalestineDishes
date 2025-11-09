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
    label {
        margin-top: 16px;
        margin-bottom: 8px;
    }
    </style>
</head>

<body>

    <div class="container">
    <h2 style="margin-top: 8px;margin-bottom: 32px;text-align: center;font-size: 48px;">Liste Repas</h2>
        <?php
//   $filterByRegion = isset($_GET['region']) ? $_GET['region'] : false;

// $aff=mysqli_query($conn,"SELECT * FROM posts");
// echo '<div class="row d-flex justify-content-center">';
// while($linge=mysqli_fetch_assoc($aff)){
//   if($filterByRegion != false && mysqli_fetch_assoc(
//     mysqli_query($conn,"SELECT * FROM cusine WHERE id = ".$linge['cusineur_id'])
//     )['region'] !== $filterByRegion
//   ) continue;

  $filterByCuisiner = isset($_GET['cusine_id']) ? $_GET['cusine_id'] : false;

$aff=mysqli_query($conn,"SELECT * FROM posts");
echo '<div class="row d-flex justify-content-center">';
while($linge=mysqli_fetch_assoc($aff)){
  if($filterByCuisiner != false 
  && $linge['cusineur_id'] !== $filterByCuisiner) continue;

?>
        <div class="card col-md-4 m-1" style="width: 18rem;">
            <img class="card-img-top" src="admin/upload/<?php echo $linge['photo'] ?>" alt="Card image cap" height="168">
            <div class="card-body">
                <h5 class="card-title"><?php echo $linge['titre'] ?></h5>
                <p class="card-text"><?php echo $linge['content'] ?></p>
                
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><?php echo $linge['prix'] . ' DA' ?></li>
                <li class="list-group-item">
                    <button class="commander_style" onclick="ajouterPanier(event, <?php echo $linge['id'] ?> )"
                        style="width: 75%">Commander</button>
                    <input type="number" id="article_<?php echo $linge['id'] ?>" min="0" style="width: 20%" value="0">
                </li>
            </ul>
        </div>
        <?php }?>
    </div>

    <h2 style="margin-top: 32px;margin-bottom: 32px;text-align: center;font-size: 48px;">Commande Repas</h2>
    <form action="" method="POST" enctype="multipart/form-data" style="margin-bottom: 64px;">

        <input type="hidden" id="articles" name="articles">
        <input type="hidden" id="quantities" name="quantities">
        <input type="hidden" name="id_cusine" value="<?php echo $_GET['cusine_id'] ?>">

        <div class="form-group">
            <label for="email">Nom:</label>
            <input type="text" class="form-control" id="email" placeholder="Enter nom" name="nom" required>
        </div>
        <div class="form-group">
            <label for="pwd">Prenom:</label>
            <input type="text" class="form-control" id="pwd" placeholder="Enter prenom" name="prenom" required>
        </div>
        <div class="form-group">
            <label for="email">Email:</label>
            <input type="email" class="form-control" id="email" placeholder="Enter email" name="email" required>
        </div>
        <div class="form-group">
            <label for="email">Numero de telephone:</label>
            <input type="number" class="form-control" id="email" placeholder="Enter numero de telephone" name="num" required>
        </div>
        <div class="form-group">
            <label for="email">Date de livraison:</label>
            <input type="datetime-local" class="form-control" id="email" placeholder="Enter date de commande" name="date" required>
        </div>
        <div class="form-group">
            <label for="email">Adresse de livraison:</label>
            <input type="text" class="form-control" id="email" placeholder="Enter Adresse de livraison"
                name="adresse_de_livraison" required>
        </div>
        <button type="submit" name="commande" class="btn btn-warning" style="margin-top: 32px;">commande</button>


        <script>
        function ajouterPanier(event, id) {
            const element = event.target;
            const articles = document.getElementById('articles');
            const article = document.getElementById('article_' + id);
            const quantities = document.getElementById('quantities');

            if (element.innerHTML === "Commander") {
                element.innerHTML = "Annuler";
                element.setAttribute('class', 'annuler_style')

                articles.value += + id + ","
                quantities.value += article.value + ",";

            } else {
                element.innerHTML = "Commander";
                element.setAttribute('class', 'commander_style')

                const _articles = articles.value.split(',')
                const _quantity = quantities.value.split(',')

                const index = _articles.indexOf(id.toString())
                _articles.splice(index, 1);
                _quantity.splice(index, 1);
                articles.value = _articles.toLocaleString();
                quantities.value = _quantity.toLocaleString();
            }

            console.log("articles.value: ", articles.value);
            console.log("quantities.value: ", quantities.value);
        }
        </script>

        <?php 
if(isset($_POST['commande'])){

    $nom        =   $_POST['nom'];
    $prenom     =   $_POST['prenom'];
    $email      =   $_POST['email'];
    $num_tele   =   $_POST['num'];
    $date_com   =   $_POST['date'];
    $addr_com   =   $_POST['adresse_de_livraison'];
    $articles   =   $_POST['articles'];
    $quantities =   $_POST['quantities'];
    $id_cusine  =   $_POST['id_cusine'];
// $qun=$_POST['qun'];

$query="INSERT INTO commande(nom,prenom,email,num_telephone,date_commande,Adresse_de_livraison,articles,quantities,id_cusine) VALUE ('$nom','$prenom','$email','$num_tele','$date_com','$addr_com','$articles','$quantities','$id_cusine')";
$res=mysqli_query($conn,$query);
if($res){   
  echo'<div class="alert alert-success" role="alert">
  LA COMMANDE A été VALIDE
</div>';
}else{ 
  echo'<div class="alert alert-danger" role="alert">
  ECHEC 
</div>';
}
}
?>
    </form>
    </div>

</body>

</html>