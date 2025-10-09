<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="_css/estilo.css"/>
    <title>integração HTML e PHP</title>
</head>
<body>
    <div>
       <pre>
           <?php
            $v = array("A", "J", "M", "X", "K");
            print_r($v);
            array_push ($v, "o");
            print_r($v);
           ?>
       </pre>
    </div>
</body>
</html>