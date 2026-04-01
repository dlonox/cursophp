<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP</title>
</head>
<body>
    <H1>Exemplo de PHP</H1>
    <?php
    //Sem esse comando a baixo a hora é defina conforme o servidor.
    date_default_timezone_set("America/Sao_Paulo");
    // Comanda a baixo define (d= define dia em numerção, o D maiusculo define no dia da semana)
    // M= define mês
    // Y= define ano (year)
    echo "Hoje é dia " .  date("d/M/Y");
    // comando a baixo de o horario em tempo real G= HORA i= minutos s= segundos
    echo " e a hora atual é " . date("G:i:s");

    ?>
</body>
</html>