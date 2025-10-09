<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="_css/estilo.css"/>
  <meta charset="UTF-8"/>
  <title>Curso de PHP - CursoemVideo.com</title>
</head>
<body>
<div>
    <pre>
        <table border="1"><tr>
            <?php
                $v = array(0=>5,
                           1=>9,
                           2=>8,
                           3=>7);
                unset($v[0]);
                print_r($v);
            ?>
        </table>
    </pre>
</div>
</body>
</html>
 