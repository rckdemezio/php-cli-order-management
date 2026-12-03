<?php

declare(strict_types=1);

enum StatusPedido: string
{
    case PENDENTE   = 'pendente';
    case FINALIZADO = 'finalizado';
    case CANCELADO  = 'cancelado';

    public function label(): string
    {
        return match($this) {
            self::PENDENTE => 'Pendente',
            self::FINALIZADO => 'Finalizado',
            self::CANCELADO => 'Cancelado',
        };
    }

    public function podeAlterar(): bool
    {
        return $this === self::PENDENTE;
    }
}

function message_error(string $msg): string
{
    $prefix = "[-]ERROR: ";

    return $prefix .= $msg . " Try again\n";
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

    if ($valor === false || $valor <= 0) {
        return false;
    }

    return $valor;
}

/**
 * Valida e converte um preço monetário para centavos,
 * sem utilizar números de ponto flutuante (float).
 * @param string $preco Valor monetário informado pelo usuário.
 *
 * @return int|false|null
 *         int   - Preço válido convertido em centavos.
 *         false - Formato inválido ou preço menor ou igual a zero.
 *         null  - Valor excede o limite de um inteiro.
 */
function validarPrecoCentavos(string $preco): int|false|null
{
    $valorLimpo = trim($preco);

    if ( $valorLimpo === '') return false;

    $formatoSimples = '/\A[0-9]+(?:[.,][0-9]{1,2})?\z/';

    $formatoBrasileiro = '/\A[0-9]{1,3}(?:\.[0-9]{3})+(?:,[0-9]{1,2})?\z/';

    if(preg_match($formatoBrasileiro, $valorLimpo) === 1) $valorLimpo = str_replace('.', '', $valorLimpo); elseif (preg_match($formatoSimples, $valorLimpo) !== 1) return false;

    $valorLimpo = str_replace(',', '.', $valorLimpo);

    [$reais, $centavos] = array_pad(
        explode('.', $valorLimpo, 2),
        2,
        '0'
    );

    $centavos = str_pad($centavos, 2, '0', STR_PAD_RIGHT);

    $centavosInt = (int) $centavos;

    $reais = ltrim($reais, '0');

    $reais = $reais === '' ? '0' : $reais;


    $reaisInt = filter_var($reais, FILTER_VALIDATE_INT);

    if($reaisInt === false) return null;

    if($reaisInt > intdiv(PHP_INT_MAX - $centavosInt, 100)) return null;

    $totalCentavos = ($reaisInt * 100) + $centavosInt;

    return $totalCentavos > 0 ? $totalCentavos : false;
}

/**
 * Lendo uma linha do terminal removendo quebras de linha externas. Evitando chamada direta do readline.
 *
 * @param string $entrada
 * @return string|false
 */
function lerEntrada(string $entrada): string|false
{
    if($entrada !== '') echo $entrada;

    $linha = fgets(STDIN);

    if($linha === false) return false;

    return trim($linha);
}

function gerarProximoId(array $pedidos, string|int $chave = 'id'): int
{
    $ids = array_column($pedidos, $chave);

    $proximoId = empty($ids) ? 1 : max($ids) + 1;

    return $proximoId;
}

/**
 * Calcula o valor total de um pedido (quantidade * preço).
 *
 * @param array<string, mixed> $pedido
 */
function calcularTotalPedido(array $pedido): float
{
    return (int) $pedido['quantidade'] * (float) $pedido['preco'];
}

/**
 * Atualiza o status de um pedido se ele existir e estiver com status 'pendente'.
 *
 * @param array<int, array<string, mixed>> $pedidos
 */
function alterarStatusPedido(array &$pedidos, int $id, StatusPedido $novo_status): bool
{
    foreach ($pedidos as &$pedido) {
        if ((int) ($pedido['id'] ?? 0) === $id) {
            $status_atual = StatusPedido::tryFrom((string) ($pedido['status'] ?? ''));

            if ($status_atual === null || !$status_atual->podeAlterar()) {
                unset($pedido);
                return false;
            }

            $pedido['status'] = $novo_status->value;
            unset($pedido);
            return true;
        }
    }

    unset($pedido);
    return false;
}

/**
 * Busca um pedido pelo ID e retorna o array correspondente ou false se não encontrado.
 *
 * @param array<int, array<string, mixed>> $pedidos
 * @return array<string, mixed>|false
 */
function buscarPedido(array $pedidos, int $id): array|false
{
    foreach($pedidos as $pedido) {
        if((int) ($pedido['id'] ?? 0) === $id) {
            return $pedido;
        }
    }

    return false;
}


/**
 * Formata e exibe os dados de um único pedido no terminal.
 *
 * @param array<string, mixed> $pedido
 */
function imprimirPedido(array $pedido): void
{
    $total = calcularTotalPedido($pedido);

    $precoFmt = number_format((float) $pedido['preco'], 2, ',', '.');
    $totalFmt = number_format($total, 2, ',', '.');

    echo sprintf(
        "#%d | Cliente: %s | Produto: %s | Qtd: %d | Unit.: R$ %s | Total: R$ %s | Status: %s\n",
        $pedido['id'],
        $pedido['cliente'],
        $pedido['produto'],
        $pedido['quantidade'],
        $precoFmt,
        $totalFmt,
        $pedido['status']
    );
}

