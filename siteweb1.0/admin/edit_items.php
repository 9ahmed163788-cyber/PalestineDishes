<html>
  <head><title>Livre repas | Admin panel</title></head>
</html>
<?php
$id_ropa = $_GET['id'];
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

    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary"> EDIT items Profile </h6>
        </div>
        <div class="card-body">
        <?php

                $sql = "SELECT * FROM `posts` WHERE `id` = $id_ropa";
                $result = mysqli_query($conn, $sql);

                if (mysqli_num_rows($result) > 0) {
                // output data of each row
                while($row = mysqli_fetch_assoc($result)) {

                    ?>

                        <form action="code.php" method="POST">

                            <input type="hidden" name="edit_id" value="<?php echo $row['id'] ?>">

                            <div class="form-group">
                                <label> titre </label>
                                <input type="text" name="edit_titre" value="<?php echo $row['titre'] ?>" class="form-control"
                                    placeholder="Enter titre" >
                            </div>
                            <div class="form-group">
                                <label>content</label>
                                <input type="text" name="edit_content" value="<?php echo $row['content'] ?>" class="form-control"
                                    placeholder="Enter Email" >
                            </div>
                            <div class="form-group">
                                <label>prix</label>
                                <input type="number" name="edit_prix" value="<?php echo $row['prix'] ?>"
                                    class="form-control" placeholder="Enter prix" >
                            </div>
                            <!--
                            <div class="form-group">
                                <label><b>photo:</b></label>
                                <input type="file" name="new_image" value="<?php echo $row['photo'] ?>">
                                 <input type="file" name="image_update" id="cuisine_images" class="form-control" required placeholder="Enter photo"> 
                            </div>-->
                            <div class="mt-5">
                                <a href="additems.php" class="btn btn-danger"> CANCEL </a>
                                <button type="submit" name="updat_btn" class="btn btn-primary"> Update </button>
                            </div>
                        </form>

                        
                        <?php
                }
            }
        ?>
        </div>
    </div>
</div>

</div>
<?php
include('includes/scripts.php');
include('includes/footer.php');
?>