<?php
class Produto {
    public $id;
    public $nome;
    public $preco;
    public $resumo;
    public $fornecedor_id;

    public function __construct($id, $nome, $preco, $resumo, $fornecedor_id) {
        $this->id = $id;
        $this->nome = $nome;
        $this->preco = $preco;
        $this->resumo = $resumo;
        $this->fornecedor_id = $fornecedor_id;
    }

    public static function cadastrarProduto($pdo, $nome, $preco, $resumo, $fornecedor_id) {
        $checkStmt = $pdo->prepare("SELECT * FROM produtos WHERE nome = :nome");
        $checkStmt->bindParam(':nome', $nome);
        $checkStmt->execute();
        $produto = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($produto) {
            $mensagem = "Produto já existe!";
            echo '<script>avisoErro("' . $mensagem . '")</script>';
            exit;
        } else {
            $insertStmt = $pdo->prepare("INSERT INTO produtos (nome, preco, resumo, fornecedor_id) VALUES (:nome, :preco, :resumo, :fornecedor_id)");
            $insertStmt->bindParam(':nome', $nome);
            $insertStmt->bindParam(':preco', $preco);
            $insertStmt->bindParam(':resumo', $resumo);
            $insertStmt->bindParam(':fornecedor_id', $fornecedor_id);

            if (!$insertStmt->execute()) {
                $erro = $insertStmt->errorInfo();
                $mensagem = "Erro ao cadastrar produto: " . $erro[2];
                echo '<script>avisoErro("' . $mensagem . '")</script>';
                exit;
            }
        }
    }

    public static function atualizarProduto($pdo, $produto_id, $nome, $preco, $resumo, $fornecedor_id) {
        $checkStmt = $pdo->prepare("SELECT * FROM produtos WHERE nome = :nome AND id != :id");
        $checkStmt->bindParam(':nome', $nome);
        $checkStmt->bindParam(':id', $produto_id);
        $checkStmt->execute();
        $produtoExistente = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($produtoExistente) {
            $mensagem = "Erro: Produto já existe!";
            echo '<script>avisoErro("' . $mensagem . '")</script>';
            exit;
        } else {
            $updateStmt = $pdo->prepare("UPDATE produtos SET nome = :nome, preco = :preco, resumo = :resumo, fornecedor_id = :fornecedor_id WHERE id = :id");
            $updateStmt->bindParam(':id', $produto_id);
            $updateStmt->bindParam(':nome', $nome);
            $updateStmt->bindParam(':preco', $preco);
            $updateStmt->bindParam(':resumo', $resumo);
            $updateStmt->bindParam(':fornecedor_id', $fornecedor_id);

            if (!$updateStmt->execute()) {
                $erro = $updateStmt->errorInfo();
                $mensagem = "Erro ao atualizar produto: " . $erro[2];
                echo '<script>avisoErro("' . $mensagem . '")</script>';
                exit;
            }
        }
    }
}

        
?>