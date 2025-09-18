<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Funções Aritméticas em PHP</title>
    <link rel="stylesheet" href="_css/estilo.css">
</head>
<body>
    <div>
        <?php
           $v1 = $_GET["x"];
           $v2 = $_GET["y"];
           echo "<h2>Valores recebidos: $v1 e $v2</h2>";

           echo "O valor absoluto de $v2 e ". abs($v2); 
           //abs() Valor Absoluto
            echo"<br>O valor de $v1<sup>$v2</sup> e ". pow($v1, $v2);
           //pow() potenciação
           echo"<br/>A raiz de $v1 é " . sqrt($v1);
           //sqrt() raiz Quadrada
           echo"<br/>O valor de $v2 arredondado é " . round($v2);
           //round()Arredondamento
           echo"<br/>A parte inteira de $v2 é " . intval($v2);
           //intval() Valor inteiro da varíável
            echo"<br/>O valor de $v1 em moeda é R$" . number_format($v1,2, ",");
           //number_format() Formatação


        ?>
    </div>
</body>
</html>