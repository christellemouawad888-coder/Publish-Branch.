<?php
function getPriceWithVAT($price, $vat) {
    return $price + $price * $vat / 100;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercice 7</title>
</head>
<body>
      <?php
    $priceWithTax = getPriceWithVAT(1000, 20);
    ?>
    <ul>
        <li>PC Portable Dell : 1000 euros HT soit <?php echo $priceWithTax; ?> euros TTC</li>
    </ul>
    
</body>
</html>