<?php

declare(strict_types=1);

require_once __DIR__ . '/src/pedidos.php';


$pedidos = [
    [
        'id' => 1,
        'cliente' => 'João',
        'produto' => 'Teclado',
        'quantidade' => 2,
        'preco' => 150.00,
        'status' => 'pendente',
    ]
];
$continuar = true;

do {
    exibirMenu();

    $opcao = lerEntrada("Escolha uma opção: ");

    if ($opcao === false) {
        echo "\nFim da entrada (EOF) detectado. Encerrando o sistema...\n";
        break;
    }

    $continuar = match( $opcao ) {
        '1' => (function() use (&$pedidos): bool {
            cadastrarPedido($pedidos);
            return true;
        })(),

        '2' => (function() use ($pedidos): bool {
            listarPedidos($pedidos);
            return true;
        })(),

        '3' => (function() use ($pedidos): bool {
            $id = solicitarId();

            if ($id === null) {
                echo "\nEntrada encerrada (EOF) durante a busca.\n";
                return false;
            }

            if ($id === false) {
                return true;
            }

            $encontrado = buscarPedido($pedidos, $id);

            if ($encontrado === false) {
                echo "\nPedido #{$id} não encontrado.\n";
            } else {
                echo "\n--- Pedido Encontrado ---\n";
                imprimirPedido($encontrado);
            }

            return true;
        })(),

        '4', '5', '6' => (function (): bool {
            echo "\nOpção ainda não implementada neste commit.\n";
            return true;
        })(),

        '0' => (function (): bool {
            echo "\nSaindo do sistema...\n";
            return false;
        })(),

        default => (function (): bool {
            echo "\nOpção inválida.\n";
            return true;
        })(),
    };
} while($continuar);

exibirMenu();
