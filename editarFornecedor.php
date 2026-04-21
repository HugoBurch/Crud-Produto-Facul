<?php
    SESSION_START();
    require_once 'header.php';
    include_once 'sanitizar.php';
    $dados = sanitizar($_GET); //Sanitização
    $idfornecedor = $dados['id'];

    if(!is_numeric($idfornecedor)){ //Validação
        die("Id do fornecedor não é numérico!");
    }
    
    $dsn = "mysql:host=localhost;dbname=crudproduto;"; 
    $dbuser = 'root';
    $dbpass = '';
     
    try{
        $conn = new PDO($dsn, $dbuser, $dbpass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql = "SELECT * FROM fornecedores WHERE id = '{$idfornecedor}'";
        $result = $conn->query($sql);
        if($result->rowCount() != 1){
            die("Fornecedor não encontrado!");
        }
        $fornecedor = $result->fetch(PDO::FETCH_ASSOC);
        $conn = null; //Fecha a conexão
        $_SESSION['form'] = $fornecedor;
        
    }
    catch(PDOException $e){
        die("Erro ao conectar com o Banco: " . $e->getMessage());
    }
    header("Location:editarFornecedorForm.php");
    