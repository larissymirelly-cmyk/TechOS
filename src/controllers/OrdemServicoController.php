
<?php

require_once __DIR__ . '/../models/OrdemServico.php';

class OrdemServicoController
{
    public function criar($clienteId, $equipamentoId, $descricao)
    {
        if (
            empty($clienteId) ||
            empty($equipamentoId) ||
            empty($descricao)
        ) {
            return [
                "sucesso" => false,
                "mensagem" => "Preencha todos os campos."
            ];
        }

        $ordem = new OrdemServico(
            $clienteId,
            $equipamentoId,
            $descricao
        );

        return [
            "sucesso" => true,
            "mensagem" => "Ordem de serviço criada com sucesso.",
            "ordem" => $ordem
        ];
    }
}
