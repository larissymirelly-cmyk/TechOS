
<?php

require_once __DIR__ . '/../models/Cliente.php';

class ClienteController
{
    public function criar($nome, $email, $telefone, $cpf)
    {
        if (
            empty($nome) ||
            empty($email) ||
            empty($telefone) ||
            empty($cpf)
        ) {
            return [
                "sucesso" => false,
                "mensagem" => "Preencha todos os campos."
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                "sucesso" => false,
                "mensagem" => "E-mail inválido."
            ];
        }

        $cliente = new Cliente(
            $nome,
            $email,
            $telefone,
            $cpf
        );

        return [
            "sucesso" => true,
            "mensagem" => "Cliente criado com sucesso.",
            "cliente" => $cliente
        ];
    }
}
