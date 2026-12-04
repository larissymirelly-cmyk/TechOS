
<?php

require_once __DIR__ . '/../src/models/Cliente.php';
require_once __DIR__ . '/../src/models/Equipamento.php';
require_once __DIR__ . '/../src/models/OrdemServico.php';
require_once __DIR__ . '/../src/models/Usuario.php';

echo "===== TESTE DO TECHOS =====\n\n";

// Testando Cliente
$cliente = new Cliente(
    "João Silva",
    "joao@email.com",
    "81999999999",
    "12345678900"
);

echo "Cliente: " . $cliente->getNome() . "\n";

// Testando Equipamento
$equipamento = new Equipamento(
    1,
    "Notebook",
    "Dell",
    "Inspiron",
    "ABC123"
);

echo "Equipamento: " . $equipamento->getNome() . "\n";

// Testando Ordem de Serviço
$ordem = new OrdemServico(
    1,
    1,
    "Notebook não liga"
);

echo "Descrição: " . $ordem->getDescricao() . "\n";
echo "Status: " . $ordem->getStatus() . "\n";

// Testando Usuário
$usuario = new Usuario(
    "Administrador",
    "admin@techos.com",
    "123456"
);

echo "Usuário: " . $usuario->getNome() . "\n";

echo "\n===== TESTES FINALIZADOS =====\n";
