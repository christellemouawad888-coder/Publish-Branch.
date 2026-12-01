<?php
$user = [
    "first_name" => "John",
    "last_name" => "Smith",
    "email" => "johnsmith@gmail.com"
 
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice4</title>
</head>
<body>
    <h1>
        <?php echo $user["first_name"]." ".$user["last_name"];?>
</h1>
<p>
    <?php echo $user["email"]; ?>
</p>
    
</body>
</html>