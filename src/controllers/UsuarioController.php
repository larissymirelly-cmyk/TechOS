
<?php

require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController
{
    public function criar($nome, $email, $senha, $tipo = "tecnico")
    {
        if (empty($nome) || empty($email) || empty($senha)) {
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

        $usuario = new Usuario($nome, $email, $senha, $tipo);

        return [
            "sucesso" => true,
            "mensagem" => "Usuário criado com sucesso.",
            "usuario" => $usuario
        ];
    }
}
