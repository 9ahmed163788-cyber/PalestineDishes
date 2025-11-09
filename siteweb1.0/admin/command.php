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
        <h5 class="modal-title" id="exampleModalLabel">table de commande</h5>  
</div>
    </div>
  </div>
</div>


<div class="container-fluid">

<!-- DataTales Example -->
<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">commande</h6>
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
            <th>Email </th>
            <th>num_telephone</th>
            <th>date_commande</th>
            <th>Adresse de livraison</th>
            <th>num_article</th>
            <th>quantité</th>
            <th>Supp </th>
          </tr>
          <?php
$reqselect="SELECT * FROM commande";
$res=mysqli_query($conn,$reqselect);
while($ligne=mysqli_fetch_assoc($res)){

?>
        </thead>
        <tbody>
     
          <tr>
            <td> <?php echo $ligne['id'];?> </td>
            <td><?php echo $ligne['nom'];?></td>
            <td> <?php echo $ligne['email'];?></td>
            <td> <?php echo $ligne['num_telephone'];?> </td>
            <td> <?php echo $ligne['date_commande'];?> </td>
            <td> <?php echo $ligne['Adresse de livraison'];?> </td>
            <td> <?php echo $ligne['num_article'];?> </td>
            <td> <?php echo $ligne['quantité'];?> </td>
            <td>
            <form action="" method="post">
                  <input type="hidden" name="delete_id" value="<?php echo $row['id'];?>">
                  <button type="submit" name="delete_it" class="btn btn-danger">Supp</button>
                </form>
            </td>
          </tr>
          <?php 



                 if(isset($_POST['delete_it']))
{
    $id = $_POST['delete_id'];

    $query = "DELETE FROM commande   WHERE id='$id' ";
    $query_run = mysqli_query($conn, $query);

    
}?>
          <?php } ?>
        
        </tbody>
      </table>

    </div>
  </div>
</div>

</div>
<!-- /.container-fluid -->

<?php
include('includes/scripts.php');
include('includes/footer.php');
?>