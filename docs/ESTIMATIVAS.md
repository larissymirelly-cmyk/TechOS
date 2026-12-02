:::writing{variant="document" id="73182"}
# Estimativas de Esforço — TechOS

## 1. Planning Poker — Sequência de Fibonacci

As estimativas das histórias de usuário foram definidas utilizando a sequência de Fibonacci: 1, 2, 3, 5, 8 e 13 Story Points.

A pontuação representa a complexidade técnica, o esforço e os riscos envolvidos no desenvolvimento de cada funcionalidade.

## 2. Tabela de Estimativas das User Stories

| ID | História de Usuário | Story Points |
|---|---|---:|
| US01 | Login | 8 |
| US02 | Cadastro de Clientes | 3 |
| US03 | Cadastro de Equipamentos | 3 |
| US04 | Abertura de Ordem de Serviço | 5 |
| US05 | Atualização de Status da OS | 3 |
| US06 | Relatórios | 5 |
| | **Total** | **27** |

## 3. Justificativas Técnicas

- **US01 — Login (8 pontos):** envolve autenticação de usuários, validação de credenciais, segurança e possibilidade de integração com JWT e criptografia de senhas.

- **US02 — Cadastro de Clientes (3 pontos):** envolve operações de cadastro, consulta, edição e exclusão de clientes, com validação dos dados.

- **US03 — Cadastro de Equipamentos (3 pontos):** envolve operações CRUD para registrar, consultar, editar e excluir equipamentos.

- **US04 — Abertura de Ordem de Serviço (5 pontos):** exige relacionamento entre clientes, equipamentos e ordens de serviço, além da validação dos dados.

- **US05 — Atualização de Status da OS (3 pontos):** envolve alteração e validação do estado da ordem de serviço, mantendo as informações atualizadas.

- **US06 — Relatórios (5 pontos):** exige consultas, organização, filtragem e apresentação dos dados das ordens de serviço.

## 4. Cronograma de Distribuição das Sprints

| Sprint | Encontros | Objetivo | Principais Entregas |
|---|---|---|---|
| Sprint 1 | 01–10 | Concepção | Requisitos, arquitetura, documentação e planejamento |
| Sprint 2 | 11–20 | Estrutura POO/MVC | Classes, encapsulamento, padrões de projeto e arquitetura MVC |
| Sprint 3 | 21–30 | Frontend e API REST | Interfaces responsivas, integração API e autenticação JWT |
| Sprint 4 | 31–40 | Banco de Dados e Deploy | MySQL, testes, CI/CD, documentação Swagger e publicação |

## 5. Escala de Story Points

- **1–2 pontos:** funcionalidades simples e operações CRUD básicas.
- **3–5 pontos:** telas com validações e integração com API.
- **8 pontos:** funcionalidades com maior complexidade, como autenticação, segurança e criptografia.
- **13 pontos:** módulos muito complexos que devem ser divididos em histórias menores.

## 6. Resultado Final

O backlog inicial do TechOS possui 6 histórias de usuário, totalizando 27 Story Points.

As estimativas foram realizadas com base na complexidade técnica, no esforço necessário e nas funcionalidades previstas para o sistema.

O escopo foi distribuído em quatro Sprints, contemplando desde a concepção até a implementação, os testes e a publicação do sistema.

**Projeto:** TechOS — Gestão de Ordens de Serviço da TechServices.

**Instituição:** SENAI PE — Unidade Belo Jardim.

**Curso:** Técnico em Desenvolvimento de Sistemas.
:::