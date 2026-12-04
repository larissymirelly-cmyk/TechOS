
<?php

require_once __DIR__ . '/../models/Usuario.php';

class AutenticacaoController
{
    public function autenticar($email, $senha, $usuarios)
    {
        if (empty($email) || empty($senha)) {
            return [
                "sucesso" => false,
                "mensagem" => "Informe o e-mail e a senha."
            ];
        }

        foreach ($usuarios as $usuario) {
            if (
                $usuario->getEmail() === $email &&
                $usuario->verificarSenha($senha)
            ) {
                return [
                    "sucesso" => true,
                    "mensagem" => "Login realizado com sucesso.",
                    "usuario" => $usuario
                ];
            }
        }

        return [
            "sucesso" => false,
            "mensagem" => "E-mail ou senha incorretos."
        ];
    }
}
