<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Barra de Menu</title>
</head>

<body>
    <div class="menu-bar">
        <button class="button-menu left-button" onclick="location.href='../telas/pagina-inicial.php'">
            <i class="bi bi-house"></i>
            <div class="text">
                <span>Mercado</span>
            </div>
        </button>

        <h1 id="titulo" class="title title-b]" style="position: absolute; left: 50%; transform: translateX(-50%); margin: 0; font-size: 5vh;"></h1>
        
        <button class="right-button" onclick="location.href='../telas/sacola.php'">
            <i class="bi bi-bag"></i>
        </button>
    </div>
    <?php include 'popup.html'; ?>

    <script>
        var page = localStorage.getItem("page");
        document.getElementById("titulo").innerText = page;
        
    </script>
</body>
</html>