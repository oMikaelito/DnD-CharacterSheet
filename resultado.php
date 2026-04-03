<?php
require_once 'autoload.php';

function calcularCustoPontos($atributo) {
    $tabela_custo = [
        8 => 0,
        9 => 1,
        10 => 2,
        11 => 3,
        12 => 4,
        13 => 5,
        14 => 7,
        15 => 9
    ];
    return $tabela_custo[$atributo] ?? null;
}

function calcularModificador($atributo) {
    return floor(($atributo - 10) / 2);
}

try {
    $nome = $_POST['nome'];
    $raca = $_POST['raca'];
    $classe = $_POST['classe'];

    $racaObj = new $raca();
    $classeObj = new $classe();

    $atributos = [
        'forca' => (int)$_POST['forca'],
        'destreza' => (int)$_POST['destreza'],
        'constituicao' => (int)$_POST['constituicao'],
        'inteligencia' => (int)$_POST['inteligencia'],
        'sabedoria' => (int)$_POST['sabedoria'],
        'carisma' => (int)$_POST['carisma']
    ];

    $total_pontos = 0;
    foreach ($atributos as $atributo => $valor) {
        $custo = calcularCustoPontos($valor);
        if ($custo === null) {
            throw new Exception("Valor inválido para o atributo {$atributo}. Deve estar entre 8 e 15.");
        }
        $total_pontos += $custo;
    }

    echo '<!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Resultado</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
    <div class="container">';

    if ($total_pontos === 27) {
        $distribuidor = new DistribuicaoPontos();
        $atributos_distribuidos = $distribuidor->distribuir(
            $atributos['forca'],
            $atributos['destreza'],
            $atributos['constituicao'],
            $atributos['inteligencia'],
            $atributos['sabedoria'],
            $atributos['carisma']
        );

        $personagem = new Personagem($nome, $classeObj, $racaObj, $atributos_distribuidos);

        echo '<h3>Personagem Criado!</h3>';
        echo '<div class="personagem-info">';
        echo '<p><strong>Nome  - </strong> ' . htmlspecialchars($personagem->nome) . '</p>';
        echo '<p><strong>Classe  - </strong> ' . htmlspecialchars(get_class($personagem->classe)) . '</p>';
        echo '<p><strong>Raça  - </strong> ' . htmlspecialchars(get_class($personagem->raca)) . '</p>';
        echo '<br><br><h2>-= Atributos =-</h2>';
        echo '<ul>';
        foreach ($personagem->atributos as $atributo => $valor) {
            $modificador = calcularModificador($valor);
            echo '<li><strong>' . ucfirst($atributo) . ':</strong> ' . $valor . ' (Modificador: ' . $modificador . ')</li>';
        }
        echo '</ul>';
        echo '<p><strong><br>Pontos de Vida: </strong> ' . htmlspecialchars($personagem->pontos_de_vida) . '</p>';
        echo '</div>';
    } else {
        echo '<p class="error">Erro: A soma dos pontos gastos deve ser exatamente 27. <br>Pontos gastos: ' . $total_pontos . '.</p>';
    }

    echo '</div></body></html>';

} catch (Exception $e) {
    echo '<!DOCTYPE html>
    <html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Erro</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
    <div class="container">
        <p class="error">Erro: ' . htmlspecialchars($e->getMessage()) . '</p>
    </div></body></html>';
}