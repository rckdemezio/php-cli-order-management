# PHP CLI Order Management

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat&logo=php&logoColor=white)
![Status](https://img.shields.io/badge/Status-Em%20desenvolvimento-yellow)
![Interface](https://img.shields.io/badge/Interface-CLI-black)

Sistema de gerenciamento de pedidos desenvolvido em PHP puro, executado através da interface de linha de comando (CLI), sem frameworks ou dependências externas nesta etapa inicial.

## Objetivo

Este projeto tem como objetivo praticar e aprimorar os conhecimentos em PHP, lógica de programação, organização de código, boas práticas de desenvolvimento e versionamento com Git.

O sistema será desenvolvido incrementalmente, partindo da programação procedural até conceitos mais avançados da linguagem.

## Funcionalidades

- [x] Menu interativo
- [ ] Cadastro de pedidos
- [ ] Listagem de pedidos
- [ ] Busca de pedidos por ID
- [ ] Cancelamento de pedidos
- [ ] Finalização de pedidos
- [ ] Validação de dados
- [ ] Geração de relatórios financeiros
- [ ] Persistência de dados em JSON

## Regras de negócio

- Cada pedido deve possuir um identificador único.
- O nome do cliente deve possuir no mínimo três caracteres.
- O nome do produto não pode ser vazio.
- A quantidade deve ser um número inteiro maior que zero.
- O preço unitário deve ser maior que zero.
- Todo pedido deve ser cadastrado inicialmente como pendente.
- Somente pedidos pendentes podem ser cancelados ou finalizados.
- Apenas pedidos finalizados devem compor o faturamento.

## Tecnologias

- PHP 8.1+
- PHP CLI
- Git
- GitHub
- JSON (implementação futura)

## Conceitos praticados

- Funções
- Arrays associativos
- Estruturas condicionais
- Estruturas de repetição
- Tipagem estrita
- Union Types
- Passagem por referência
- Validação de dados
- Enums
- Separação de responsabilidades
- Tratamento de erros

## Roadmap

- [ ] Implementação procedural
- [ ] Refatoração e organização do código
- [ ] Implementação de Enums
- [ ] Persistência de dados
- [ ] Programação orientada a objetos
- [ ] Composer e autoload PSR-4
- [ ] Testes automatizados
- [ ] Integração contínua com GitHub Actions

## Status do projeto

Em desenvolvimento.

Projeto de caráter educacional, desenvolvido para consolidar os fundamentos do PHP e evoluir gradualmente na aplicação de boas práticas de desenvolvimento de software.
