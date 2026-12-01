<?php
function calculateArea($longueur, $largeur) {
    return $longueur * $largeur;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 6</title>
</head>
<body>
    <ul>
    <li>Chambre : <?php echo calculateArea(3, 3); ?>m2</li>
    <li>Salon : <?php echo calculateArea(5, 4); ?>m2</li>
    </ul>
</body>
</html>