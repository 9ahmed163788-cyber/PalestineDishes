<html>

<head>
    <title>Livre repas | Admin panel</title>
</head>

</html>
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


<div class="modal fade" id="addadminprofile" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Ajouter Cuisineur</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST"  enctype="multipart/form-data">

                <div class="modal-body">
                    <div class="form-group">
                        <label for="formFile" class="form-label">Photo:</label>
                        <input class="form-control" type="file" id="formFile" placeholder="choisie la photo"
                            name="photo_profile">
                    </div>
                    <div class="form-group">
                        <label> Nom </label>
                        <input type="text" name="nom" class="form-control" required placeholder="Enter nom">
                    </div>
                    <div class="form-group">
                        <label>Prenom</label>
                        <input type="text" name="prenom" class="form-control" required placeholder="Enter prenom">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required placeholder="Enter email">
                    </div>
                    <div class="form-group">
                        <label>Numero de telephone</label>
                        <input type="text" name="num_telephone" class="form-control" required placeholder="Enter num telephone">
                    </div>
                    <div class="form-group">
                        <label> Password</label>
                        <input type="password" name="password" class="form-control" required placeholder="Password">
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" name="adresse" class="form-control" required
                            placeholder="Enter adrerss ville">
                    </div>
                    <label for="region">Quelle est votre region ? :</label><br />
                    <select name="region" id="region">
                        <option value="CHLEF">CHLEF</option>
                        <option value="Labiod Medjadja ">Labiod Medjadja </option>
                        <option value="Ouled Ben Abdelkader">Ouled Ben Abdelkader</option>
                        <option value="El Hadjadj">El Hadjadj </option>
                        <option value="Oued Fodda<">Oued Fodda</option>
                        <option value="Ouled Fares">Ouled Fares </option>
                        <option value="Sendjas">Sendjas </option>
                        <option value="Ouled Abbes">Ouled Abbes</option>
                        <option value="Oued Sly">Oued Sly</option>
                        <option value="Oum Drou">Oum Drou </option>
                        <option value="Abu Al-Hasan">Abu Al-Hasan </option>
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
                        <option value="Harenfa">Harenfa </option>
                        <option value="Oued Goussine "> Oued Goussine </option>
                        <option value="Dahra"> Dahra </option>
                    </select>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Ferme</button>
                    <button type="submit" name="addcusine" class="btn btn-primary">Enregistre</button>
                </div>
                <?php
        if(isset($_POST['addcusine']))
        {
            $nom            = $_POST['nom'];
            $prenom         = $_POST['prenom'];
            $num_telephone  = $_POST['num_telephone'];
            $password       = $_POST['password'];
            $address        = $_POST['adresse'];
            $email          = $_POST['email'];
            $region         = $_POST['region'];
            $image          = $_FILES['photo_profile']['name'];
            

            $sql="INSERT INTO cusine( nom, prenom, num_telephone, password, adresse, email, region, photo) 
            VALUES ('$nom','$prenom','$num_telephone','$password','$address','$email','$region','$image')";
            // echo $sql;
            if (mysqli_query($conn,$sql)) 
            {
                echo "true";
            }
            else 
            {
                echo "Error :". $sql ."<br>". mysqli_error($conn);
            }
            // $res=mysqli_query($conn,$reqAdd); 
        }
        
        
        ?>
            </form>

        </div>
    </div>
</div>


<div class="container-fluid">

    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary" style="display: flex;justify-content: space-between;align-items: center;">Cusineur Profile
                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addadminprofile">
                    Ajouter Cuisineur
                </button>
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

                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th> ID </th>
                            <th> nom </th>
                            <th> prenom </th>
                            <th>Email </th>
                            <th>Password</th>
                            <th>address</th>
                            <th>region</th>
                            <th>Supp </th>
                        </tr>
                        <?php
                            $reqselect="SELECT * FROM cusine";
                            $res=mysqli_query($conn,$reqselect);
                            while($ligne=mysqli_fetch_assoc($res)){

                        ?>
                    </thead>
                    <tbody>

                        <tr>
                            <td> <?php echo $ligne['id'];?> </td>
                            <td><?php echo $ligne['nom'];?></td>
                            <td> <?php echo $ligne['prenom'];?></td>
                            <td> <?php echo $ligne['email'];?> </td>
                            <td> <?php echo $ligne['password'];?> </td>
                            <td> <?php echo $ligne['adresse'];?> </td>
                            <td> <?php echo $ligne['region'];?> </td>

                            </td>
                            <td>
                                <form action="" method="post">
                                    <input type="hidden" name="delete_id" value="<?php echo $ligne['id'];?>">
                                    <button type="button" name="delete" class="btn btn-danger" data-toggle="modal"
                                        data-target="#suppadminprofile" onclick="handleDelete()"> Supp</button>
                                </form>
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

<div class="modal fade" id="suppadminprofile" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Supprimer Cusineur</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="" method="POST">

                <div class="modal-body">
                    <div class="form-group">
                        <p>Voulez-vous supprimer cette personne?</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <input type="hidden" name="delete_entity_id" id="delete_entity_id">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Ferme</button>
                    <button type="submit" name="suppcusine" class="btn btn-danger">Supprimer</button>
                </div>
                <?php
        if(isset($_POST['suppcusine']))
        {
            $raison = $_POST['raison'];
            $id = $_POST['delete_entity_id'];

            $query = "DELETE FROM cusine WHERE id='$id' ";
        
            if(mysqli_query($conn, $query))
            {
                echo 'Deleted successufyl';
                header("Refresh:0");

            }
        
          }
        ?>
            </form>

        </div>
    </div>
</div>

<script>
function handleDelete() {
    const id = event.target.parentElement.children[0].value;
    (document.getElementById('delete_entity_id')).value = id;
}
</script>

<?php
include('includes/scripts.php');
include('includes/footer.php');
?>