<?php
$userName = "John";
$score = 120;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Exercice 3</title>
</head>
<body>
    <p>
        <?php
        if ($score < 100) {
            echo "Il faut au moins 100 points pour accéder au niveau bonus.";
        } else {
            echo "Bienvenue dans le niveau bonus, $userName !";
        }
        ?>
        
    </p>
</body>
</html>