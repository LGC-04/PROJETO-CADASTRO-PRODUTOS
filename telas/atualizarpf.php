<!DOCTYPE html>
<html lang="en">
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
        
        $stmt = $pdo->prepare("SELECT id, nome FROM fornecedores");
        $stmt->execute();
        $fornecedores = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $pdo->prepare("SELECT id, nome FROM produtos");
        $stmt->execute();
        $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        include '../telas/popup.html';
        if (isset($_SESSION['mensagem'])) {
            echo '<script>aviso("' . $_SESSION['mensagem'] . '");</script>';
            unset($_SESSION['mensagem']);}
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="../style/style.css">
    <title>Cadastro</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">

</head>
<body>
<div class="d-flex flex-column vh-100">
        <div id="menu-container"></div>

            <div class="d-flex flex-column">
                <h5 style="margin-top: 2%; margin-left: 3%; margin-bottom: 0%;">ENTRE COM AS INFORMAÇÕES:</h5>
                <select class="form-select" style="margin-top: 1%; margin-left: 3%; width: 30%;" id="selectOpcoes">
                    <option hidden style="color: #787474;">SELECIONE O QUE SERÁ ATUALIZADO</option>
                    <option value="divfornecedor">FORNECEDOR</option>
                    <option value="divproduto">PRODUTO</option>
                </select>
                <div class="d-flex justify-content-center">
                    <!-- div fornecedor -->
                    <div id="divfornecedor" class="div-pf">
                        <form class="form" action="../php/operations.php?q=atualizarf" method="POST" style="width: 100%;">
                            <div class="d-flex flex-row align-items-center gap-3" style="margin-top: 4%; margin-left: 2%; margin-right: 2%;">
                            <select class="form-select" style="height: 6vh; width: 100%;" name="fornecedor_id" id="selectFornecedor">
                                <option hidden style="color: #787474;">SELECIONE O FORNECEDOR A SER ALTERADO</option>
                                <?php foreach ($fornecedores as $fornecedor): ?>
                                    <option value="<?php echo $fornecedor['id']; ?>">
                                        <?php echo htmlspecialchars($fornecedor['nome']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>>
                            </div>
                            <div class="d-flex flex-row align-items-center gap-3" style="margin-top: 2%; margin-left: 2%; margin-right: 2%;">
                                    <h3>NOME:</h3>
                                    <label class="lable lable-input" style="background-color: #FFFFFF; height: 6vh; width: 100%;">
                                        <input type="text" name="nomef" required style="background-color: #FFFFFF; height: auto;">
                                    </label>
                                </div>
                                <div class="d-flex flex-row align-items-center gap-3" style="margin-top: 2%; margin-left: 2%; margin-right: 2%;">
                                    <h3>CIDADE:</h3>
                                    <label class="lable lable-input" style="background-color: #FFFFFF; height: 6vh; width: 100%;">
                                        <input type="text" name="cidade" required style="background-color: #FFFFFF; height: auto;">
                                    </label>
                                </div>
                                <div class="d-flex flex-row align-items-center gap-3" style="margin-top: 2%; margin-left: 2%; margin-right: 2%;">
                                    <h3>ENDEREÇO:</h3>
                                    <label class="lable lable-input" style="background-color: #FFFFFF; height: 6vh; width: 100%;">
                                        <input type="text" name="endereco" required style="background-color: #FFFFFF; height: auto;">
                                    </label>
                                </div>
                                <div class="d-flex flex-row align-items-center justify-content-between" style="margin-top: 2%; margin-left: 2%; margin-right: 2%;">
                                    <button type="button" class="button btn-v" onclick="location.href='../telas/atualizarpf.php'">CANCELAR</button>
                                    <button type="submit" class="button btn-b">atualizar</button>
                                </div>
                            </form> 
                        </div>
                       
                        
                    <!-- div produto -->
                    <div id="divproduto" class="div-pf" style="height: auto; margin-bottom: 1%;">
                        <form class="form" action="../php/operations.php?q=atualizarp" method="POST" style="width: 100%;">    
                            <div class="d-flex flex-row align-items-center gap-3" style="margin-top: 4%; margin-left: 2%; margin-right: 2%;">
                                <select class="form-select" style="height: 6vh; width: 100%;" name="produto_id" id="selectProduto">
                                    <option hidden style="color: #787474;">SELECIONE O PRODUTO A SER ALTERADO</option>
                                    <?php foreach ($produtos as $produto): ?>
                                        <option value="<?php echo $produto['id']; ?>">
                                            <?php echo htmlspecialchars($produto['nome']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="d-flex flex-row align-items-center gap-3" style="margin-top: 2%; margin-left: 2%; margin-right: 2%;">
                                <h3>NOME:</h3>
                                <label class="lable lable-input" style="background-color: #FFFFFF; height: 6vh; width: 100%;">
                                    <input type="text" name="nomep"  required style="background-color: #FFFFFF; height: auto;">
                                </label>
                            </div>
                            <div class="d-flex flex-row align-items-center gap-3" style="margin-top: 2%; margin-left: 2%; margin-right: 2%;">
                                <h3>VALOR:</h3>
                                <label class="lable lable-input" style="background-color: #FFFFFF; height: 6vh; width: 100%;">
                                    <input type="text" id="valorInput" name="valor" required style="background-color: #FFFFFF; height: auto;" oninput="formatValorInput()">
                                </label>
                            </div>
                            <div class="d-flex flex-row align-items-center gap-3" style="margin-top: 2%; margin-left: 2%; margin-right: 2%; height: auto;">
                                <h3>RESUMO:</h3>
                                <label class="lable lable-input" style="background-color: #FFFFFF; height: 6vh; width: 100%;">
                                    <input type="text" name="resumo" required style="background-color: #FFFFFF; height: auto;">
                                </label>
                            </div>
                            <div class="d-flex flex-row align-items-center gap-3" style="margin-top: 2%; margin-left: 2%; margin-right: 2%;">
                                <h3>FORNECEDOR:</h3>
                                <select class="form-select" style="height: 6vh; width: 100%;" name="fornecedor_id">
                                    <option hidden style="color: #787474;">SELECIONE O FORNECEDOR</option>
                                    <?php foreach ($fornecedores as $fornecedor): ?>
                                        <option value="<?php echo $fornecedor['id']; ?>">
                                            <?php echo htmlspecialchars($fornecedor['nome']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="d-flex flex-row align-items-center justify-content-between" style="margin-top: 2%; margin-left: 2%; margin-right: 2%; margin-bottom: 2%;">
                                <button type="button" class="button btn-v" onclick="location.href='../telas/atualizarpf.php'">CANCELAR</button>
                                <button type="submit" class="button btn-b">atualizar</button>
                            </div>
                        </form>
                    </div> 
                </div>
                
            </div>

    </div>

    <?php include 'popup.html'; ?>

    <script>
        $(document).ready(function(){
            $("#menu-container").load("../telas/menu.php");
        });
        var page = "ATUALIZAR PRODUTO/FORNECEDOR";


        localStorage.setItem("page", page);

        $(document).ready(function() {
            $('#divfornecedor, #divproduto').hide();

            $('#selectOpcoes').on('change', function() {
                $('#divfornecedor, #divproduto').hide();

                const valorSelecionado = $(this).val();
                if (valorSelecionado) {
                    $('#' + valorSelecionado).show();
                }
            });
        });
        ;
        function formatValorInput() {
            const input = document.getElementById("valorInput");
            let value = input.value.replace(',', '.').replace(/\D/g, '');
            value = value.slice(0, 10); 
            value = parseInt(value, 10).toString();
            const inteiro = value.slice(0, -2) || '0'; 
            const decimais = value.slice(-2).padStart(2, '0'); 
            input.value = 'R$' + inteiro + ',' + decimais; 
        }

        $(document).ready(function () {
            $('#selectFornecedor').on('change', function () {
                const fornecedorId = $(this).val(); 
                
                if (fornecedorId) {
                    $.ajax({
                        url: '../php/operations.php',
                        method: 'GET', 
                        data: { q: 'get_fornecedor', id: fornecedorId }, 
                        dataType: 'json', 
                        success: function (response) {
                            if (response.success) {
                                
                                $('input[name="nomef"]').val(response.data.nome);
                                $('input[name="cidade"]').val(response.data.cidade);
                                $('input[name="endereco"]').val(response.data.endereco);
                            } else {
                                alert(response.message || 'Erro ao buscar informações do fornecedor.');
                            }
                        },
                        error: function () {
                            alert('Erro ao conectar com o servidor.');
                        }
                    });
                } else {
                    $('input[name="nomef"]').val('');
                    $('input[name="cidade"]').val('');
                    $('input[name="endereco"]').val('');
                }
            });
        });

        $(document).ready(function () {
            $('#selectProduto').on('change', function () {
                const produtoId = $(this).val(); 

                if (produtoId) { 
                    $.ajax({
                        url: '../php/operations.php', 
                        method: 'GET', 
                        data: { q: 'get_produto', id: produtoId }, 
                        dataType: 'json', 
                        success: function (response) {
                            if (response.success) {
                                $('input[name="nomep"]').val(response.data.nome); 
                                $('#valorInput').val(response.data.preco); 
                                formatValorInput(); 
                                $('input[name="resumo"]').val(response.data.resumo); 
                                $('select[name="fornecedor_id"]').val(response.data.fornecedor_id); 
                            } else {
                                alert(response.message || 'Erro ao buscar informações do produto.');
                            }
                        },
                        error: function () {
                            alert('Erro ao conectar com o servidor.');
                        }
                    });
                } else {
                    $('input[name="nomep"]').val('');
                    $('#valorInput').val('');
                    $('input[name="resumo"]').val('');
                    $('select[name="fornecedor_id"]').val('');
                }
            });
        });
        
    </script>
</body>
</html>