<?php
session_start();
require_once ("PDO.php");


$pdo = new usePDO();
$pdo->createDB();
$pdo->createTable();
$pdo = $pdo->getInstance();


$q = $_REQUEST["q"]; 

require_once ("../classes/fornecedor.php");
require_once ("../classes/produto.php");


switch ($q) {
    
    case "cadastrar":
        $nome = $_REQUEST["nome"];
        $senha = $_REQUEST["senha"];
        $senha_hash = hash('sha256', $senha);
        $confirmar = $_REQUEST["confirmar"];
        $stmt = $pdo->prepare("SELECT * FROM cadastro WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $nome);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            include '../telas/cadastro.php';
            $mensagem = "Erro: Nome de usuário já existe!";
            echo '<script>avisoErro("'.$mensagem.'")</script>';
        } else {
            if ($senha != $confirmar) {
                
                include '../telas/cadastro.php';
                $mensagem = "Senhas diferentes!";
                echo '<script>avisoErro("'.$mensagem.'")</script>';
            } else {
                $stmt = $pdo->prepare("INSERT INTO cadastro (usuario, senha) VALUES (:usuario, :senha)");
                $stmt->bindParam(':usuario', $nome);
                $stmt->bindParam(':senha', $senha_hash);
                if ($stmt->execute()) {
                    include '../telas/cadastro.php';
                    $mensagem = "Cadastrado com sucesso!";
                    echo '<script>aviso("'.$mensagem.'")</script>';
                } else {
                    include '../telas/cadastro.php';
                    $mensagem = "Erro ao cadastrar!";
                    echo '<script>avisoErro("'.$mensagem.'")</script>';
                }
            }
        }
        break;

    case "conectar":
        $nome = $_REQUEST["nome"];
        $senha = $_REQUEST["senha"];
        $senha_hash = hash('sha256', $senha);
        $stmt = $pdo->prepare("SELECT usuario, senha FROM cadastro WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $nome);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            if ($user['senha'] === hash('sha256', $senha)) {
                $_SESSION['login'] = $nome;
                $_SESSION['senha'] = $senha_hash;
                header('Location: ../telas/pagina-inicial.php');
            } else {
                include '../telas/home.php';
                $mensagem = "Senha incorreta!";
                echo '<script>avisoErro("'.$mensagem.'")</script>';
                unset ($_SESSION['login']);
                unset ($_SESSION['senha']);
            }
        } else {
            include '../telas/home.php';
            $mensagem = "Usuário não encontrado!";
            echo '<script>avisoErro("'.$mensagem.'")</script>';
        }
        break;

    case "cadastrarf":
        include'../telas/cadastropf.php';
        $nomef = $_POST['nomef'];
        $cidade = $_POST['cidade'];
        $endereco = $_POST['endereco'];
    
        Fornecedor::cadastrarFornecedor($pdo, $nomef, $cidade, $endereco);
        $_SESSION['mensagem'] = "Fornecedor cadastrado com sucesso!";
        echo '<script>window.location.href = "../telas/cadastropf.php";</script>';
        exit;

        case "cadastrarp":
            include'../telas/cadastropf.php';
            $nomep = $_POST['nomep'];
            $valor = preg_replace('/[^0-9.]/', '', str_replace(',', '.', $_POST["valor"]));
            $resumo = $_POST['resumo'];
            $fornecedor_id = $_POST['fornecedor_id'];
        
            Produto::cadastrarProduto($pdo, $nomep, $valor, $resumo, $fornecedor_id);
            $_SESSION['mensagem'] = "Produto cadastrado com sucesso!";
            echo '<script>window.location.href = "../telas/cadastropf.php";</script>';
            exit;
                    
    case "adicionar_cesta":
        include'../telas/comprar.php';   
        $usuarioLogado = $_SESSION['login'];
        $stmt = $pdo->prepare("SELECT id FROM cadastro WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $usuarioLogado);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
                    
        if (!$usuario) {
            $mensagem = "Usuário não encontrado no banco de dados!";
            echo '<script>avisoErro("'.$mensagem.'")</script>';
            exit;
        }
                    
        $cadastro_id = $usuario['id']; 
                    
        $produtos = isset($_POST['produtos']) ? $_POST['produtos'] : []; 
                    
        if (empty($produtos)) {
            $mensagem = "Nenhum produto foi selecionado!";
            echo '<script>avisoErro("'.$mensagem.'")</script>';
            exit;
        }
                    
        try {
            foreach ($produtos as $produto_id) {
            $checkStmt = $pdo->prepare("SELECT * FROM cesta WHERE cadastro_id = :cadastro_id AND produto_id = :produto_id");
            $checkStmt->bindParam(':cadastro_id', $cadastro_id);
            $checkStmt->bindParam(':produto_id', $produto_id);
            $checkStmt->execute();
                    
            if ($checkStmt->rowCount() === 0) { 
            $insertStmt = $pdo->prepare("INSERT INTO cesta (cadastro_id, produto_id) VALUES (:cadastro_id, :produto_id)");
            $insertStmt->bindParam(':cadastro_id', $cadastro_id);
            $insertStmt->bindParam(':produto_id', $produto_id);
            $insertStmt->execute();
            }
            }
            $mensagem = "Produtos adicionados à cesta com sucesso!";
            echo '<script>aviso("'.$mensagem.'")</script>';
        } catch (PDOException $e) {
            $mensagem = "Erro ao adicionar produtos à cesta: " . $e->getMessage();
            echo '<script>avisoErro("'.$mensagem.'")</script>';
        }
        break;


    case "get_fornecedor":
        if (!isset($_GET['id']) || empty($_GET['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID do fornecedor não fornecido.']);
            exit;
        }
                    
        $fornecedorId = $_GET['id'];
                    
        try {
            $stmt = $pdo->prepare("SELECT nome, cidade, endereco FROM fornecedores WHERE id = :id");
            $stmt->bindParam(':id', $fornecedorId, PDO::PARAM_INT);
            $stmt->execute();
            $fornecedor = $stmt->fetch(PDO::FETCH_ASSOC);
                    
            if ($fornecedor) {
                echo json_encode(['success' => true, 'data' => $fornecedor]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Fornecedor não encontrado.']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erro ao buscar fornecedor: ' . $e->getMessage()]);
            }
        break;

    case "get_produto":
        if (!isset($_GET['id']) || empty($_GET['id'])) {
                echo json_encode(['success' => false, 'message' => 'ID do produto não fornecido.']);
            exit;
        }
                            
        $produtoId = $_GET['id'];
                            
        try {
            $stmt = $pdo->prepare("SELECT nome, preco, resumo, fornecedor_id FROM produtos WHERE id = :id");
            $stmt->bindParam(':id', $produtoId, PDO::PARAM_INT);
            $stmt->execute();
            $produto = $stmt->fetch(PDO::FETCH_ASSOC);
                            
            if ($produto) {
                $produto['preco'] = number_format((float)$produto['preco'], 2, '.', '');
                echo json_encode(['success' => true, 'data' => $produto]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Produto não encontrado.']);
            }
            }
            catch (PDOException $e) {
                echo json_encode(['success' => false, 'message' => 'Erro ao buscar produto: ' . $e->getMessage()]);
            }
            break;


    case "atualizarp":
        include'../telas/atualizarpf.php';
        $produto_id = $_POST['produto_id'];
        $nomep = $_POST['nomep'];
        $valor = preg_replace('/[^0-9.]/', '', str_replace(',', '.', $_POST["valor"]));
        $resumo = $_POST['resumo'];
        $fornecedor_id = $_POST['fornecedor_id'];
                        
        Produto::atualizarProduto($pdo, $produto_id, $nomep, $valor, $resumo, $fornecedor_id);
        $_SESSION['mensagem'] = "Produto atualizado com sucesso!";
        echo '<script>window.location.href = "../telas/atualizarpf.php";</script>';
        exit;


    case "atualizarf":
        include'../telas/atualizarpf.php';
        $fornecedor_id = $_POST['fornecedor_id'];
        $nomef = $_POST['nomef'];
        $cidade = $_POST['cidade'];
        $endereco = $_POST['endereco'];
                            
        Fornecedor::atualizarFornecedor($pdo, $fornecedor_id, $nomef, $cidade, $endereco);
        $_SESSION['mensagem'] = "Fornecedor atualizado com sucesso!";
        echo '<script>window.location.href = "../telas/atualizarpf.php";</script>';
        exit;

                                
            

    default:
        echo "Ação inválida!";
    }

            
?>