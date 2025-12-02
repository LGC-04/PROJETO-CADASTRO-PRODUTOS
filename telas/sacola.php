<head>
    <?php
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ((!isset($_SESSION['login']) || !isset($_SESSION['senha'])) || empty($_SESSION['login']) || empty($_SESSION['senha'])) {
            unset($_SESSION['login']);
            unset($_SESSION['senha']);
            header('Location: ../telas/home.php');
        }

        $logado = $_SESSION['login'];

        require_once("../php/PDO.php");
        $pdo = new usePDO();
        $pdo = $pdo->getInstance();

        $usuarioLogado = $_SESSION['login'];
        $stmt = $pdo->prepare("SELECT id FROM cadastro WHERE usuario = :usuario");
        $stmt->bindParam(':usuario', $usuarioLogado);
        $stmt->execute();
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            echo "Usuário não encontrado!";
            exit;
        }

        $cadastro_id = $usuario['id'];

        $stmt = $pdo->prepare("
            SELECT produtos.id, produtos.nome, produtos.preco, produtos.resumo
            FROM produtos
            INNER JOIN cesta ON produtos.id = cesta.produto_id
            WHERE cesta.cadastro_id = :cadastro_id
        ");
        $stmt->bindParam(':cadastro_id', $cadastro_id);
        $stmt->execute();
        $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $quantidadeProdutos = count($produtos);
        $valorTotal = array_sum(array_column($produtos, 'preco'));
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Produtos</title>
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        .container {
            margin-top: 0 !important; 
        }
        
    </style>
<body>
    <div class="d-flex flex-column vh-100">
        <div id="menu-container"></div>

        
        <div class="container mt-5" style="padding-bottom: 5%;">
            <h1 class="text-center mb-4">Lista de Produtos</h1>
            <?php foreach ($produtos as $produto): ?>
                <div class="produto-item">
                    <div>
                        <div class="produto-nome"><?php echo htmlspecialchars($produto['nome']); ?></div>
                        <div class="produto-resumo">Resumo: <?php echo htmlspecialchars($produto['resumo']); ?></div>
                        <div class="produto-preco">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="footer-bar">
            <div class="d-flex align-items-center gap-2">
                <div class="info align-items-center">
                    <span>Quantidade</span>
                    <span>Produtos</span>
                </div>
                <div class="quantidade">: <?php echo $quantidadeProdutos; ?></div>
            </div>
            
            <div class="total">
                <span>Valor Total: R$ <?php echo number_format($valorTotal, 2, ',', '.'); ?></span>
            </div>
        </div>
    </div>
    <?php include 'popup.html'; ?>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function(){
            $("#menu-container").load("../telas/menu.php");
        });
        var page = "CESTA";

        
        localStorage.setItem("page", page);
    </script>
</body>
</html>