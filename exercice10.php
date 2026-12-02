<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 10</title>
</head>
<body>
    <form method="POST">
        <input type="text" name="first_name">
        <input type="text" name="last_name">
        <input type="submit" value="Envoyer">
    </form>
    <?php
    if (isset($_POST["first_name"], $_POST["last_name"])) {
        $first_name = $_POST["first_name"];
        $last_name = $_POST["last_name"];

        echo "Bonjour ".htmlspecialchars($first_name)." ".htmlspecialchars($last_name);
    }
    ?>
</body>
</html>