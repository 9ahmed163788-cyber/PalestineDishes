<?php 
$serveur="localhost";
$user = "root";
$pw = "";
$bdd="projet";
$conn = new mysqli($serveur,$user,$pw,$bdd);
?>


<html>

<head>
    <title>ajoute article</title>
    <meta charset="UTF-8">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
    <link rel="shortcut icon" href="img/home.jpg" type="image/x-icon">
    <style>
    h1 {
        text-align: center;
    }

    #container {
        width: 600px;
        margin: 100% auto;
        margin-top: 100%;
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
        color: #F30;
        border: 1px solid #fff;
    }
    </style>
</head>

<body>
    <div class="container">
        <form name="fromAdd" action="" method="POST" class="formilaire" enctype="multipart/form-data">
            <input type="hidden" name="id" id="id" />
            <script>
            function readCookie(name) {
                let id = 0;
                document.cookie.split(';').forEach(function(el) {
                    let [k, v] = el.split('='); 
                    if(k.trim()=="id") id = v;
                })
                return id;
            }
            document.getElementById("id").value = readCookie(id);
            </script>
            <h1>ajoute article</h1>
            <div class="form-group">
                <label for="email">Titre:</label>
                <input type="text" class="form-control" id="email" placeholder="titre" name="titre">
            </div><br>
            <div class="mb-3">
                <label for="exampleFormControlTextarea1" class="form-label">content</label>
                <textarea class="form-control" name="content" id="exampleFormControlTextarea1" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label for="email">prix:</label>
                <input type="number" class="form-control" id="email" placeholder="Enter prix" name="prix">
            </div><br>
            <div class="mb-3">
                <label for="formFile" class="form-label">photo:</label>
                <input type="file" name="photo" class="form-control">
            </div>

            <input type="submit" name="btadd" value="AJOUTE" id="sumbit" class="sumbit"><br>
            <a class="btn btn-success mt-4" href="ajoute.php"> retour au tableau </a>
            <?php 
                session_start();
            ?>
            <?php


if(isset($_POST['btadd'])){


    $id     =   $_POST['id'];
    $tit    =   $_POST['titre'];
    $con    =   $_POST['content'];
    $prix   =   $_POST['prix'];
    $image  =   $_FILES["photo"]["name"];

    

    $reqAdd="INSERT INTO posts(titre,content,prix,photo,cusineur_id)VALUE('$tit','$con','$prix','$image','$id')";
    $res=mysqli_query($conn,$reqAdd);
    if($res){
    echo "<div class='alert alert-success mt-5'>  INSERTOIN DES DONNE VALIDE </div>";

    }else{ 
        echo"ECHEC D'INSRTION DES DONNES\n".$reqAdd;
    }
    }
?>
            </from>
    </div>
</body>

</html>