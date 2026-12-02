<?php

declare(strict_types=1);

require_once __DIR__ . '/src/pedidos.php';


$pedidos = [];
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

        '3', '4', '5', '6' => (function (): bool {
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
