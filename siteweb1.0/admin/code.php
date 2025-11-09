<?php
$serveur="localhost";
$user = "root";
$pw = "";
$bdd="projet";
  $conn = new mysqli($serveur,$user,$pw,$bdd);
?>

<?php
if(isset($_POST['registerbtn']))
{
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $cpassword = $_POST['confirmpassword'];

    $email_query = "SELECT * FROM admin WHERE email='$email' ";
    $email_query_run = mysqli_query($conn, $email_query);
    if(mysqli_num_rows($email_query_run) > 0)
    {
        $_SESSION['status'] = "Email Already Taken. Please Try Another one.";
        $_SESSION['status_code'] = "error";
        header('Location: register.php');  
    }
    else
    {
        if($password === $cpassword)
        {
            $query = "INSERT INTO admin (username,email,password) VALUES ('$username','$email','$password')";
            $query_run = mysqli_query($conn,$query);
            
            if($query_run)
            {
               //  echo "Enregistred";
                $_SESSION['status'] = "Admin Profile Added";
                $_SESSION['status_code'] = "success";
                header('Location: register.php');
            }
            else 
            {
                $_SESSION['status'] = "Admin Profile Not Added";
                $_SESSION['status_code'] = "error";
                header('Location: register.php');  
            }
        }
        else 
        {
            $_SESSION['status'] = "Password and Confirm Password Does Not Match";
            $_SESSION['status_code'] = "warning";
            header('Location: register.php');  
        }
    }

}

if(isset($_POST['updatebtn']))
{
    $id = $_POST['edit_id'];
    $username = $_POST['edit_username'];
    $email = $_POST['edit_email'];
    $password = $_POST['edit_password'];

    $query = "UPDATE admin SET username='$username', email='$email', password='$password' WHERE id='$id' ";
    $query_run = mysqli_query($conn, $query);

    if($query_run)
    {
        $_SESSION['status'] = "Your Data is Updated";
        $_SESSION['status_code'] = "success";
        header('Location: register.php'); 
    }
    else
    {
        $_SESSION['status'] = "Your Data is NOT Updated";
        $_SESSION['status_code'] = "error";
        header('Location: register.php'); 
    }
}

if(isset($_POST['delete_btn']))
{
    $id = $_POST['delete_id'];

    $query = "DELETE FROM admin WHERE id='$id' ";
    $query_run = mysqli_query($conn, $query);

    if($query_run)
    {
        $_SESSION['status'] = "Your Data is Deleted";
        $_SESSION['status_code'] = "success";
        header('Location: register.php'); 
    }
    else
    {
        $_SESSION['status'] = "Your Data is NOT DELETED";       
        $_SESSION['status_code'] = "error";
        header('Location: register.php'); 
    }    
}

