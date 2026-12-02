<?php
$cities = [
    ["name" => "Montpellier", "weather" => "Pluie", "min_temp" => 12, "max_temp" => 22],
    ["name" => "Nice", "weather" => "Ensoleillé", "min_temp" => 10, "max_temp" => 18],
    ["name" => "Paris", "weather" => "Nuageux", "min_temp" => 5, "max_temp" => 9]
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP Météo</title>
</head>
<body>
    <form action="" method="post">
        <p>
            <label for="city">Ville</label>
            <select name="city" id="city">
                <?php foreach ($cities as $index => $city): ?>
                    <option value="<?php echo $index; ?>">
                        <?php echo $city["name"]; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </p>
        <input type="submit" value="Envoyer">
    </form>
    <?php if (isset($_POST["city"])): ?>
        <?php $city = $cities[$_POST["city"]]; ?>
        <h2><?php echo $city["name"]; ?></h2>
        <h3><?php echo $city["weather"]; ?></h3>
        <p>Température mini: <?php echo $city["min_temp"]; ?>° - Température max: <?php echo $city["max_temp"]; ?>°</p>
    <?php endif; ?>
</body>
</html>