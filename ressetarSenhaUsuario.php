<?php
  session_start();
  include_once 'sanitizar.php';
  
  //Sanitização dos dados do Formulário
  $dadosform = sanitizar($_POST);
  $login = $dadosform['login'];
  $nome = $dadosform['nome'];
  $senha = $dadosform['senha'];
   
  $errovalidacao = false;
  $msgerro = '';

  //Validação do tamanho da Senha
  if (strlen($senha)<4){
    $errovalidacao = true;
    $msgerro .= '<li>A Senha deve ter no mínimo 4 caracteres!</li>';
  }

  if ($errovalidacao){
    $_SESSION['form']=$_POST;
    $_SESSION['erroValida']=true;
    $_SESSION['msgerro'] = $msgerro;
    $_SESSION['Modal']="ModalRessetarSenha";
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
    
    //Validação se houve alteração na nova Senha
    //Prepared Statements
    $stmt = $conn->prepare('SELECT senha FROM usuario WHERE login=:login');
    $stmt->bindParam(':login', $login);
    $stmt->execute();

    $stmt->setFetchMode(PDO::FETCH_ASSOC);
    $result = $stmt->fetchAll();

    $senhaNoBanco = $result[0]['senha'];
    if ($senha==$senhaNoBanco){ //NÃO houve alteração
        $_SESSION['form']=$_POST;
        $_SESSION['erroValida']=true;
        $_SESSION['msgerro'] = '<li>Você NÃO alterou a senha!</li>';
        $_SESSION['Modal']="ModalRessetarSenha";
        header("Location:manutencaoUsuarios.php");   
        die();
    }  

    //Prepared Statements
    $stmt = $conn->prepare('UPDATE usuario SET senha=:senha WHERE login=:login');
    $stmt->bindParam(':login', $login);
    $stmt->bindParam(':senha', $senha);
    $stmt->execute();
    
    if ($stmt->rowCount()==1){ //Alterou com Sucesso
      $_SESSION['msg'] = '<div class="alert alert-success" role="alert">Senha Alterada com Sucesso.</div>';
      header("Location:manutencaoUsuarios.php");
    }else{
        $_SESSION['form']=$_POST;
        $_SESSION['erroValida']=true;
        $_SESSION['msgerro'] = '<li>Erro ao Salvar Alteração da Senha.</li>';
        $_SESSION['Modal']="ModalRessetarSenha";
        header("Location:manutencaoUsuarios.php");             
    }
        
  } catch(PDOException $e){
        $_SESSION['form']=$_POST;
        $_SESSION['erroValida']=true;
        $_SESSION['msgerro'] = '<li>Erro ao salvar Alteração da Senha!'.$e->getMessage().'</li>';
        $_SESSION['Modal']="ModalRessetarSenha";
        header("Location:manutencaoUsuarios.php");        
  }