if(isset($_POST['command_btn']))
{
    $livreur_id = $_POST['id_livrer'];
    $command_id = $_POST['command_id'];

    $sql = "UPDATE `commande` SET `confirmed`='1', `livreur_id` = '$livreur_id'  WHERE id = $command_id ";

    if (mysqli_query($conn, $sql)) {
        echo "Record updated successfully";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }

    $sql_command = "SELECT * FROM commande WHERE id = ".$command_id;
    $res_command = mysqli_query($conn,$sql_command);
    $res_command = mysqli_fetch_assoc($res_command);
    $adresss = $res_command['Adresse_de_livraison'];
    $emaill = $res_command['email'];
    $datee  = $res_command['date_commande'];

    $sql_liv = "SELECT * FROM livere WHERE id = ".$livreur_id;
    $res_liv = mysqli_query($conn,$sql_liv);
    $res_liv = mysqli_fetch_assoc($res_liv);

    $username = $res_liv['nom']." ". $res_liv['prenom'];
    $Email = 'aminemaameri31@gmail.com';
    $Subject = 'Livraison';
    $content = $_POST['command_content'];
    $price = $_POST['price'];
    $to= $res_liv['email'];
    $headers="from:".$Email;
    $txt="Date: ".$datee."\nDelivreur: ".$username.".\nEmail: ".$emaill.".\n\nAdress: ".$adresss.".\n\nLes plates: ".$content.".\n\nPrix total: ".$price.' DA';

    if(mail($to,$Subject,$txt,$headers))
    {
        $articles = explode(',', $res_command['articles']);
        $quantities = explode(',', $res_command['quantities']);
        array_pop($articles);
        array_pop($quantities);
        $i = 0;
        foreach ($articles as $article) {
            $sql_article = "SELECT * FROM posts WHERE id = ".$article;
            $res_article = mysqli_fetch_assoc( mysqli_query($conn,$sql_article));

            $sql_c = "SELECT * FROM cusine WHERE id = ".$res_article['cusineur_id'];
            $res_c = mysqli_fetch_assoc( mysqli_query($conn,$sql_c));
            $username =  $res_c['nom']." ". $res_c['prenom'];
            $to = $res_c['email'];
            $txt ="Date: ".$datee."\nCousinier: ".$username.".\nEmail Livreur: ".$res_liv['email']." (".$res_liv['num_telephone'].")".".\nEmail Cuisinier: ".$res_c['email']." (".$res_c['num_telephone'].")".".\n\nAdress: ".$adresss.".\n\nLe plate: ".$res_article['titre']."(".$quantities[$i].")".".\n\nPrix: ".$price.' DA';
            mail($to,$Subject,$txt,$headers);
            $i += 1;
        }

            $txt ="Date: ".$datee."\nVotre Demande est en coure de préparation.\n\nEmail Livreur: ".$res_liv['email']." (".$res_liv['num_telephone'].")".".\nEmail Cuisinier: ".$res_c['email']." (".$res_c['num_telephone'].")";
            mail($emaill,$Subject,$txt,$headers);

            $sql = "UPDATE commande SET confirmed = 1, livreur = '".$username."'  WHERE id = ".$command_id;
            mysqli_query($conn,$sql);
    
            $_SESSION['status'] = "Your Data is Deleted";
            $_SESSION['status_code'] = "success";
            header('Location: list_command.php'); 
        
    }
    else
    {
        $_SESSION['status'] = "Your Data is NOT DELETED";       
        $_SESSION['status_code'] = "error";
        header('Location: list_command.php'); 
    }
}
?>
<?php
include('security.php');
if(isset($_POST['login_btn']))
{
    $email_login = $_POST['emaill']; 
    $password_login = $_POST['passwordd']; 

    $query = "SELECT * FROM admin WHERE email='$email_login' AND password='$password_login' LIMIT 1";
    $query_run = mysqli_query($conn,$query);

   if(mysqli_fetch_array($query_run))
   {
        $_SESSION['username'] = $email_login;
        header('Location: index.php');
   }
   else
   {
        $_SESSION['status'] = "Email / Password is Invalid";
        header('Location: login.php');
   }
}
?>

<?php 
if(isset($_POST['updat_btn']))
{


    $id         = $_POST['edit_id'];
    $titre      = $_POST['edit_titre'];
    $content    = $_POST['edit_content'];
    $prix       = $_POST['edit_prix'];
    

    
    $query = "UPDATE `posts` SET titre='$titre', content='$content', prix='$prix' WHERE id='$id' ";

    $query_run = mysqli_query($conn, $query);

    if($query_run)
    {
        move_uploaded_file($file_tmp, "upload/" . $file_name);

        $_SESSION['status'] = "Your Data is Updated";
        $_SESSION['status_code'] = "success";
        header('Location: additems.php'); 
    }
    else
    {
        $_SESSION['status'] = "Your Data is NOT Updated";
        $_SESSION['status_code'] = "error";
        header('Location: additems.php'); 
    }
}
?>

<?php
        if(isset($_POST['additems']))
        {
            
            $file_name = $_FILES['image']['name'];
            $file_tmp = $_FILES['image']['tmp_name'];
            
            $titre = $_POST['titre'];
            $content = $_POST['content'];
            $prix = $_POST['prix'];
            $image= $file_name;
            $id=$_POST['cusineur_id'];
            $query="INSERT INTO `posts`(`titre`, `content`, `prix`, `cusineur_id`, `photo`) VALUES('$titre','$content','$prix','$id','$image')";
            $query_run=mysqli_query($conn,$query);
        
            if($query_run)
            {
                move_uploaded_file($file_tmp, "upload/" . $file_name);

                // move_uploaded_file($_FILES["photo"]["tmp_name"],"upload/".$_FILES["photo"]["name"]);
                
                $_SESSION['success']="items add";
                header('location:additems.php');}
            else
            {
                $_SESSION['success']="items Not add";
                header('location:additems.php');
            }
            
}      

?>