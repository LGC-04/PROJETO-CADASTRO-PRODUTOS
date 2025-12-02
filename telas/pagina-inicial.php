<!DOCTYPE html>
<html lang="en">
<head>
    <?php
        session_start();
        if((!isset ($_SESSION['login']) == true) and (!isset ($_SESSION['senha']) == true))
        {
            unset($_SESSION['login']);
            unset($_SESSION['senha']);
            header('location:../telas/home.php');
        }
        
      $logado = $_SESSION['login'];
    ?>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Inicial</title>
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.1.1.min.js" integrity="sha256-hVVnYaiADRTO2PzUGmuLJr8BLUSjGIZsDYGmIJLv2b8=" crossorigin="anonymous"></script>
</head>
<body>
    <div class="d-flex flex-column vh-100">
        <div id="menu-container"></div>

        <div class="d-flex justify-content-center align-items-center gap-3 flex-grow-1">
            <button type="button" class="button btn-inicio" onclick="location.href='../telas/cadastropf.php'">
                <i class="bi bi-box-seam icon-inicio"></i>
                <h6 class="text-inicio">CADASTRAR</h6>
                <h6 class="text-inicio">FORNECEDOR/PRODUTO</h6>
            </button>        
            <button type="button" class="button btn-inicio" onclick="location.href='../telas/comprar.php'">
                <i class="bi bi-cart icon-inicio"></i>
                <h6 class="text-inicio">COMPRAR</h6>
            </button>    
            <button type="button" class="button btn-inicio" onclick="location.href='../telas/atualizarpf.php'">
                <i class="bi bi-arrow-up-circle icon-inicio"></i>
                <h6 class="text-inicio">ATUALIZAR CADASTRO</h6>
                <h6 class="text-inicio">FORNECEDOR/PRODUTO</h6>
            </button>
            <button type="button" class="button btn-v btn-float" onclick="location.href='../php/logout.php'">sair</button>
        </div>
    </div>
    <?php include 'popup.html'; ?>

    <script>
        $(document).ready(function(){
            $("#menu-container").load("../telas/menu.php");
        });
        var page = "PAGINA INICIAL";

        
        localStorage.setItem("page", page);
    </script>
    

</body>
</html>