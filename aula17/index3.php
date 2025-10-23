<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vetores e Matrizes -- Foreach</title>
</head>
<body>
    <div>
    <?php
    $c = range(5,20,2); // cria um array com uma sequencia de numeros  -- range(inicio, fim, passo)
    foreach($c as $valor){ // ele pega cada numero do array $c, um por um e coloca esse numero dentro da variavel $valor
            echo "$valor ";
    }

?>
    </div>
</body>
</html>