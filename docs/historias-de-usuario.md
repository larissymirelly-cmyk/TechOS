# Histórias de Usuário — TechOS

## HU01 — Login
**Como** usuário do sistema,  
**quero** realizar login com e-mail e senha,  
**para** acessar as funcionalidades de acordo com meu perfil.

**Critérios de aceitação:**
- Dado que o usuário possui cadastro, quando informar os dados corretos, deverá acessar o sistema.
- Dado que informar dados incorretos, deverá receber uma mensagem de erro.

## HU02 — Cadastro de Clientes
**Como** atendente,  
**quero** cadastrar clientes,  
**para** manter os dados dos clientes organizados.

**Critérios de aceitação:**
- O sistema deverá permitir informar nome, telefone, e-mail e CPF.
- O sistema deverá validar os campos obrigatórios.

## HU03 — Cadastro de Equipamentos
**Como** atendente,  
**quero** cadastrar equipamentos dos clientes,  
**para** registrar os produtos que precisam de manutenção.

**Critérios de aceitação:**
- O cadastro deverá conter tipo, marca, modelo e descrição do equipamento.
- O equipamento deverá estar associado a um cliente.

## HU04 — Abertura de Ordem de Serviço
**Como** atendente,  
**quero** abrir uma ordem de serviço,  
**para** registrar um novo atendimento.

**Critérios de aceitação:**
- A ordem deverá possuir número de identificação.
- Deverá conter cliente, equipamento e descrição do problema.
- O sistema deverá registrar a data de abertura.

## HU05 — Atualização de Status
**Como** técnico,  
**quero** atualizar o status de uma ordem de serviço,  
**para** informar o andamento do atendimento.

**Critérios de aceitação:**
- O técnico deverá conseguir alterar o status.
- Os status poderão ser: Aberta, Em andamento, Aguardando peças e Concluída.

## HU06 — Relatórios
**Como** administrador,  
**quero** visualizar relatórios das ordens de serviço,  
**para** acompanhar os atendimentos realizados pela empresa.

**Critérios de aceitação:**
- O sistema deverá apresentar a quantidade de ordens de serviço.
- Deverá permitir consultar ordens por status.
- As informações deverão ser apresentadas de forma organizada.