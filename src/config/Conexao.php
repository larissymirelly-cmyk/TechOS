
<?php

class Conexao
{
    private static $conexao = null;

    public static function conectar()
    {
        if (self::$conexao === null) {

            $host = "localhost";
            $banco = "techos";
            $usuario = "root";
            $senha = "";

            try {
                self::$conexao = new PDO(
                    "mysql:host=$host;dbname=$banco;charset=utf8mb4",
                    $usuario,
                    $senha
                );

                self::$conexao->setAttribute(
                    PDO::ATTR_ERRMODE,
                    PDO::ERRMODE_EXCEPTION
                );

                self::$conexao->setAttribute(
                    PDO::ATTR_DEFAULT_FETCH_MODE,
                    PDO::FETCH_ASSOC
                );

            } catch (PDOException $e) {
                die("Erro ao conectar ao banco de dados.");
            }
        }

        return self::$conexao;
    }
}
