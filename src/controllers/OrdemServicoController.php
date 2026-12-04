
<?php

require_once __DIR__ . '/../models/OrdemServico.php';

class OrdemServicoController
{
    public function criar($clienteId, $equipamentoId, $descricao)
    {
        if (
            empty($clienteId) ||
            empty($equipamentoId) ||
            empty(trim($descricao))
        ) {
            return [
                "sucesso" => false,
                "mensagem" => "Preencha todos os campos."
            ];
        }

        $ordemServico = new OrdemServico(
            $clienteId,
            $equipamentoId,
            $descricao
        );

        return [
            "sucesso" => true,
            "mensagem" => "Ordem de serviço criada com sucesso.",
            "ordemServico" => $ordemServico
        ];
    }

    public function atualizarStatus($ordemServico, $novoStatus)
    {
        $statusPermitidos = [
            "Aberta",
            "Em andamento",
            "Concluída",
            "Cancelada"
        ];

        if (!in_array($novoStatus, $statusPermitidos, true)) {
            return [
                "sucesso" => false,
                "mensagem" => "Status inválido."
            ];
        }

        $ordemServico->setStatus($novoStatus);

        return [
            "sucesso" => true,
            "mensagem" => "Status atualizado com sucesso."
        ];
    }
}
