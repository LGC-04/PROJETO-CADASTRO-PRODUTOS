<head>
    <?php
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ((!isset($_SESSION['login']) || !isset($_SESSION['senha'])) || empty($_SESSION['login']) || empty($_SESSION['senha'])) {
            unset($_SESSION['login']);
            unset($_SESSION['senha']);
            header('Location: ../telas/home.php');
            exit; 
        }

        $logado = $_SESSION['login'];

        require_once("../php/PDO.php");
        $pdo = new usePDO();
        $pdo = $pdo->getInstance();

        $stmt = $pdo->prepare("SELECT id, nome, preco, resumo FROM produtos");
        $stmt->execute();
        $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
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

        <div class="container mt-5">
            
            <h1 class="text-center mb-4">Lista de Produtos</h1>
            <form method="POST" action="../php/operations.php?q=adicionar_cesta">
                <?php foreach ($produtos as $produto): ?>
                    <div class="produto-item">
                        <div class="produto-checkbox">
                            <input type="checkbox" name="produtos[]" value="<?php echo htmlspecialchars($produto['id']); ?>" style="height: 4vh; width: 4vh;">
                        </div>
                        <div>
                            <div class="produto-nome"><?php echo htmlspecialchars($produto['nome']); ?></div>
                            <div class="produto-resumo">Resumo: <?php echo htmlspecialchars($produto['resumo']); ?></div>
                            <div class="produto-preco">R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <div class="text-center mt-4">
                    <button type="submit" class="button btn-v btn-float">Comprar</button>
                </div>
            </form>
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
        var page = "COMPRAR";

        
        localStorage.setItem("page", page);
    </script>
</body>
</html>