<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-eOJMYsd53ii+scO/bJGFsiCZc+5NDVN2yr8+0RDqr0Ql0h+rP48ckxlpbzKgwra6" crossorigin="anonymous">
    <link rel="shortcut icon" href="img/home.jpg" type="image/x-icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="bootstrap.css">
    <title>Contact Us </title>
</head>

<body>
    <?php
require_once'navbar.php'
?>
    <div class="container">
        <div class="row">
            <div class="col-lg-6 m-auto">
                <div class="card mt-5">
                    <div class="card-title">
                        <h2 class="text-center py-2"> Contact </h2>
                        <hr>

                    </div>
                    <div class="card-body">
                        <form action="cont.php" method="post" enctype="multipart/form-data">
                            <input type="text" name="name" placeholder="username" class="form-control mb-2" required>
                            <input type="email" name="email" placeholder="Email" class="form-control mb-2" required>
                            <input type="text" name="title" placeholder="matière" class="form-control mb-2" required>
                            <textarea name="msg" class="form-control mb-2" placeholder="Écrire le message"
                                required></textarea>
                            <button class="btn btn-success" name="btn-send"> Envoye </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php 

    if(isset($_POST['btn-send']))
    {
       $UserName = $_POST['name'];
       $Email = $_POST['email'];
       $Subject = $_POST['title'];
       $msg = $_POST['msg'];
        $to="aminemaameri31@gmail.com";
        $headers="from:".$Email;
        $txt="you have recevid an email from".$UserName.".\n\n".$msg;
       if(mail($to,$Subject,$txt,$headers)){ 
           echo'<div class="alert alert-success" role="alert">
        Le MESSAGE A été envoyé
            </div>';;
       }
       else{
        echo'<div class="alert alert-danger" role="alert">
        Le MESSAGE  NON  envoyé
            </div>';
       }
    }
?>
</body>

</html>