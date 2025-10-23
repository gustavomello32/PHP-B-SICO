<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vetores e Matrizes -- Funções de vetor</title>
</head>
<body>
    <div>
        <pre>
        <?php
        $v = array("A", "J", "M", "X", "K");
        print_r($v);
        array_push($v, "O"); // coloca um elemento no final do vetor correspondendo a indice 5
        print_r($v);
        array_pop($v); // retira o ultimo elemento do vetor, mesma função do unset
        print_r($v);
        array_unshift($v, "B"); // gera um elemento no inicio do vetor com indice 0
        print_r($v);
        array_shift($v); // retira o primeiro indice e elemento do vetor
        print_r($v);
        sort($v); // ordena os elementos, exemplo: indice 0 = A, indice 1 = B, indice 2 = C, etc. ordena numeros e letras.
        print_r($v);
        rsort($v); // faz a mesma coisa que o sort, porem ordena de forma reversa
        print_r($v);
        asort($v); // ordena um array em ordem crescente pelos valores, mantendo as chaves associadas
        print_r($v); 
        arsort($v); // ordena pelos valores do array, a ordenação é decrescente, mantendo as chaves associadas
        print_r($v);
        ksort($v); // ordena os indices do vetor
        print_r($v); 
        krsort($v); // ordena de forma decrescente os inidices do vetor
        print_r($v);
?>
</pre>
    </div>
</body>
</html>