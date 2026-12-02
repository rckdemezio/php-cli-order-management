# 📦 PHP CLI Order Management

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat&logo=php&logoColor=white)
![Status](https://img.shields.io/badge/Status-Em%20desenvolvimento-yellow)
![Interface](https://img.shields.io/badge/Interface-CLI-black)

Sistema de gerenciamento de pedidos desenvolvido em PHP puro,
executado através da interface de linha de comando (CLI),
sem frameworks ou dependências externas nesta etapa inicial.

## 🎯 Objetivo

Este projeto tem como objetivo praticar e aprimorar os
conhecimentos em PHP, lógica de programação, organização
de código, boas práticas de desenvolvimento e versionamento
com Git.

O sistema será desenvolvido incrementalmente, partindo da
programação procedural até conceitos mais avançados da linguagem.

## 📂 Estrutura do projeto

```text
php-cli-order-management/
├── index.php          # Ponto de entrada e controle do menu
├── src/
│   └── pedidos.php    # Regras de negócio, validações e relatórios
└── README.md         # Documentação do projeto
```

## 🚀 Como executar

### Pré-requisitos

- PHP 8.1 ou superior
- PHP CLI
- Extensão mbstring, caso utilizada na validação de textos

### Executando o projeto

No terminal, a partir da raiz do projeto, execute:

```bash
php index.php
```

Também é possível simular entradas via pipe ou redirecionamento:

```bash
printf "1\nJoão\nTeclado\n2\n150.00\n2\n6\n0\n" | php index.php
```

### Menu do sistema

```text
===== SISTEMA DE PEDIDOS =====

1 - Cadastrar pedido
2 - Listar pedidos
3 - Buscar pedido
4 - Cancelar pedido
5 - Finalizar pedido
6 - Exibir relatório
0 - Sair

Escolha uma opção:
```

## ⚙️ Funcionalidades

- [x] Menu interativo com `match` e loop contínuo
- [x] Tratamento de fim de entrada (EOF)
- [x] Cadastro de pedidos
- [x] Geração de IDs incrementais
- [x] Listagem de pedidos com cálculo de total
- [x] Busca de pedidos por ID
- [x] Cancelamento de pedidos
- [x] Finalização de pedidos
- [x] Validação de dados
- [x] Geração de relatórios financeiros
- [ ] Persistência de dados em JSON

## 📋 Regras de negócio

| Campo          | Regra                             |
| -------------- | --------------------------------- |
| ID             | Único e gerado automaticamente    |
| Cliente        | Mínimo de três caracteres         |
| Produto        | Não pode ser vazio                |
| Quantidade     | Número inteiro maior que zero     |
| Preço unitário | Número válido maior que zero      |
| Status         | Pendente, finalizado ou cancelado |

### Regras de status

- Todo pedido deve ser cadastrado inicialmente como `pendente`.
- Somente pedidos pendentes podem ser cancelados ou finalizados.
- Pedidos cancelados não podem ser finalizados.
- Pedidos finalizados não podem ser cancelados.
- Apenas pedidos finalizados devem compor o faturamento.

### Fluxo de status

```mermaid
flowchart TD
    A[Novo pedido] --> B[Pendente]
    B -->|Finalizar| C[Finalizado]
    B -->|Cancelar| D[Cancelado]
```

## 💰 Relatório financeiro

O sistema disponibiliza um relatório quantitativo e financeiro
dos pedidos cadastrados.

Exemplo de saída:

```text
===== RELATÓRIO DE PEDIDOS =====

Total de pedidos: 5
Pedidos pendentes: 2
Pedidos finalizados: 2
Pedidos cancelados: 1

Faturamento: R$ 850,00
Valor pendente: R$ 320,00
```

Os valores dos pedidos cancelados não compõem o faturamento
nem o valor pendente.

## 🛠️ Tecnologias

- PHP 8.1+
- PHP CLI
- Git
- GitHub
- JSON (implementação futura)

## 📚 Conceitos praticados

- Programação procedural
- Funções
- Arrays associativos
- Estruturas condicionais
- Expressão `match`
- Estruturas de repetição
- Tipagem estrita (`declare(strict_types=1)`)
- Tipagem de parâmetros e retornos
- Union Types
- Comparações estritas
- Passagem por referência
- Validação de dados
- Manipulação de entradas via `STDIN`
- Tratamento de fim de entrada (EOF)
- Separação de responsabilidades
- Implementação de regras de negócio
- Enums (próximas etapas)

## 🗺️ Roadmap

O projeto será desenvolvido de forma incremental,
aplicando novos conceitos e boas práticas a cada etapa.

- [x] Implementação procedural
- [ ] Refatoração e organização do código
- [ ] Implementação de Enums
- [ ] Persistência de dados em JSON
- [ ] Representação de valores monetários em centavos
- [ ] Programação orientada a objetos
- [ ] Composer e autoload PSR-4
- [ ] Testes automatizados
- [ ] Integração contínua com GitHub Actions

## 💾 Armazenamento de dados

Nesta etapa do projeto, os pedidos são armazenados em memória,
utilizando arrays do PHP.

Consequentemente, os dados são perdidos ao encerrar a aplicação.

A persistência em arquivos JSON será implementada em uma
etapa futura do desenvolvimento.

## 🚧 Status do projeto

**Em desenvolvimento.**

Projeto de caráter educacional, desenvolvido para consolidar
os fundamentos do PHP e evoluir gradualmente na aplicação
de boas práticas de desenvolvimento de software.

---

Desenvolvido com PHP puro, com foco em aprendizado contínuo,
qualidade de código e evolução profissional.
