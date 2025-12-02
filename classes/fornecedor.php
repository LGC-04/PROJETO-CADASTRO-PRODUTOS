<?php
class Fornecedor {
    public $id;
    public $nome;
    public $cidade;
    public $endereco;

    public function __construct($id, $nome, $cidade, $endereco) {
        $this->id = $id;
        $this->nome = $nome;
        $this->cidade = $cidade;
        $this->endereco = $endereco;
    }

    public static function cadastrarFornecedor($pdo, $nome, $cidade, $endereco) {
        $checkStmt = $pdo->prepare("SELECT * FROM fornecedores WHERE nome = :nome");
        $checkStmt->bindParam(':nome', $nome);
        $checkStmt->execute();
        $fornecedor = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($fornecedor) {
            $mensagem = "Fornecedor já existe!";
            echo '<script>avisoErro("' . $mensagem . '")</script>';
            exit;
        } else {
            $insertStmt = $pdo->prepare("INSERT INTO fornecedores (nome, cidade, endereco) VALUES (:nome, :cidade, :endereco)");
            $insertStmt->bindParam(':nome', $nome);
            $insertStmt->bindParam(':cidade', $cidade);
            $insertStmt->bindParam(':endereco', $endereco);

            if (!$insertStmt->execute()) {
                $erro = $insertStmt->errorInfo();
                $mensagem = "Erro ao cadastrar fornecedor: " . $erro[2];
                echo '<script>avisoErro("' . $mensagem . '")</script>';
                exit;
            }
        }
    }

    public static function atualizarFornecedor($pdo, $fornecedor_id, $nome, $cidade, $endereco) {
        $checkStmt = $pdo->prepare("SELECT * FROM fornecedores WHERE nome = :nome AND id != :id");
        $checkStmt->bindParam(':nome', $nome);
        $checkStmt->bindParam(':id', $fornecedor_id);
        $checkStmt->execute();
        $fornecedorExistente = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($fornecedorExistente) {
            $mensagem = "Fornecedor já existe!";
            echo '<script>avisoErro("' . $mensagem . '")</script>';
            exit;
        } else {
            $updateStmt = $pdo->prepare("UPDATE fornecedores SET nome = :nome, cidade = :cidade, endereco = :endereco WHERE id = :id");
            $updateStmt->bindParam(':id', $fornecedor_id);
            $updateStmt->bindParam(':nome', $nome);
            $updateStmt->bindParam(':cidade', $cidade);
            $updateStmt->bindParam(':endereco', $endereco);

            if (!$updateStmt->execute()) {
                $erro = $updateStmt->errorInfo();
                $mensagem = "Erro ao atualizar fornecedor: " . $erro[2];
                echo '<script>avisoErro("' . $mensagem . '")</script>';
                exit;
            }
        }
    }
}

?>