/**
 * Solicita e valida um ID inteiro positivo ao usuário.
 * Retorna o ID inteiro, false se inválido ou null em caso de EOF.
 */
function solicitarId(): int|false|null
{
    $entrada = lerEntrada("Informe o ID do pedido: ");

    if ($entrada === false) {
        return null;
    }

    $id = filter_var($entrada, FILTER_VALIDATE_INT);

    if ($id === false || $id <= 0) {
        echo message_error('Informe um ID numérico inteiro maior que zero.');
        return false;
    }

    return $id;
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

        if ($cliente === false) {
            echo "\nEntrada encerrada antes de concluir o cadastro.\n";
            return;
        }

        if (!validarCliente($cliente)) {
            echo message_error('O nome do cliente deve ter no mínimo 3 caracteres.');
        }
    } while (!validarCliente($cliente));

    do {
        $produto = lerEntrada('Nome do Produto: ');

        if ($produto === false) {
            echo "\nEntrada encerrada antes de concluir o cadastro.\n";
            return;
        }

        if ($produto === '') {
            echo message_error('Produto não pode ser vazio.');
        }
    } while ($produto === '');

    do {
        $qtdEntrada = lerEntrada("Quantidade (inteiro maior que zero): ");

        if ($qtdEntrada === false) {
            echo "\nEntrada encerrada antes de concluir o cadastro.\n";
            return;
        }

        $quantidade = validarQuantidade($qtdEntrada);

        if ($quantidade === false) {
            echo message_error('Informe um número inteiro maior que zero.');
        }
    } while ($quantidade === false);

    do {
        $precoEntrada = lerEntrada("Preço unitário (ex: 150.00): ");

        if ($precoEntrada === false) {
            echo "\nEntrada encerrada antes de concluir o cadastro.\n";
            return;
        }

        $preco = validarPrecoCentavos($precoEntrada);

        if ($preco === false) {
            echo message_error('Informe um preço válido maior que zero.');
        } elseif ($preco === null) {
            echo message_error('O valor informado excede o limite permitido.');
        } else {
            echo "Preço válido: {$preco} centavos.\n";
        }
    } while ($preco === false);

    $pedido = [
        'id'         => gerarProximoId($pedidos),
        'cliente'    => $cliente,
        'produto'    => $produto,
        'quantidade' => $quantidade,
        'preco'      => $preco,
        'status'     => StatusPedido::PENDENTE->value,
    ];

    $pedidos[] = $pedido;

    echo "\nPedido #{$pedido['id']} cadastrado com sucesso!\n";
}

function listarPedidos(array $pedidos): void
{
    echo "\n--- Listar Pedidos ---\n";

    if(empty($pedidos)) {
        echo "\nNenhum pedido cadastrado.\n";
        return;
    }

    foreach ($pedidos as $pedido) {
        imprimirPedido($pedido);
    }
}

/**
 * Cancela um pedido pendente pelo ID.
 *
 * @param array<int, array<string, mixed>> $pedidos
 */
function cancelarPedido(array &$pedidos, int $id): bool
{
    return alterarStatusPedido($pedidos, $id, StatusPedido::CANCELADO);
}

/**
 * Finaliza um pedido pendente pelo ID.
 *
 * @param array<int, array<string, mixed>> $pedidos
 */
function finalizarPedido(array &$pedidos, int $id): bool
{
    return alterarStatusPedido($pedidos, $id, StatusPedido::FINALIZADO);
}

/**
 * Exibe o resumo quantitativo e financeiro dos pedidos.
 *
 * @param array<int, array<string, mixed>> $pedidos
 */
function exibirRelatorio(array $pedidos): void
{
    $totalPedidos = count($pedidos);
    $pendentes = 0;
    $finalizados = 0;
    $cancelados = 0;
    $faturamento = 0.0;
    $valor_pendente = 0.0;

    foreach ($pedidos as $pedido) {
        $status = StatusPedido::tryFrom((string) ($pedido['status'] ?? ''));
        $total = calcularTotalPedido($pedido);

        match ($status) {
            StatusPedido::PENDENTE => (function () use (&$pendentes, &$valor_pendente, $total): void {
                $pendentes++;
                $valor_pendente += $total;
            })(),
            StatusPedido::FINALIZADO => (function () use (&$finalizados, &$faturamento, $total): void {
                $finalizados++;
                $faturamento += $total;
            })(),
            StatusPedido::CANCELADO => (function () use (&$cancelados): void {
                $cancelados++;
            })(),
            null => null,
        };
    }

    echo "\n===== RELATÓRIO DE PEDIDOS =====\n\n";
    echo "Total de pedidos: {$totalPedidos}\n";
    echo "Pedidos pendentes: {$pendentes}\n";
    echo "Pedidos finalizados: {$finalizados}\n";
    echo "Pedidos cancelados: {$cancelados}\n\n";
    echo "Faturamento: R$ " . number_format($faturamento, 2, ',', '.') . "\n";
    echo "Valor pendente: R$ " . number_format($valor_pendente, 2, ',', '.') . "\n";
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

