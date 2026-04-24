<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão 8</title>
</head>
<body>
    <h1>Qustão 8</h1>
<?php
$produtos =[
    "Playstation 5" => 5500,
    "guitarra: Gibson SG" => 12500,
    "Headphones" => 100,
];
$total = 0;
foreach ($produtos as $produto => $valor) {
    echo "O produto: $produto, custa R$ $valor. <br>";
}
?>
<a href="index.php">Questão 1</a>

    <br>
<a href="questão_2.php">Questão 2</a>
<br>

<a href="questão_3.php">Questão 3</a>
<br>

<a href="questão_4.php">Questão 4</a>
<br>

<a href="questão_5.php">Questão 5</a>

<br>
<a href="questão_6.php">Questão 6</a>

<br>

<a href="questão_7.php">Questão 7</a>

<br>
<a href="questão_9.php">Questão 9</a>
</body>
</html>