
<?php

class OrdemServico
{
    private $id;
    private $clienteId;
    private $equipamentoId;
    private $descricao;
    private $status;
    private $dataAbertura;
    private $dataFechamento;

    public function __construct($clienteId, $equipamentoId, $descricao)
    {
        $this->clienteId = $clienteId;
        $this->equipamentoId = $equipamentoId;
        $this->descricao = $descricao;
        $this->status = "Aberta";
        $this->dataAbertura = date("Y-m-d H:i:s");
        $this->dataFechamento = null;
    }

    // Getters
    public function getClienteId()
    {
        return $this->clienteId;
    }

    public function getEquipamentoId()
    {
        return $this->equipamentoId;
    }

    public function getDescricao()
    {
        return $this->descricao;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getDataAbertura()
    {
        return $this->dataAbertura;
    }

    public function getDataFechamento()
    {
        return $this->dataFechamento;
    }

    // Setters
    public function setDescricao($descricao)
    {
        $this->descricao = $descricao;
    }

    public function setStatus($status)
    {
        $this->status = $status;

        if ($status === "Concluída") {
            $this->dataFechamento = date("Y-m-d H:i:s");
        }
    }
}
