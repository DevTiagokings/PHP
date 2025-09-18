<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="_css/estilo.css" />
    <meta charset="UTF-8" />
    <title>Curso de PHP - CursoemVideo.com</title>
</head>

<body>
    <div>
        <?php
        $n1 = isset($_GET["n1"])?$_GET["n1"]:10;
        $n2 = isset($_GET["n2"])?$_GET["n2"]:10;
        $m = ($n1 + $n2)/2;
        if ( $m > 7 ){
            echo "As notas $n1 e $n2 resultaram na média $m<br>";
            echo "APROVADO";
        }

        else {
             echo "As notas $n1 e $n2 resultaram na média $m<br>";
             echo "Reprovado";
        };

        
      
        
    ?>
    </div>
</body>

</html>