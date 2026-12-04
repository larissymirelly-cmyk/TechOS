
<?php

require_once __DIR__ . '/../config/Conexao.php';

class RelatorioController
{
    public function listarOrdens()
    {
        try {
            $conexao = Conexao::conectar();

            $sql = "SELECT * FROM ordens_servico ORDER BY data_abertura DESC";

            $consulta = $conexao->prepare($sql);
            $consulta->execute();

            return [
                "sucesso" => true,
                "dados" => $consulta->fetchAll(PDO::FETCH_ASSOC)
            ];

        } catch (PDOException $e) {
            return [
                "sucesso" => false,
                "mensagem" => "Não foi possível gerar o relatório."
            ];
        }
    }
}
