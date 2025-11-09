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
                 <h5 class="modal-title" id="exampleModalLabel">Ajouter Admin</h5>
                 <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                 </button>
             </div>
             <form action="code.php" method="POST">

                 <div class="modal-body">

                     <div class="form-group">
                         <label> Username </label>
                         <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
                     </div>
                     <div class="form-group">
                         <label>Email</label>
                         <input type="email" name="email" class="form-control" placeholder="Enter Email" required>
                     </div>
                     <div class="form-group">
                         <label>Password</label>
                         <input type="password" name="password" class="form-control" placeholder="Enter Password"
                             required>
                     </div>
                     <div class="form-group">
                         <label>Confirm Password</label>
                         <input type="password" name="confirmpassword" class="form-control"
                             placeholder="Confirm Password" required>
                     </div>

                 </div>
                 <div class="modal-footer">
                     <button type="button" class="btn btn-secondary" data-dismiss="modal">Ferme</button>
                     <button type="submit" name="registerbtn" class="btn btn-primary">Enregistre</button>
                 </div>
             </form>

         </div>
     </div>
 </div>


 <div class="container-fluid">

     <!-- DataTales Example -->
     <div class="card shadow mb-4">
         <div class="card-header py-3">
             <h6 class="m-0 font-weight-bold text-primary" style="display: flex;justify-content: space-between;align-items: center;">Profile Admin
                 <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addadminprofile">
                     Ajouter Admin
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
                             <th> Username </th>
                             <th>Email </th>
                             <th>Password</th>
                             <th>EDIT </th>
                             <th>Supp </th>
                         </tr>
                         <?php
$reqselect="SELECT * FROM admin";
$res=mysqli_query($conn,$reqselect);
while($ligne=mysqli_fetch_assoc($res)){

?>
                     </thead>
                     <tbody>

                         <tr>
                             <td> <?php echo $ligne['id'];?> </td>
                             <td><?php echo $ligne['username'];?></td>
                             <td> <?php echo $ligne['email'];?></td>
                             <td> <?php echo $ligne['password'];?> </td>
                             <td>
                                 <form action="register_edit.php" method="post">
                                     <input type="hidden" name="edit_id" value="<?php echo $ligne['id'];?>">
                                     <button type="submit" name="edit_btn" class="btn btn-success"> EDIT</button>
                                 </form>
                             </td>
                             <td>
                                 <form action="code.php" method="post">
                                     <input type="hidden" name="delete_id" value="<?php echo $ligne['id'];?>">
                                     <button type="submit" name="delete_btn" class="btn btn-danger"> Supp</button>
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

 <?php
include('includes/scripts.php');
include('includes/footer.php');
?>