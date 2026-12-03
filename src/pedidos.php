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
 * Preenche uma coluna considerando a largura visual do texto.
 * Não trunca informações: a tabela calcula as larguras previamente.
 */
function formatarColuna(
    string $valor,
    int $largura,
    bool $alinharDireita = false
): string {
    $espacos = max(0, $largura - mb_strwidth($valor, 'UTF-8'));
    $preenchimento = str_repeat(' ', $espacos);

    return $alinharDireita
        ? $preenchimento . $valor
        : $valor . $preenchimento;
}

/**
 * Monta uma linha horizontal com as larguras calculadas da tabela.
 *
 * @param int[] $larguras
 */
function montarDivisoria(array $larguras): string
{
    return '+' . implode('+', array_map(
        fn (int $largura): string => str_repeat('-', $largura + 2),
        $larguras
    )) . "+\n";
}

/**
 * Formata uma linha da tabela com as larguras de cada coluna.
 * As colunas numéricas ficam alinhadas à direita.
 *
 * @param string[] $valores
 * @param int[] $larguras
 */
function imprimirLinhaTabela(array $valores, array $larguras): void
{
    $colunas = [];

    foreach ($valores as $indice => $valor) {
        $alinharDireita = in_array($indice, [0, 3, 4, 5], true);
        $colunas[] = formatarColuna($valor, $larguras[$indice], $alinharDireita);
    }

    echo '| ' . implode(' | ', $colunas) . " |\n";
}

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
 * Formata um valor em centavos como moeda brasileira (BRL).
 *
 * Converte um inteiro representando centavos para uma string
 * no padrão brasileiro: "R$ 1.234,56".
 *
 * O uso de inteiros (centavos) evita erros de precisão de ponto
 * flutuante no cálculo. A conversão é feita com `intdiv` e `%`,
 * garantindo que o valor seja dividido exatamente em reais e centavos.
 *
 * Exemplos:
 *   formatarMoeda(0);        // "R$ 0,00"
 *   formatarMoeda(5);        // "R$ 0,05"
 *   formatarMoeda(123);      // "R$ 1,23"
 *   formatarMoeda(123456);   // "R$ 1.234,56"
 *   formatarMoeda(100000000);// "R$ 1.000.000,00"
 *
 * @param int $value Valor em centavos (mínimo 0). Valores negativos
 *                   não são suportados por esta implementação.
 *
 * @return string Valor formatado no padrão "R$ 1.234,56",
 *                com ponto como separador de milhar e vírgula
 *                como separador decimal.
 *
 * @see https://www.php.net/manual/pt_BR/function.intdiv.php
 * @see https://www.php.net/manual/pt_BR/function.str-pad.php
 */
