<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 10</title>
</head>
<body>
<?php     
    $numeros = [4, 8,12, 16];
    
    $dobro = array_map (function ($n) {
        return ($n) * 2;
    }, $numeros);

       print_r($dobro);
       
       ?>

    <br>
    <a href="index.php">você chegou ao fim da jornada. Volte ao começo!</a>
</body>
</html>