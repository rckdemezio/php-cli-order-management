<?php

$msg_error = '[-]ERROR: ';

function message_error(string $msg): string
{
    $prefix = "[-]ERROR: ";

    return $prefix.=$msg . " Try again\n";
}

/** Funções auxiliares */

/**
 * Valida nome do cliente evitando que ele digite um nome com menos de 3 caracteres
 *
 * @param string $cliente
 * @return boolean
 */
function validarCliente(string $cliente): bool
{
    return mb_strlen(trim($cliente)) >= 3;
}

/**
 * Filtra a entrada do usuario, verifica se é um inteiro positivo diferente de zero.
 *
 * @param string $quantidade
 * @return integer|false
 */
function validarQuantidade(string $quantidade): int|false
{
    $valor = filter_var(trim($quantidade), FILTER_VALIDATE_INT);

    if($valor === false || $valor <= 0) {
        return false;
    }

    return $valor;
}

/**
 * Valida o preço como número válido (float/int) maior que zero.
 *
 * @param string $preco
 * @return float|false
 */
function validarPreco(string $preco): float|false
{
    $normalizado = str_replace(',', '.', trim($preco));

    if ($normalizado === '' || !is_numeric($normalizado)) {
        return false;
    }

    $valor = (float) $normalizado;

    if (!is_finite($valor) || $valor <= 0) {
        return false;
    }

    return $valor;
}

/**
 * Lendo uma linha do terminal removendo quebras de linha externas. Evitando chamada direta do readline.
 *
 * @param string $entrada
 * @return string
 */
function lerEntrada(string $entrada): string
{
    echo $entrada;
    $linha = fgets(STDIN);

    return $linha === false ? '' : trim($linha);
}

/**
 * Função responsável por cadastrar um pedido.
 *
 * @param array $pedidos
 * @return void
 */
function cadastrarPedido(array &$pedidos): void
{
    echo "\n--- Cadastrar Pedido ---\n";

    do {
        $cliente = lerEntrada("Nome do cliente: (Mín 3 caracteres.): ");

        if(!validarCliente($cliente)) {
            echo message_error('O nome do cliente de ter no mínimo 3 caracteres.');
        }

    } while(!validarCliente($cliente));

    do {
        $produto = trim(lerEntrada('Nome do Produto: '));
        if($produto === '') {
            echo message_error('Produto não pode ser vazio.');
        }
    } while($produto === '');

    do {
        $qtdEntrada = lerEntrada("Quantidade (inteiro maior que zero): ");
        $quantidade = validarQuantidade($qtdEntrada);

        if($quantidade === false) {
            echo message_error('Informe um número inteiro maior que zero.');
        }
    } while($quantidade === false);

    do {
        $precoEntrada = lerEntrada("Preço unitário (ex: 150.00): ");
        $preco = validarPreco($precoEntrada);
        if ($preco === false) {
            echo "Erro: informe um preço numérico maior que zero.\n";
        }
    } while ($preco === false);

    $pedido = [
        'id' => 1,
        'cliente' => trim($cliente),
        'produto' => $produto,
        'quantidade' => $quantidade,
        'status'    => 'pendente',
    ];

    $pedidos[] = $pedido;

    echo "\nPedido #{$pedido['id']} cadastrado com sucesso!\n";
}

/**
 * Exibe o menu principal do sistema.
 */
function exibirMenu(): void
{
    echo "\n===== SISTEMA DE PEDIDOS =====\n\n";
    echo "1 - Cadastrar pedido\n";
    echo "2 - Listar pedidos\n";
    echo "3 - Buscar pedido\n";
    echo "4 - Cancelar pedido\n";
    echo "5 - Finalizar pedido\n";
    echo "6 - Exibir relatório\n";
    echo "0 - Sair\n\n";
}

