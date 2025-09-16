<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado do Imposto de Renda</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <?php
    
    if (isset($_GET['renda'])) {
        $renda = $_GET['renda'];
        $imposto = 0;
        
        echo "<h2>Sua renda anual é: R$ " . number_format($renda, 2, ',', '.') . "</h2>";
        
        
        if ($renda <= 25344) {
            echo "<p>Sua renda anual é menor ou igual a R$ 25.344,00.</p>";
            echo "<h2>Você está isento e não precisa pagar Imposto de Renda.</h2>";
        } 
       
        elseif ($renda > 25344 && $renda <= 33919) {

            $aliquota = $renda * (7.5/100);
            $imposto = $aliquota - 1900.80;
            echo "<p>Sua renda anual de R$ " . number_format($renda, 2, ',', '.') . " se enquadra na alíquota de 7,5%.</p>";
            echo "<h2>Você vai pagar R$ " . number_format($imposto, 2, ',', '.') . " de imposto de renda </h2>";

        }

        elseif ($renda > 33919 && $renda <= 45012) {

            $aliquota = $renda * (15/100);
            $imposto = $aliquota - 4444.80;
            echo "<p>Sua renda anual de R$ " . number_format($renda, 2, ',', '.') . " se enquadra na alíquota de 15%.</p>";
            echo "<h2>Você vai pagar R$ " . number_format($imposto, 2, ',', '.') . " de imposto de renda </h2>";

        }

        elseif ($renda > 45012 && $renda <= 55976) {

            $aliquota = $renda * (22.5/100);
            $imposto = $aliquota -  7820.76;
            echo "<p>Sua renda anual de R$ " . number_format($renda, 2, ',', '.') . " se enquadra na alíquota de 22,5%.</p>";
            echo "<h2>Você vai pagar R$ " . number_format($imposto, 2, ',', '.') . " de imposto de renda </h2>";

        }

        elseif ($renda > 55976) {

            $aliquota = $renda * (27.5/100);
            $imposto = $aliquota - 10619.52;
            echo "<p>Sua renda anual de R$ " . number_format($renda, 2, ',', '.') . " se enquadra na alíquota de 27,5%.</p>";
            echo "<h2>Você vai pagar R$ " . number_format($imposto, 2, ',', '.') . " de imposto de renda </h2>";

        }
        
    } else {

        echo "<h2>Por favor, insira sua renda na página anterior.</h2>";
    }
    ?>
    <a href="index.html"><button>Voltar</button></a>
</body>
</html>