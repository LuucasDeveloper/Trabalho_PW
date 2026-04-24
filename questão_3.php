<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questão_3</title>
</head>
<body>
    <h1>questão_3</h1>
    <?php
    $idade = 17;
    if ($idade <18)
{
    echo "Você é jovem, cara! ainda não é maior de idade.";
}
     elseif  ($idade >= 18) {   
    echo"Você é adulto, hein? já pode pagar boletos!";
     }
     else {
    echo"Você já é idoso! Descanse um pouco ;)";
}
   
    ?>
     <br>

     <a href="index.php">Questão 1</a>

    <br>

<a href="questão_2.php">Questão 2</a>

<br>

<a href="questão_4.php">Questão 4</a>

</body>
</html>