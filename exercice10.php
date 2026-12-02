<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exercice 10</title>
</head>
<body>
    <form action="" method="post">
        <p>
            <label for="first_name">Prénom</label>
            <input type="text" name="first_name" id="first_name">
        </p>
        <p>
            <label for="last_name">Nom</label>
            <input type="text" name="last_name" id="last_name">
        </p>
        <input type="submit" value="Envoyer">
    </form>

    <?php if (isset($_POST["first_name"], $_POST["last_name"])): ?>
        <p>Bonjour <?php echo htmlspecialchars($_POST["first_name"]); ?> <?php echo htmlspecialchars($_POST["last_name"]); ?></p>
    <?php endif; ?>
</body>
</html>