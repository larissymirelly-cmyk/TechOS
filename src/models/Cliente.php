
<?php

class Cliente
{
    // Atributos privados
    private $id;
    private $nome;
    private $email;
    private $telefone;
    private $cpf;

    // Construtor
    public function __construct($nome, $email, $telefone, $cpf)
    {
        $this->nome = $nome;
        $this->email = $email;
        $this->telefone = $telefone;
        $this->cpf = $cpf;
    }

    // Métodos getters
    public function getNome()
    {
        return $this->nome;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getTelefone()
    {
        return $this->telefone;
    }

    public function getCpf()
    {
        return $this->cpf;
    }

    // Métodos setters
    public function setNome($nome)
    {
        $this->nome = $nome;
    }

    public function setEmail($email)
    {
        $this->email = $email;
    }

    public function setTelefone($telefone)
    {
        $this->telefone = $telefone;
    }

    public function setCpf($cpf)
    {
        $this->cpf = $cpf;
    }
}
