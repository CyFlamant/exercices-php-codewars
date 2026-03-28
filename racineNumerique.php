<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Racine numérique</title>
</head>
<body>
    <form action = "" method = "get">
    <label for = "nombre">Nombre : </label>
    <br>
    <input type ="text" name = "nombre">
    <input type = "submit" value = "Calculer">
    <br>
    <label for = "racine">Racine numérique de <?php if (!empty ($_GET["nombre"])) echo $_GET["nombre"] ?> : </label>
    <br>
    <?php
    if (!empty ($_GET["nombre"])) {
        echo digital_root($_GET["nombre"]);
    }
    ?>
    </form>
</body>
</html>
<?php
function digital_root($number): int
{
  while ($number >9) {
    $chaine = strval($number);
    $number =0;
    for ($i=0; $i<strlen($chaine);$i++) {
        $number += intval($chaine[$i]);
    }
  }
  return $number;
}
 ?>