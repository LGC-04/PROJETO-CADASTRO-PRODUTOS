<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mercado</title>
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
  <body>
        
        <div class="container-fluid">
        <div class="row vh-100">
            <div class="col-md-6 bg-b text-center border-end d-flex flex-column justify-content-center align-items-center">
                <h2 class="title title-v">CADASTRE-SE</h2>
                <form class="form" action="../php/operations.php?q=cadastrar" method="POST">
                    <div class="mb-3">
                        <label class="lable lable-input">
                            <img class="icon" src="../img/user.png">
                            <input type="text" name="nome" placeholder="Nome" required>
                        </label>
                    </div>
                    <div class="mb-3">
                        <label class="lable lable-input">
                            <img class="icon" src="../img/lock.png" alt="Ícone de senha">
                            <input type="password" name="senha" placeholder="Senha" required>
                        </label>
                    </div>
                    <div class="mb-3">
                        <label class="lable lable-input">
                            <img class="icon" src="../img/lock.png" alt="Ícone de senha">
                            <input type="password" name="confirmar" placeholder="Confirmar senha" required>
                        </label>
                    </div>
                    <button type="submit" class="button btn-v">Cadastrar</button>
                </form>
            </div>
            <div class="col-md-6 bg-v text-center d-flex flex-column justify-content-center align-items-center">
                <h2 class="title title-b">MERCADO</h2>
                <p class="txt-b fs-4">Por favor, cadastre-se</p>
                <p class="txt-b fs-4">para continuar utilizando nosso site</p>
                <button class="button btn-b" onclick="location.href='../telas/home.php'">Conecte-se</button>
            </div>
        </div>
    </div>
    <?php include 'popup.html'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>