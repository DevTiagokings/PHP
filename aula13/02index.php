<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="_css/estilo.css"/>
  <meta charset="UTF-8"/>
  <title>Curso de PHP - CursoemVideo.com</title>
</head>
<body>
<div>
    <form action="02-tabuada.php" method="$_GET">
        <select name="num" >
           <?php
             for($c=1; $c<=10; $c++){
                print"<option>$c</option>";
             }
            ?>
        </select>
        <input type="submit" value="Tabuada">
    </form>
 
</div>
</body>
</html>
 