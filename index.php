<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>operações aritimeticas</title>
</head>
<body>
    <?php
    $numero1 = 29;
    $numero2 = 37;

    $soma = $numero1 + $numero2;
    $subtracao = $numero1 - $numero2;
    $multiplicacao = $numero1 * $numero2;
    $divisao = $numero1 / $numero2;

    echo    "soma: $soma <br>";
    echo    "subtracao: $subtracao <br>";
    echo    "multiplicacao: $multiplicacao <br>";
    echo    "divisao: $divisao <br>";
 

    if ($divisao > 2) {
    echo "O resultado da divisão é maior que 2.";
    }

    elseif ($divisao < 2) {
    echo "O resultado da divisão é menor que 2";
    }

    else{
        echo "O resultado da divisão é exatamente 2.";
        
    }
    ?>

 </body>
</html>   