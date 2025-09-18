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

$estado = isset($_GET["estado"]) ? strtoupper($_GET["estado"]) : 0;

        switch ($estado) {
            // Região Norte
            case 'AC':
                echo "Acre - Região Norte";
                break;
            case 'AM':
                echo "Amazonas - Região Norte";
                break;
            case 'AP':
                echo "Amapá - Região Norte";
                break;
            case 'PA':
                echo "Pará - Região Norte";
                break;
            case 'RO':
                echo "Rondônia - Região Norte";
                break;
            case 'RR':
                echo "Roraima - Região Norte";
                break;
            case 'TO':
                echo "Tocantins - Região Norte";
                break;
            
            // Região Nordeste
            case 'AL':
                echo "Alagoas - Região Nordeste";
                break;
            case 'BA':
                echo "Bahia - Região Nordeste";
                break;
            case 'CE':
                echo "Ceará - Região Nordeste";
                break;
            case 'MA':
                echo "Maranhão - Região Nordeste";
                break;
            case 'PB':
                echo "Paraíba - Região Nordeste";
                break;
            case 'PE':
                echo "Pernambuco - Região Nordeste";
                break;
            case 'PI':
                echo "Piauí - Região Nordeste";
                break;
            case 'RN':
                echo "Rio Grande do Norte - Região Nordeste";
                break;
            case 'SE':
                echo "Sergipe - Região Nordeste";
                break;
            
            // Região Centro-Oeste
            case 'DF':
                echo "Distrito Federal - Região Centro-Oeste";
                break;
            case 'GO':
                echo "Goiás - Região Centro-Oeste";
                break;
            case 'MT':
                echo "Mato Grosso - Região Centro-Oeste";
                break;
            case 'MS':
                echo "Mato Grosso do Sul - Região Centro-Oeste";
                break;
            
            // Região Sudeste
            case 'ES':
                echo "Espírito Santo - Região Sudeste";
                break;
            case 'MG':
                echo "Minas Gerais - Região Sudeste";
                break;
            case 'RJ':
                echo "Rio de Janeiro - Região Sudeste";
                break;
            case 'SP':
                echo "São Paulo - Região Sudeste";
                break;
            
            // Região Sul
            case 'PR':
                echo "Paraná - Região Sul";
                break;
            case 'RS':
                echo "Rio Grande do Sul - Região Sul";
                break;
            case 'SC':
                echo "Santa Catarina - Região Sul";
                break;
            
            default:
                echo "Estado não encontrado ou inválido.";
                break;
        }
?>

    </div>
</body>

</html>