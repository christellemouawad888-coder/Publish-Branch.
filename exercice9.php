<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 9</title>
</head>
<body>
    <?php
    if (isset($_GET["nom"])) {
        $nom = $_GET["nom"];
        echo "Joyeux anniversaire ".htmlspecialchars($nom);
    } else {
        echo "Le paramètre nom n'est pas présent dans l'url";
    }
    ?>
</body>
</html>