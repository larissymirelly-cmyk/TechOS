
<?php

require_once __DIR__ . '/../models/Equipamento.php';

class EquipamentoController
{
    public function criar($clienteId, $nome, $marca, $modelo, $numeroSerie)
    {
        if (
            empty($clienteId) ||
            empty($nome) ||
            empty($marca) ||
            empty($modelo) ||
            empty($numeroSerie)
        ) {
            return [
                "sucesso" => false,
                "mensagem" => "Preencha todos os campos."
            ];
        }

        $equipamento = new Equipamento(
            $clienteId,
            $nome,
            $marca,
            $modelo,
            $numeroSerie
        );

        return [
            "sucesso" => true,
            "mensagem" => "Equipamento criado com sucesso.",
            "equipamento" => $equipamento
        ];
    }
}
