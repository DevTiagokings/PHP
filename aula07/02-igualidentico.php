<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="_css/estilo.css"/>
  <meta charset="UTF-8"/>
  <title>Curso de PHP - CursoemVideo.com</title>
</head>
<body>
<div>
    <?php
        $a =3;
        $b = "3";
        $r = $a == $b?"SIM":"NÂO";
        $p = $a === $b?"SIM":"NÂO";
        echo"As varíaveis A e B são iguais? $r";
        echo"<br>As varíaveis A e B são idênticas? $p";
    ?>
</div>
</body>
</html>
 