<?php

require_once __DIR__ . '/funcoes.php';

$nomeProduto = 'Lasanha à bolonhesa';
$precoProduto = 42.9;
$vendaDoItem = 380;
$faturamentoTotal = 5200;

// usa a funcao de analise
$mensagemDoBI = analisarDesempenho($vendaDoItem, $faturamentoTotal);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>restaurante - bi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-3">

    <h4>Dashboard simples</h4>
    <p class="text-muted">dados gerais</p>

    <?php
    // aqui chama a funcao que gera o card
    echo gerarCardHTML($nomeProduto, $precoProduto, $mensagemDoBI);
    ?>

</body>
</html>
