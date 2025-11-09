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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
    <link rel="shortcut icon" href="img/home.jpg" type="image/x-icon">
    <style>
    #global {
        width: 100%;
        padding: 32px;
    }

    #global #tableau {
        background: #fff;
        width: 100%;
        display: inline-block;
        border: 1px solid #f1f1f1;
        box-shadow: 0 0 20px 0 rgba(0, 0, 0, 0.2), 0 5px 5px 0 rgba(0, 0, 0, 0.25);
        min-height: 100px;
        vertical-align: middle;
        padding: 20px;
        margin: 5px;
    }

    table {
        caption-side: bottom;
    }

    th,
    td {

        border: non;
        padding: 10px;
    }

    th {
        border: none;
        background: color #f30;
        padding: 10px;
    }

    .phrepas {

        width: 130px;
        height: 100px;
        border-radius: 5%;
        border: 1px solid;
    }
    </style>

</head>

<body>

    <div id="global">
        <div id="profile" style="display: flex;justify-content: space-between;align-items: center;">
            <p class="ml-4"> <?php 
                session_start();
                echo"binevune : ".$_SESSION['monlogin']."<br/>";
                $req="SELECT *FROM cusine where email";
                $res=mysqli_query($conn,$req);
                $ligne=mysqli_fetch_assoc($res);
            ?></p>
            <a class="btn btn-info mr-4" href="deconnecte.php">Deconnecte </a>
        </div>
        <div id="tableau">
            <div class="d-flex justify-content-between" >
                <div>
                    <h1>liste de repas</h1>
                </div>
                <div>
                    <a href="commende_cuisine.php" class="btn btn-dark">Commande</a>
                </div>
                <div>
                    <p>
                        <?php
                            $reqselect="select * from posts inner join cusine on posts.cusineur_id=cusine.id where email='$_SESSION[monlogin]' ";
                            $res=mysqli_query($conn,$reqselect);
                            $nbr=mysqli_num_rows($res);
                            echo"<p>Total <b>" .$nbr. "</b> MENU</p>";
                        ?>
                    </p>
                </div>
                <div>
                    <a href="article.php"><img src="img/aj.png" width="32px" height="32px"></a>
                </div>
            </div>
            <table width="100%" border="1">
                <tr>

                    <th>titre</th>
                    <th>content</th>
                    <th>prix de repas</th>
                    <th>photo</th>
                    <th>supprime</th>
                    <th>modifier</th>
                </tr>
                <?php
                    // $reqselect="SELECT * FROM `posts`  inner join cusine on posts.cusineur_id=cusine.id where email='$_SESSION[monlogin]'";
                    $reqselect="SELECT posts.titre, posts.id, posts.content,posts.prix, posts.photo , cusine.email
                    FROM posts 
                    INNER JOIN cusine ON posts.cusineur_id = cusine.id where email = '$_SESSION[monlogin]'";
                    $res=mysqli_query($conn,$reqselect);
                    while($ligne=mysqli_fetch_assoc($res)){
                ?>

                <tr>
                    <td><?php echo $ligne['titre'];?></td>
                    <td><?php echo $ligne['content'];?></td>
                    <td><?php echo $ligne['prix'];?></td>
                    <td><img src="admin/upload/<?php echo $ligne['photo'] ?>" alt="<?php echo $ligne['photo'];?>" class="phrepas"></td>
                    <td><a href="sup.php?suprepas=<?php echo $ligne['titre'];?>"><img src="img/supp.jfif" width="50px"
                                height="50px"></a></td>
                    <td><a href="modf.php?mod=<?php echo $ligne['id'];?>"><img src="img/edit.jpg" width="50px"
                                height="50px"></a></td>
                </tr>
                <?php 
}
?>
            </table>
        </div>

    </div>
</body>

</html>