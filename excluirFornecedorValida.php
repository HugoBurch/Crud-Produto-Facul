<?php
    session_start();
    include_once 'sanitizar.php';
    $dados = sanitizar($_GET); //Sanitização
    $idfornecedor = $dados['id'];
    if(!is_numeric($idfornecedor)){ //Validação
        die("Id do fornecedor não é numérico!");
    }
    $_SESSION['form'] = $dados;
    header("Location:excluirFornecedorConfirma.php");