<?php 
  $serveur="localhost";
  $user = "root";
  $pw = "";
  $bdd="projet";
  $conn = new mysqli($serveur,$user,$pw,$bdd);
?>
<html>

<head>
    <title>livraison repas</title>
    <meta charset="UTF-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
    <link rel="shortcut icon" href="img/home.jpg" type="image/x-icon">
    <style>
    body {
        margin: 0;
        padding: 0;
        width: 100%;
        height: 100%;
    }

    #entete {
        margin: 0;
        padding: 0;
        width: 100%;
        height: 100%;
        position: relative;
        overflow: hidden;
        background-color: transparent;
        z-index: 1;
    }

    .video_entete {
        left: 0;
        width: 100%;
        height: 100%;
        position: absolute;
        z-index: 0;
        object-fit: cover;
        object-position: center;
        right: 0;
        bottom: 0;

    }

    .nomsite {
        font-size: 150px;
        text-align: center;
        margin: 0;
        padding-top: 5%;
        color: #fff;
        position: relative;
        font-family: 'Gill Sans', 'Gill Sans MT', Calibri, 'Trebuchet MS', sans-serif;
    }

    #formmenu {
        position: relative;
        border: 3px solid#fff;
        border-left: none;
        border-right: none;
        margin-left: auto;
        margin-right: auto;
        width: 70%;
        height: 10%;
        text-align: center;
        padding: 2%;
    }

    #motcle {
        height: 30px;
        width: 300px;
        border: none;
        padding-left: 2%;
    }

    .btfind {
        height: 30px;
        width: 300px;
        border: none;
        background-color: #f30;
        color: #fff;
    }

    #article {
        width: 200px;
        margin-left: auto;
        margin-right: auto;
        padding: 2%;
        vertical-align: middle;
    }

    #repas {
        border: 2px solid#999;
        width: 200px;
        min-height: 200px;
        margin: 10px;
        padding-left: 4px;
        float: left;
    }

    #repas img {
        margin: 5px;
        width: 180px;
        height: 200px;
    }

    a {
        position: relative;
        float: inline-end;
    }

    h1 {
        text-align: center;
        color: #f30;

    }
    </style>
    <?php
require_once'navbar.php'
?>

<body>
    <div id="entete">
        <video loop autoplay="autoplay" class="video_entete">
            <source src="img/ent.mp4" type="video/mp4" />
        </video>
        <p class="nomsite">BIENVENUE!</p>

        <div id="formmenu" style="display: flex;justify-content: center;align-items: center;">
            <!-- <form name="formmenu" style="margin-top: 16px;" method="GET" action="commande.php">
                <input id="motcle" type="text" name="region" placeholder="Recherche......" />
                <input class="btfind" type="submit" name="btsumbit" value="Recherche" />
            </form> -->
            <form name="formmenu" style="margin-top: 16px;" method="GET" action="liste_cuisinier.php">
                <input id="motcle" type="text" name="region" placeholder="Recherche La region" />
                <input class="btfind" type="submit" name="btsumbit" value="region" />
            </form>
        </div>

    </div>
    </br>
    <div class="menu mb-5">
        <h1>MENU</h1>
    </div>
    <?php
if(isset($_POST['btsumbit'])){
  $mc=$_POST['motcle'];
  $reqselect="SELECT * FROM posts WHERE titre like '%$mc%'";
}
else{
  $reqselect="SELECT * FROM posts ORDER BY ID DESC LIMIT 8 ";
}
$aff=mysqli_query($conn,$reqselect);
echo '<div class="row d-flex justify-content-center">';
while($linge=mysqli_fetch_assoc($aff)){
?>
    <div class="card col-md-4 m-1" style="width: 18rem;">
        <img class="card-img-top" src="admin/upload/<?php echo $linge['photo'] ?>" alt="Card image cap" height="168">
        <div class="card-body">
            <h5 class="card-title"><?php echo $linge['titre'] ?></h5>
            <p class="card-text"><?php echo $linge['content'] ?></p>
        </div>
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><?php echo $linge['prix'] . ' DA' ?></li>
        </ul>
    </div>
    <?php }?>
    </div>
    </div>
    <div class="d-flex justify-content-center">
        
        <button name="login"
            style="margin-top: 10px;margin-bottom: 10px;width: 10%!important;background-color: #008000b0;color: white;font-size: larger;font-weight: 600;"
            onclick="window.location.href='commande.php'">Commander</button>
    </div>
    <div>
        <!-- Footer -->
        <footer class="text-center text-lg-start bg-light text-muted" style="clear:both">
            <!-- Section: Social media -->
            <section class="d-flex justify-content-center justify-content-lg-between p-4 border-bottom">
                <!-- Left -->
                <div class="me-5 d-none d-lg-block">
                    <span>Connectez-vous avec nous sur les réseaux sociaux:</span>
                </div>
                <!-- Left -->

                <!-- Right -->
                <div>
                    <a href="" class="me-4 text-reset">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="" class="me-4 text-reset">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="" class="me-4 text-reset">
                        <i class="fab fa-google"></i>
                    </a>
                    <a href="" class="me-4 text-reset">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="" class="me-4 text-reset">
                        <i class="fab fa-linkedin"></i>
                    </a>
                    <a href="" class="me-4 text-reset">
                        <i class="fab fa-github"></i>
                    </a>
                </div>
                <!-- Right -->
            </section>
            <!-- Section: Social media -->

            <!-- Section: Links  -->
            <section class="">
                <div class="container text-center text-md-start mt-5">
                    <!-- Grid row -->
                    <div class="row mt-3">
                        <!-- Grid column -->
                        <div class="col-md-3 col-lg-4 col-xl-3 mx-auto mb-4">
                            <!-- Content -->
                            <h6 class="text-uppercase fw-bold mb-4">
                                <i class="fas fa-gem me-3"></i>livre repas
                            </h6>
                            <p>
                                Les commandes se font à l'avance "la veille ou le jour même matin avant 24h".
                            </p>
                        </div>
                        <!-- Grid column -->

                        <!-- Grid column -->

                        <!-- Grid column -->

                        <!-- Grid column -->
                        <div class="col-md-3 col-lg-2 col-xl-2 mx-auto mb-4">
                            <!-- Links -->
                            <h6 class="text-uppercase fw-bold mb-4">
                                About Us
                            </h6>
                            <p>
                                <a href="#" class="text-reset">cusineur</a>
                            </p>
                            <p>
                                <a href="#" class="text-reset">livrer</a>
                            </p>
                            <p>
                                <a href="#" class="text-reset">contect</a>
                            </p>
                            <p>
                                <a href="#" class="text-reset">Help</a>
                            </p>
                        </div>
                        <!-- Grid column -->

                        <!-- Grid column -->
                        <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
                            <!-- Links -->
                            <h6 class="text-uppercase fw-bold mb-4">
                                Contact
                            </h6>
                            <p><i class="fas fa-home me-3"></i> CHLEF</p>
                            <p>
                                <i class="fas fa-envelope me-3"></i>
                                livre_repas@gmail.com
                            </p>
                            <p><i class="fas fa-phone me-3"></i> 07 95 54 41 94</p>
                            <p><i class="fas fa-print me-3"></i> 06 76 27 89 42</p>
                        </div>
                        <!-- Grid column -->
                    </div>
                    <!-- Grid row -->
                </div>
            </section>
            <!-- Section: Links  -->

            <!-- Copyright -->
            <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.05);">
                © 2021 Copyright:
                <a class="text-reset fw-bold" href="#">livre repas </a>
            </div>
            <!-- Copyright -->
        </footer>
        <!-- Footer -->
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>