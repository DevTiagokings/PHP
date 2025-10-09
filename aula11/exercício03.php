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
        $i = isset($_GET["i"])?$_GET["i"]:0;
        $f = isset($_GET["f"])?$_GET["f"]:0;
        $ic = isset($_GET["ic"])?$_GET["ic"]:0;

        if ($ic <= 0) {
            $ic = 1; // evita loop infinito
        }

       while ($i <=  $f){
        echo "$i  <br>";
        $i += $ic;
       }
        ?>

    </div>
</body>

</html>