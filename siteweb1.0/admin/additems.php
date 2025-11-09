<html>
  <head><title>Livre repas | Admin panel</title></head>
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


<div class="modal fade" id="addadminprofile" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add itmes</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="code.php" method="POST" enctype="multipart/form-data">

        <div class="modal-body">
        
        
            <div class="form-group">
                <label> titre </label>
                <input type="text" name="titre" class="form-control" required placeholder="Enter titre">
            </div>
            <div class="form-group">
                <label>content</label>
                <input type="text" name="content" class="form-control" required placeholder="Enter content">
            </div>
            <div class="form-group">
                <label>prix</label>
                <input type="number" name="prix" min="0"  class="form-control" required placeholder="Enter prix">
            </div>
            <div class="form-group">
                <label>image</label>
                <input type="file" name="image" id="cuisine_images" class="form-control" required placeholder="Enter photo">
            </div>
            <div class="form-group">
            
            <label> cusinier id </label>
                <select name="cusineur_id"  class="form-select" aria-label="Default select example">
                <option selected>Chosse a Cusineur</option>
            <?php
                $sql = "SELECT * FROM `cusine` WHERE 1";
                $result = mysqli_query($conn, $sql);
                while($row = mysqli_fetch_assoc($result)) {
                echo '<option value="'. $row['id'].'">'. $row['nom'].' '.$row['prenom'].'</option>';
            ?>
                
              <!-- <input type="number" name="cusineur_id" class="form-control" required placeholder="Enter cusinier id ">-->
              <?php } ?>
              </select>
            </div>  
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Ferme</button>
            <button type="submit" name="additems" class="btn btn-primary">Enregistre</button>
        </div>
      </form>
        
    </div>
  </div>
</div>


<div class="container-fluid">

<!-- DataTales Example -->
<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Cusineur Profile 
            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addadminprofile">
              Add items Profile 
            </button>
    </h6>
  </div>

  <div class="card-body">
  <?php 
if(isset($_SESSION['success']) && $_SESSION['success']!=''){

echo'<h2>'.$_SESSION['success'].'</h2>';
unset($_SESSION['success']);

}if(isset($_SESSION['success']) && $_SESSION['status']!=''){

    echo'<h2>'.$_SESSION['status'].'</h2>';
    unset($_SESSION['status']);
    
    }

?>
    <div class="table-responsive">
<?php 
$query="SELECT * FROM posts";
$query_run=mysqli_query($conn,$query);
if(mysqli_num_rows($query_run)>0){
 ?>

      <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
        <thead>
          <tr>
          <th> ID </th>
            <th> titre </th>
            <th> content </th>
            <th>prix </th>
            <th>image </th>
            <th>cusineur </th>
            <td>EDITE</td>
            <th>Supp </th>
          </tr>
          
        </thead>
        <tbody>
        <?php
         while($row=mysqli_fetch_assoc($query_run)){
?>
         <tr>
         <td><?php echo $row['id'] ?></td>
         <td><?php echo $row['titre'] ?></td>
         <td><?php echo $row['content'] ?></td>
         <td><?php echo $row['prix'] ?></td>
         <td><?php echo'<img src="upload/'.$row['photo'].'" width="100px;" height="100px;">'?></td>
         <td><?php echo $row['cusineur_id'] ?></td>

         <td>
            <a href="edit_items.php?id=<?php echo $row['id'];?>" class="btn btn-success">Edit</a>
               <!-- <form action="edit_items.php" method="post">
                    <input type="hidden" name="edit_id" value="<?php echo $row['id'];?>">
                    <button  type="submit" name="edit_it" class="btn btn-success"> EDIT</button>
                </form> -->
            </td>
            <td>
                <form action="" method="post">
                  <input type="hidden" name="delete_id" value="<?php echo $row['id'];?>">
                  <button type="submit" name="delete_it" class="btn btn-danger"> DELETE</button>
                </form>
            </td>
         </tr>
<?php

        } 
         ?>
          <tr>
            
                       
            
            </td>
            
           
                 <?php 



                 if(isset($_POST['delete_it']))
                  {
                      $id = $_POST['delete_id'];

                      $query = "DELETE FROM posts WHERE id='$id' ";
                      $query_run = mysqli_query($conn, $query);
                      header("Refresh:0");


                      
                  }?>
                </form>
            </td>
          </tr>
        
        
        </tbody>
      </table>
<?php
}else{

  echo"Not record found";
}


?>
    </div>
  </div>
</div>

</div>
<!-- /.container-fluid -->

<?php
include('includes/scripts.php');
include('includes/footer.php');
?>