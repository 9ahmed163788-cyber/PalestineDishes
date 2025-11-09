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
                $email = $_SESSION['monlogin'];
                $sql = "SELECT * FROM cusine where email = '$email' ";
                $result = mysqli_query($conn, $sql);
                $row = mysqli_fetch_assoc($result);
                $id = $row['id'];
                $is_cus = $row['id'];
            ?></p>
            <a class="btn btn-info mr-4" href="deconnecte.php">Deconnecte </a>
        </div>
        <div id="tableau">
            <div style="display: flex;justify-content: space-between;">
                <h1>liste de repas</h1>
                
                <a href="article.php"><img src="img/aj.png" width="32px" height="32px"></a>
            </div>
            <table width="100%" border="1">
                <tr>

                    <th>titre</th>
                    <th>Quantite</th>
                    <th>prix de repas</th>
                    <th>photo</th>
                    <th>Action</th>
                </tr>
                <?php
                    // $reqselect="SELECT * FROM `commande` WHERE 1";
                    $reqselect="SELECT posts.titre, posts.id, posts.content,posts.prix, posts.photo ,commande.quantities, commande.id_cusine, commande.comm_cof, commande.id AS idComm
                    FROM posts 
                    INNER JOIN commande ON posts.id = commande.articles WHERE id_cusine =  $is_cus ";
                    $res=mysqli_query($conn,$reqselect);
                    while($ligne=mysqli_fetch_assoc($res)){
                ?>

                <tr>
                    <td><?php echo $ligne['titre'];?></td>
                    <td><?php echo $ligne['quantities'];?></td>
                    <td><?php echo $ligne['prix'];?></td>
                    <td><img src="admin/upload/<?php echo $ligne['photo'] ?>" alt="<?php echo $ligne['photo'];?>" class="phrepas"></td>
                    <?php 
                        if ($ligne['comm_cof'] == 0) 
                        { ?>
                        <td>
                            <form action="" method="POST">
                                <input type="hidden" name="id_comm" value="<?php echo $ligne['idComm'] ?>">
                                <button type="submit" name="confCommende" class="btn btn-danger">No Prêt</button>
                            </form>
                        </td>
                        <?php } else { ?> 
                            <td>
                                <button class="btn btn-success" disabled="disabled">Prêt</button>
                            </td>
                        <?php }?>

                </tr>
                <?php 
}
?>
            </table>
        </div>

    </div>

    <?php
    if(isset($_POST['confCommende']))
    {
        $id_comm = $_POST["id_comm"];
        $sql = "UPDATE commande SET comm_cof = '1' WHERE id = $id_comm ";
        // mysqli_query($conn, $sql);
        if (mysqli_query($conn, $sql)) {
            
            echo '<div class="alert alert-success" role="alert" >Record updated successfully </div>';
            header("Refresh:0");
        } else {
            echo "Error updating record: " . mysqli_error($conn);
        }
    }

    ?>
</body>

</html>