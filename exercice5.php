<?php
$films = [
    [
        "titre" => "Hunger Games",
        "annee" => 2015,
        "realisateur" => "Francis Lawrence"
    ],
    [
        "titre" => "Iron Man",
        "annee" => 2008,
        "realisateur" => "Jon Favreau"
    ]
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 5</title>
</head>
<body>
    <ul>
        <?php
        foreach ($films as $film) {
            echo "<li>".$film["titre"]." - ".$film["annee"]." - ".$film["realisateur"]."</li>";
        }
        ?>
    </ul>
</body>
</html>