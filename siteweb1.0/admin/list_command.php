<html>

<head>
    <title>Livre repas | Admin panel</title>
</head>

<body>
    <?php 
$serveur="localhost";
$user = "root";
$pw = "";
$bdd="projet";
  $conn = new mysqli($serveur,$user,$pw,$bdd);
?>

    <?php
session_start();

include('includes/header.php'); 
include('includes/navbar.php'); 
?>


    <div class="container-fluid">

        <!-- DataTales Example -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Command
                </h6>
            </div>
            <?php 
            if(isset($_SESSION['success']) && $_SESSION['success']!=''){
            echo'<h2>'.$_SESSION['success'].'</h2>';
            unset($_SESSION['success']);
            }
          ?>
            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0"
                        style="table-layout:fixed;">
                        <thead>
                            <tr>
                                <th>Nom </th>
                                <th>Email</th>
                                <th>num_telephone</th>
                                <th>date_commande</th>
                                <th>Adresse_de_livraison</th>
                                <th>articles</th>
                                <th>Prix Total</th>
                                <th >Livreur</th>
                                <th >Commende</th>
                                <th >Confirmer</th>
                            </tr>
                            <?php
                                $reqselect="SELECT * FROM commande WHERE 1";
                                $res=mysqli_query($conn,$reqselect);

                                $livrer_sql = "SELECT * FROM livere";
                                $livrer_res =mysqli_query($conn,$livrer_sql);

                                while($ligne = mysqli_fetch_assoc($res)){

                                    $content = "";
                                    $prix_total = 0;    

                                //   foreach ($articles_array as $val) {
                                    $sous_sql = "SELECT * FROM `posts` WHERE `id` = ". $ligne['articles'];
                                    $sous_resm = mysqli_query($conn,$sous_sql);
                                    $sous_res = mysqli_fetch_assoc($sous_resm);
                                    $id_cusi = $sous_res['cusineur_id'];
                                    $region_id = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM `cusine` WHERE `id` = $id_cusi"));
                                    $region = $region_id['region'];
                                    $content = $content . $sous_res['titre'] . "(". $ligne['quantities']."), ";
                                    $prix_total += $sous_res['prix'] * $ligne['quantities'];
                                    

                                //   }
                            ?>
                        </thead>
                        <tbody>
                            <tr>
                                <td> <?php echo $ligne['nom'] ." ". $ligne['prenom'];?></td>
                                <td> <?php echo $ligne['email'];?> </td>
                                <td> <?php echo $ligne['num_telephone'];?> </td>
                                <td> <?php echo $ligne['date_commande'];?> </td>
                                <td> <?php echo $ligne['Adresse_de_livraison'];?> </td>
                                <td width="200"> <?php echo $content;?> </td>
                                <td> <?php echo $prix_total?> </td>
                                <form action="code.php" method="POST">
                                <td>
                                    <?php 
                                        $region = "CHLEF";
                                        $head = '<select class="form-select" name="id_livrer" required>';
                                        $cont = "";
                                        $end = '</select>';
                                        if($ligne['confirmed'] == 0) {
                                            $livrer_res =mysqli_query($conn,$livrer_sql.' WHERE region='.'"'.$region.'"');
                                            while($option = mysqli_fetch_assoc($livrer_res))
                                            $cont = $cont . '<option value="'.$option["id"].'">'.$option['nom']." ".$option["prenom"].'</option>\n';
                                            echo $head.$cont.$end;
                                        } 
                                        else {
                                            $sql = "SELECT * FROM `livere` WHERE `id` =".  $ligne['livreur_id'];
                                            $result = mysqli_query($conn, $sql);
                                            if (mysqli_num_rows($result) > 0) {
                                                // output data of each row
                                                while($row = mysqli_fetch_assoc($result)) {
                                                    echo $row["nom"]. " " . $row["prenom"];
                                                }
                                            } 
                                            }
                                    ?>

                                </td>
                                <?php 
                                    if ($ligne["comm_cof"] == 0) {?>
                                        <td><button class="btn btn-danger" disabled="disabled">No Prêt</button></td>
                                    <?php
                                    } else {?>
                                        <td><button class="btn btn-success" disabled="disabled"> Prêt</button></td>
                                    <?php } ?>
                                <td>
                                    <?php 
                                    if($ligne['confirmed'] == 0) {
                                        if ($ligne["comm_cof"] == 0) 
                                        {
                                            echo '<button type="button"  class="btn btn-success" disabled="disabled">Confirmer</button>';
                                        }
                                        else
                                        {
                                            echo '
                                            <input id="livreur_id_'.$ligne["id"].'" type="hidden" name="livreur_id">
                                            <input type="hidden" name="command_id" value="'.$ligne["id"].'">
                                            <input type="hidden" id="command_content_'.$ligne["id"].'" name="command_content">
                                            <input type="hidden" id="price_'.$ligne["id"].'" name="price">
                                            <button type="submit" name="command_btn"
                                                class="btn btn-success">Confirmer</button>
                                        </form>';
                                        }
                                   
                                }
                                else
                                {?><button type="submit" name="command_btn"
                                    class="btn btn-danger " disabled>Confirmed</button>
                                <?php
                                }
                                ?>
                                </td>
                            </tr>
                            <?php } ?>

                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    </div>
    <!-- /.container-fluid -->

    <script>
      <?php
        $reqselect="SELECT * FROM commande";
        $res=mysqli_query($conn,$reqselect);
      while($ligne=mysqli_fetch_assoc($res)){
        if($ligne['confirmed'] == 0)
        echo 'document.getElementById("command_form_'.$ligne["id"].'").onsubmit = function() {
    const select = document.getElementById("liv_id_'.$ligne["id"].'");
    document.getElementById("livreur_id_'.$ligne["id"].'").value = select.value;
    console.log(event.target);
    const el_root = event.target.parentElement.parentElement;
    const content = el_root.children[5].childNodes[0];
    const price = el_root.children[6].childNodes[0];

    document.getElementById("command_content_'.$ligne["id"].'").value = content.data.trim();
    document.getElementById("price_'.$ligne["id"].'").value = price.data.trim();
};';
    }
?>

    </script>

    <?php
include('includes/scripts.php');
include('includes/footer.php');
?>

</body>

</html>