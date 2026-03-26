<?php

// funcao para formatar o valor em moeda
function formatarMoeda($valor)
{
    // garante que é numero
    $valor = (float) $valor;

    // 2 casas decimais, virgula no decimal, ponto nos milhares
    $numeroFormatado = number_format($valor, 2, ',', '.');

    // concatena com R$ usando o ponto
    $textoComCifrao = 'R$ ' . $numeroFormatado;

    return $textoComCifrao;
}

// o menor que 10% alerta, senao estrela
function analisarDesempenho($vendaItem, $faturamentoTotal)
{
    // divisao por zero da problema, entao trato antes
    if ($faturamentoTotal == 0) {
        return 'ALERTA: Baixa Conversão';
    }

    // regra de 3: parte no total, depois x 100 = porcentagem
    $divisao = $vendaItem / $faturamentoTotal;
    $porcentagem = $divisao * 100;

    if ($porcentagem < 10) {
        $resultado = 'ALERTA: Baixa Conversão';
    } else {
        $resultado = 'Produto Estrela';
    }

    return $resultado;
}

// junta tudo num card
function gerarCardHTML($nome, $preco, $mensagemBI)
{
    $nomeEscapado = htmlspecialchars($nome, ENT_QUOTES, 'UTF-8');

    $mensagemEscapada = htmlspecialchars($mensagemBI, ENT_QUOTES, 'UTF-8');

    $precoEmTexto = formatarMoeda($preco);
    $precoEscapado = htmlspecialchars($precoEmTexto, ENT_QUOTES, 'UTF-8');

    // concatenacao com .
    $html = '<div class="card" style="width: 18rem;">';
    $html = $html . '<div class="card-body">';
    $html = $html . '<p class="mb-1"><strong>' . $nomeEscapado . '</strong></p>';
    $html = $html . '<p class="mb-2">' . $precoEscapado . '</p>';
    $html = $html . '<p class="mb-0 small text-muted">' . $mensagemEscapada . '</p>';
    $html = $html . '</div>';
    $html = $html . '</div>';

    return $html;
}
