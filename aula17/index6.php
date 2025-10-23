<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vetores e Matrizes -- Chaves Associativas</title>
</head>
<body>
    <div>
        <pre>
            <?php
            $cad = array( "nome" => "Ana",
                           "idade" => 23,
                            "peso" => 78.5 );
            $cad["fuma"] = true;
            foreach($cad as $k => $c){ // $k representa a chave(ex: "nome", "idade", etc.) e $c representa o conteudo (valor)(ex: "Ana", 23, etc.)
                echo "O campo $k possui o conteudo $c</br>";
            }
?>
        </pre>
    </div>
    
</body>
</html>