<?php
    include_once 'sanitizar.php';
    session_start();
    $dadosform = sanitizar($_POST);
    $nome = $dadosform['nome'];
    $site = $dadosform['site'];
    $uf = $dadosform['uf'];
    $email = $dadosform['email'];

    $errovalidacao = false;
    $msgerro = '';
    //Validação de input
    if(empty($nome) || empty($site)){
        $errovalidacao = true;
        $msgerro .= '<li>Preencha todos os campos!</li>';
    }

    if (!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $errovalidacao = true;
        $msgerro .= '<li>Digite um Email válido.</li>';
    }
    if ($uf == 'Escolhe o estado'){
        $errovalidacao = true;
        $msgerro .= '<li>Selecione um estado!</li>';
    }

    if($errovalidacao){
        $_SESSION['form'] = $_POST;
        $_SESSION['erroValida'] = true;
        $_SESSION['msgerro'] = $msgerro;
        header("Location:cadastrarFornecedor.php");
        die();
    }

    $dsn = "mysql:host=localhost;dbname=crudproduto;"; 
    $dbuser = 'root';
    $dbpass ='';
    

    try {
        $conn = new PDO($dsn,$dbuser,$dbpass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $conn->prepare("INSERT INTO fornecedores (nome, site, uf, email) VALUES (:nome, :site, :uf, :email)");
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':site', $site);
        $stmt->bindParam(':uf', $uf);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $_SESSION['msg'] = '<div class="alert alert-success" role="alert">Fornecedor Cadastrado com Sucesso.</div>';
        if ($stmt->rowCount()==1){ //Inseriu com Sucesso
        $_SESSION['msg'] = '<div class="alert alert-success" role="alert">Novo Fornecedor Cadastrado com Sucesso.</div>';
             
        }else{
        $_SESSION['form']=$_POST;
        $_SESSION['erroValida']=true;
        $_SESSION['msgerro'] = '<li>Erro ao Cadastrar novo Fornecedor.</li>';
        $_SESSION['Modal']="ModalNovoFornecedor";
        
      }  
        
    } catch(PDOException $e) {
        $_SESSION['form']=$_POST;
        $_SESSION['erroValida']=true;
        $_SESSION['Modal']="ModalNovoFornecedor";
        
        $_SESSION['msg'] = '<div class="alert alert-danger" role="alert">Erro ao cadastrar Fornecedor no Banco!</div>';
    }
    header("Location:cadastrarFornecedor.php");   

    
