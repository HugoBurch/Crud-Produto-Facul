<?php
  session_start();
  include_once 'sanitizar.php';
  
  //Sanitização dos dados do Formulário
  $dadosform = sanitizar($_POST);
  $login = $dadosform['login'];
  $nome = $dadosform['nome'];
  $email = $dadosform['email'];
  $permissao = $dadosform['permissao'];
   
  $errovalidacao = false;
  $msgerro = '';
  //E-mail Validação
  if (!filter_var($email,FILTER_VALIDATE_EMAIL)){
    $errovalidacao = true;
    $msgerro .= '<li>Digite um Email válido.</li>';
  }

  //Permissão Validação
  if ($permissao=='Selecione'){
    $errovalidacao = true;  
    $msgerro .= '<li>Selecione uma permissão!</li>';
  }     

  if ($errovalidacao){
    $_SESSION['form']=$_POST;
    $_SESSION['erroValida']=true;
    $_SESSION['msgerro'] = $msgerro;
    $_SESSION['Modal']="ModalEditarUsuario";
    header("Location:manutencaoUsuarios.php");   
    die();
  }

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
    $stmt = $conn->prepare('UPDATE usuario SET nome=:nome, email=:email, permissao=:permissao WHERE login=:login');
    $stmt->bindParam(':login', $login);
    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':permissao', $permissao);
    $stmt->execute();
    
    if ($stmt->rowCount()==1){ //Alterou com Sucesso
      $_SESSION['msg'] = '<div class="alert alert-success" role="alert">Usuário Alterado com Sucesso.</div>';
      header("Location:manutencaoUsuarios.php");
    }else{
        $_SESSION['form']=$_POST;
        $_SESSION['erroValida']=true;
        $_SESSION['msgerro'] = '<div class="alert alert-danger" role="alert">Erro ao Salvar Alteração do Usuário.</div>';
        $_SESSION['Modal']="ModalEditarUsuario";
        header("Location:manutencaoUsuarios.php");             
    }
        
  } catch(PDOException $e){
        $_SESSION['form']=$_POST;
        $_SESSION['erroValida']=true;
        $_SESSION['msgerro'] = '<div class="alert alert-danger" role="alert">Erro ao salvar Alteração.'.$e->getMessage().'</div>';
        $_SESSION['Modal']="ModalEditarUsuario";
        header("Location:manutencaoUsuarios.php");        
  }
