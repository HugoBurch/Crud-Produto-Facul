<?php
  session_start();
  include_once 'sanitizar.php';
  
  //Sanitização dos dados do Formulário
  $dadosform = sanitizar($_POST);
  $login = $dadosform['login'];
   
  $errovalidacao = false;
  $msgerro = '';

  //Salvar Alteração
  //Credenciais para conexão com o Banco
  $dsn = "mysql:host=localhost;dbname=crudproduto"; //Data Source Name
  $dbuser = 'root';
  $dbpass = '';
  
  //Conecta com o Banco 
  try{
    $conn = new PDO($dsn,$dbuser,$dbpass); 
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    //Prepared Statements
    $stmt = $conn->prepare('DELETE FROM usuario WHERE login=:login');
    $stmt->bindParam(':login', $login);
    $stmt->execute();
    
    if ($stmt->rowCount()==1){ //Excluiu com Sucesso
      $_SESSION['msg'] = '<div class="alert alert-success" role="alert">Usuário Excluído com Sucesso.</div>';
      header("Location:manutencaoUsuarios.php");
    }else{
      $_SESSION['msg'] = '<div class="alert alert-success" role="alert">Erro ao Excluir Usuário!</div>';
      header("Location:manutencaoUsuarios.php");             
    }
        
  } catch(PDOException $e){
        $_SESSION['msg'] = '<div class="alert alert-success" role="alert">Erro ao Excluir Usuário!'.$e->getMessage().'</div>';
        header("Location:manutencaoUsuarios.php");        
  }
