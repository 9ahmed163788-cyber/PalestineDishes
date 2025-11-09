<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="img/livrer.jpg" type="image/x-icon">
  <title>livrer</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
</head>
<body>

<?php

$username = "root";
$password = "";
  $conn = new PDO("mysql:host=localhost;dbname=projet;", $username, $password);
  $info=$conn->prepare("SELECT * FROM livere" );
  $info->execute();
  foreach($info AS $result){
    echo '<div class="card text-white bg-danger mb-3 float-left m-3" style="max-width: 18rem;"> 
    <div class="card-body">
      <h5 class="card-title"> ' .$result["nom"] . '</h5>
      <h5 class="card-text">' . $result["prenom"] .' </h5>
      <h5 class="card-title"> ' .$result["email"] . '</h5>
      <h5 class="card-title"> ' .$result["ville"] . '</h5>
    </div>
  </div>
  ';
  // echo "<h1>" . $result['Title'] . "</h1>";
  // echo "<p>" . $result['Text'] . "</p>";
  }
    
?>

</body>
</html>
