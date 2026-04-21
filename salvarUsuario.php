<?php
  session_start();
  include_once 'sanitizar.php';
  
  //Sanitização dos dados do Formulário
  $dadosform = sanitizar($_POST);
  $login = $dadosform['login'];
  $nome = $dadosform['nome'];
  $senha = $dadosform['senha'];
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
    $_SESSION['Modal']="ModalNovoUsuario";
    header("Location:manutencaoUsuarios.php");   
    die();
  }
  
  //Verificar se o nome de Login já NÃO existe!!!
  //Credenciais para conexão com o Banco
  $dsn = "mysql:host=localhost;dbname=crudproduto"; //Data Source Name
  $dbuser = 'root';
  $dbpass = '';
  
  //Conecta com o Banco 
  try{
    $conn = new PDO($dsn,$dbuser,$dbpass); 
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    //Verificar se o Login já NÃO existe!!!
    //Prepared Statements
    $stmt = $conn->prepare('SELECT * FROM usuario WHERE login = :login');
    $stmt->execute(array('login' => $login));
    
    $result = $stmt->fetch();
    
    if (!empty($result)){ //Já tem um usuário com este Login
        $_SESSION['form']=$_POST;
        $_SESSION['erroValida']=true;
        $_SESSION['msgerro'] = '<li>Este Login já está sendo usado.</li>';
        $_SESSION['Modal']="ModalNovoUsuario";
        header("Location:manutencaoUsuarios.php");           
    }
    else { //Gravar os Dados 
      $stmt = null;
      $stmt = $conn->prepare("INSERT INTO usuario (login,nome,senha,email,permissao) VALUES (:login, :nome, :senha, :email, :permissao)");
      $stmt->bindParam(':login', $login);
      $stmt->bindParam(':nome', $nome);
      $stmt->bindParam(':senha', $senha);
      $stmt->bindParam(':email', $email);
      $stmt->bindParam(':permissao', $permissao);
      
      $stmt->execute();
      
      if ($stmt->rowCount()==1){ //Inseriu com Sucesso
        $_SESSION['msg'] = '<div class="alert alert-success" role="alert">Novo Usuário Cadastrado com Sucesso.</div>';
        header("Location:manutencaoUsuarios.php");        
      }else{
        $_SESSION['form']=$_POST;
        $_SESSION['erroValida']=true;
        $_SESSION['msgerro'] = '<li>Erro ao Cadastrar novo Usuário.</li>';
        $_SESSION['Modal']="ModalNovoUsuario";
        header("Location:manutencaoUsuarios.php");             
      }  
    }
    
  } catch(PDOException $e){
        
        $_SESSION['form']=$_POST;
        $_SESSION['erroValida']=true;
        $_SESSION['msgerro'] = '<li>Erro ao Salvar Cadastro Novo Usuário.</li>';
        $_SESSION['Modal']="ModalNovoUsuario";
        header("Location:manutencaoUsuarios.php");                   
  }
