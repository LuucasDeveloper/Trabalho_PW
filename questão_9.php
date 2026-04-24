<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>questão 9</title>
</head>
<body>
    <h1>Questão 9</h1>
    <?php
        function validarEmail( $email ){ 
            if(filter_var($email,FILTER_VALIDATE_EMAIL)){ 
                echo"O seu Email, avestruzqueteseduz@gmail.com, é
                 válido!";
            }else{
                echo "O seu Email, avestruzqueteseduz@gmail.com, é invalido!";
            }
        }
        
        $email = "avestruzqueteseduz@gmail.com";
        
        validarEmail($email);
    ?>
   <br>
   
   <a href="index.php">Questão 1</a>

    <br>
<a href="questão_2.php">Questão 2</a>
<br>

<a href="questão_2.php">Questão 3</a>
<br>

<a href="questão_3.php">Questão 4</a>
<br>

<a href="questão_4.php">Questão 5</a>
<br>

<a href="questão_5.php">Questão 6</a>

<br>
<a href="questão_6.php">Questão 7</a>

<br>

<a href="questão_7.php">Questão 8</a>

<br>



<a href="questão_10.php">Questão 10</a>
</body>
</html>