
<?php

class Equipamento
{
    private $id;
    private $clienteId;
    private $nome;
    private $marca;
    private $modelo;
    private $numeroSerie;

    public function __construct($clienteId, $nome, $marca, $modelo, $numeroSerie)
    {
        $this->clienteId = $clienteId;
        $this->nome = $nome;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->numeroSerie = $numeroSerie;
    }

    // Getters
    public function getClienteId()
    {
        return $this->clienteId;
    }

    public function getNome()
    {
        return $this->nome;
    }

    public function getMarca()
    {
        return $this->marca;
    }

    public function getModelo()
    {
        return $this->modelo;
    }

    public function getNumeroSerie()
    {
        return $this->numeroSerie;
    }

    // Setters
    public function setClienteId($clienteId)
    {
        $this->clienteId = $clienteId;
    }

    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function setMarca($marca)
    {
        $this->marca = $marca;
    }

    public function setModelo($modelo)
    {
        $this->modelo = $modelo;
    }

    public function setNumeroSerie($numeroSerie)
    {
        $this->numeroSerie = $numeroSerie;
    }
}