function formatarMoeda(int $value): string
{
    $reais = intdiv($value, 100);
    $centavos = $value % 100;

    $reaisFormatado = preg_replace(
        '/\B(?=(\d{3})+(?!\d))/',
        '.',
        (string) $reais
    );

    $centavosFormatado = str_pad(
        (string) $centavos,
        2,
        '0',
        STR_PAD_LEFT
    );

    return "R$ {$reaisFormatado},{$centavosFormatado}";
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
 * Calcula o total de um pedido em centavos.
 *
 * @param array<string, mixed> $pedido
 * @return int|false Total em centavos ou false em caso de erro.
 */
function calcularTotalPedido(array $pedido): int|false
{

    $preco = $pedido['preco'] ?? null;
    $quantidade = $pedido['quantidade'] ?? null;

    if(!is_int($preco) || !is_int($quantidade)) return false;

    if($preco <= 0 || $quantidade <= 0) return false;


    if($preco > intdiv(PHP_INT_MAX, $quantidade)) return false;

    return $preco * $quantidade;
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
 * Exibe os pedidos em uma tabela de colunas dinâmicas.
 * A largura de cada coluna considera o cabeçalho e todos os registros.
 *
 * @param array<int, array<string, mixed>> $pedidos
 */
function imprimirTabelaPedidos(array $pedidos): void
{
    if ($pedidos === []) {
        echo "Nenhum pedido cadastrado.\n";
        return;
    }

    $cabecalho = ['ID', 'Cliente', 'Produto', 'Qtd.', 'Unitário', 'Total', 'Status'];
    $linhas = [];

    // Prepara os dados sem alterar os valores armazenados nos pedidos.
    foreach ($pedidos as $pedido) {
        $total = calcularTotalPedido($pedido);

        if ($total === false) {
            echo message_error('Não foi possível calcular o total do pedido.');
            return;
        }

        $status = StatusPedido::tryFrom((string) ($pedido['status'] ?? ''));

        $linhas[] = [
            (string) $pedido['id'],
            $pedido['cliente'],
            $pedido['produto'],
            (string) $pedido['quantidade'],
            formatarMoeda($pedido['preco']),
            formatarMoeda($total),
            $status?->label() ?? 'Inválido',
        ];
    }

    // Começa com as larguras dos títulos de cada coluna.
    $larguras = array_map(
        fn (string $titulo): int => mb_strwidth($titulo, 'UTF-8'),
        $cabecalho
    );

    // Amplia cada coluna até caber o maior conteúdo encontrado.
    foreach ($linhas as $linha) {
        foreach ($linha as $indice => $valor) {
            $larguras[$indice] = max(
                $larguras[$indice],
                mb_strwidth($valor, 'UTF-8')
            );
        }
    }

    $divisoria = montarDivisoria($larguras);

    echo $divisoria;
    imprimirLinhaTabela($cabecalho, $larguras);
    echo $divisoria;

    foreach ($linhas as $linha) {
        imprimirLinhaTabela($linha, $larguras);
    }

    echo $divisoria;
}

/**
 * Reutiliza a tabela para exibir um único pedido na opção de busca.
 *
 * @param array<string, mixed> $pedido
 */
function imprimirPedido(array $pedido): void
{
    imprimirTabelaPedidos([$pedido]);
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
        } elseif ($preco > intdiv(PHP_INT_MAX, $quantidade)) {
            // Mesmo um preço válido pode gerar overflow ao multiplicar.
            echo message_error('O total do pedido excede o limite permitido.');
            $preco = false;
        } else {
            echo "Preço válido: {$preco} centavos.\n";
        }
    } while ($preco === false || $preco === null);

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

/**
 * Lista todos os pedidos cadastrados em formato de tabela dinâmica.
 */
function listarPedidos(array $pedidos): void
{
    echo "\n--- Listar Pedidos ---\n\n";

    imprimirTabelaPedidos($pedidos);

    echo "\nTotal de registros: " . count($pedidos) . "\n";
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

    // Acumuladores inteiros: todos os valores estão em centavos.
    $faturamento = 0;
    $valorPendente = 0;

    foreach ($pedidos as $pedido) {
        $status = StatusPedido::tryFrom((string) ($pedido['status'] ?? ''));
        $total = calcularTotalPedido($pedido);

        // Não apresenta um relatório incompleto como se fosse válido.
        if ($status === null || $total === false) {
            echo message_error('Existem pedidos com dados inválidos.');
            return;
        }

        if ($status === StatusPedido::PENDENTE) {
            // Evita overflow antes de acumular o total.
            if ($total > PHP_INT_MAX - $valorPendente) {
                echo message_error('Limite do valor pendente excedido.');
                return;
            }

            $pendentes++;
            $valorPendente += $total;
        } elseif ($status === StatusPedido::FINALIZADO) {
            if ($total > PHP_INT_MAX - $faturamento) {
                echo message_error('Limite do faturamento excedido.');
                return;
            }

            $finalizados++;
            $faturamento += $total;
        } elseif ($status === StatusPedido::CANCELADO) {
            // Pedidos cancelados não entram nos valores financeiros.
            $cancelados++;
        }
    }

    echo "\n===== RELATÓRIO DE PEDIDOS =====\n\n";
    echo "Total de pedidos: {$totalPedidos}\n";
    echo "Pedidos pendentes: {$pendentes}\n";
    echo "Pedidos finalizados: {$finalizados}\n";
    echo "Pedidos cancelados: {$cancelados}\n\n";
    echo "Faturamento: " . formatarMoeda($faturamento) . "\n";
    echo "Valor pendente: " . formatarMoeda($valorPendente) . "\n";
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
