<?php
    session_start();
    include_once 'sanitizar.php';
    $dados = sanitizar($_POST); //Sanitização
    $idfornecedor = $dados['id'];
    if(!is_numeric($idfornecedor)){ //Validação
        die("Id do fornecedor não é numérico!");
    }
    $_SESSION['form'] = $dados;
    $dsn = "mysql:host=localhost;dbname=crudproduto"; //Data Source Name
    $dbuser = 'root';
    $dbpass = '';

    try{
        $conn = new PDO($dsn, $dbuser, $dbpass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "DELETE FROM fornecedores WHERE id = '{$idfornecedor}'";
        $stmt = $conn->prepare($sql);
        if($stmt->execute()){
            $_SESSION['msg'] = "<div class='alert alert-success'>Fornecedor excluído com sucesso!</div>";
            
        } else {
            $_SESSION['msg'] = "<div class='alert alert-danger'>Erro ao excluir fornecedor.</div>";
            header("Location:listarFornecedores.php");
           
        }

    } catch(PDOException $e) {
        $_SESSION['msg'] = "<div class='alert alert-danger'>Erro: " . $e->getMessage() . "</div>";
    }
    header("Location:listarFornecedores.php");
    die();
