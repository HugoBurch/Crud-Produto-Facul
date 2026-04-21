<?php
session_start();
require_once 'header.php';
?>

<main role="main" class="flex-shrink-0">
<div class="container">
    <div class="row">  
      <div class="col-md-9">  
        <h3 class="h3 mt-2">Manutenção de Usuários do Sistema</h3>
      </div>
      <div class="col-md-3">
        <!-- Button trigger modal Cadastro Novo Usuário-->
        <button type="button" class="btn btn-outline-primary btn-sm mb-2 mt-2" id='btnNovoUsuario' data-bs-toggle="modal" data-bs-target="#ModalNovoUsuario" > Novo Usuário </button> 
      </div>                  
    </div>
    <span>
      <?php //Mensagens de Erro e Sucesso na execução das funções              
          if(isset($_SESSION['msg'])){
              echo $_SESSION['msg'];
              unset($_SESSION['msg']);
          }
      ?>
    </span>   
      
  <?php    
    //Credeciais de Conexão com o Banco
    $dsn = "mysql:host=localhost;dbname=crudproduto"; //Data Source Name
    $dbuser = 'root';
    $dbpass = '';
  
    //Conecta com o Banco 
    try{
      $conn = new PDO($dsn,$dbuser,$dbpass); 
      $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
      //Prepared Statements
      $stmt = $conn->prepare('SELECT login, nome, email, permissao FROM usuario');
      $stmt->execute();
      
      //Retorna os dados em um Array associativo
      $stmt->setFetchMode(PDO::FETCH_ASSOC);
      $result = $stmt->fetchAll();
      
      // echo '<pre>';
      // print_r($result);
      // echo '</pre>';
      // die();
      
      // echo count($result).'<br>';
    
      // for ($i=0;$i<count($result);$i++){
      //     foreach($result[$i] as $chave=>$valor) {
      //       echo $chave.'->'.$valor.'<br>';
      //     }
      // }       
      // die();
      //var_dump($result);
    } catch (PDOException $e) {
      echo "Erro ao acessar o Banco: " . $e->getMessage();
      die();
    }
    
    //Se conectou ao Banco e fez o SELECT, continua a partir daqui
    echo '<div class="table-responsive">';
      echo '<table class="table table-hover table-sm mt-2">';
        echo '<thead >';
          echo '<tr class="table-info">';
            echo '<th class="info">Login</th>';
            echo '<th class="info">Nome Completo</th>';
            echo '<th class="info">Email</th>';
            echo '<th class="info">Tipo de Permissão</th>';
            echo '<th class="info"></th>';
          echo '</tr>';
        echo '</thead>';
        echo '<tbody>';
        for ($i=0;$i<count($result);$i++){
          echo '<tr>';
          foreach($result[$i] as $chave=>$valor) {
            echo '<td>'.$valor.'</td>';
          }
          echo '<td style="text-align: right;">';
            echo '<!-- Button trigger modal Editar-->';
            echo '<button type="button" class="btn btn-outline-info btn-sm me-2" id=="btnEditarUsuario" data-bs-toggle="modal" data-bs-target="#ModalEditarUsuario" data-login="'.$result[$i]['login'].'" data-nome="'.$result[$i]['nome'].'" data-email="'.$result[$i]['email'].'" data-permissao="'.$result[$i]['permissao'].'">Editar</button>';

            echo '<!-- Button trigger modal RessetarSenha-->';
            echo '<button type="button" class="btn btn-outline-warning btn-sm me-2" data-bs-toggle="modal" data-bs-target="#ModalRessetarSenha" data-login="'.$result[$i]['login'].'" data-nome="'.$result[$i]['nome'].'">Ressetar Senha</button>'; 

            echo '<!-- Button trigger modal Excluir-->';
            echo '<button type="button" class="btn btn-outline-danger btn-sm" data-bs-toggle="modal" data-bs-target="#ModalExcluirUsuario" data-login="'.$result[$i]['login'].'" data-nome="'.$result[$i]['nome'].'">Excluir</button>';                             
          echo '</td>';
          echo '</tr>';
        } 
        echo '</tbody>';
      echo '</table>';
  ?>    
      
      
  <!-- Modal Novo Usuário -->
  <div class="modal fade" id="ModalNovoUsuario">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="ModalNovoUsuario">Cadastrar Novo Usuário</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="formNovoUsuario" action="salvarUsuario.php" method="post">
            <div class="modal-body">  
            <?php 
              if (isset($_SESSION['msgerro'])) {
                  echo '<div id="msgNovoUsrModal" class="alert alert-danger" role="alert">';
                  echo '<ul>';
                  echo $_SESSION['msgerro']; 
                  echo '</ul>';
                  echo '</div>';
              }
            ?>           
              <div class="form-group">
                <label for="Login" class="col-form-label">Login</label>
                <input type="text" class="form-control" name="login" id="login" value="<?php if (isset($_SESSION["form"]["login"])) echo $_SESSION["form"]["login"]; ?>" required autofocus>
              </div>
              <div class="form-group">
                <label for="Nome Completo" class="col-form-label">Nome Completo</label>
                <input type="text" class="form-control" name="nome"  id="nome" value="<?php if (isset($_SESSION["form"]["nome"])) echo $_SESSION["form"]["nome"]; ?>" required>
              </div>
              <div class="form-group">
                <label for="senha" class="col-form-label">Senha</label>
                <input type="password" class="form-control" name="senha" id="senha" required>
              </div>                                
              <div class="form-group">
                <label for="Email" class="col-form-label">Email</label>
                <input type="text" class="form-control" name="email" id="email" value="<?php if (isset($_SESSION["form"]["email"])) echo $_SESSION["form"]["email"]; ?>" required>
              </div>
              <div class="form-group">
                <label for="permissao" class="col-form-label">Tipo de Permissão</label>
                <select class="form-control" name="permissao" id="permissao">
                  <option value="Selecione">Selecione</option>
                  <option value="Admin" <?php ((isset($_SESSION["form"]["permissao"]))AND($_SESSION["form"]["permissao"]=='Admin')) ? "selected" : ""; ?>>Administrador</option>
                  <option value="Normal" <?php ((isset($_SESSION["form"]["permissao"]))AND($_SESSION["form"]["permissao"]=='Normal')) ? "selected" : ""; ?>>Normal</option>
                  <option value="Leitura" <?php ((isset($_SESSION["form"]["permissao"]))AND($_SESSION["form"]["permissao"]=='Leitura')) ? "selected" : ""; ?>>Somente Leitura</option>
                </select>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" id="btnConfirmar"  class="btn btn-outline-primary">Salvar</button>
              </div>
            </div>
        </form>
      </div>
    </div>
  </div> <!-- Fim ModalNovoUsuario -->
  
  <!-- Modal Editar Usuário -->
  <div class="modal fade" id="ModalEditarUsuario">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="ModalEditarUsuario">Editar Cadastro do Usuário</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form  id="formEditarUsuario" action="atualizarUsuario.php" method="post">  
          <div class="modal-body">
            <?php 
              if (isset($_SESSION['msgerro'])) {
                  echo '<div id="msg-erros-editar" class="alert alert-danger" role="alert">';
                  echo '<ul>';
                  echo $_SESSION['msgerro']; 
                  echo '</ul>';
                  echo '</div>';
              }
            ?>           
            <div class="form-group">
              <label for="Login" class="col-form-label">Login</label>
              <input type="text" class="form-control" name="login" id="logined" readonly required>
            </div>
            <div class="form-group">
              <label for="Nome Completo" class="col-form-label">Nome Completo</label>
              <input type="text" class="form-control" name="nome" id="nomeed" required>
            </div>
            <div class="form-group">
                <label for="Email" class="col-form-label">Email</label>
                <input type="text" class="form-control" name="email" id="emailed" required>
            </div>
            <div class="form-group">
              <label for="TipoUsuário" class="col-form-label">Tipo de Permissão</label>
              <select class="form-control" name="permissao" id="permissaoed">
                <option value="Selecione">Selecione</option>
                <option value="Admin">Administrador</option>
                <option value="Normal">Normal</option>
                <option value="Leitura">Somente Leitura</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" id="btnConfirmared" name="btnConfirmar" value="btnConfirmar" class="btn btn-outline-primary"  >Confirmar</button>
          </div>
       </form>
      </div>
    </div>
  </div>  <!-- Fim ModalEditarUsuario -->

  <!-- Modal Ressetar Senha Usuário -->
  <div class="modal fade" id="ModalRessetarSenha">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title" id="ModalRessetarSenha">Ressetar a Senha do Usuário</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form  id="formRessetarSenha" action="ressetarSenhaUsuario.php" method="post">  
          <div class="modal-body">
            <?php 
                if (isset($_SESSION['msgerro'])) {
                  echo '<div id="msg-erros-ressetar" class="alert alert-danger" role="alert">';
                  echo '<ul>';
                  echo $_SESSION['msgerro']; 
                  echo '</ul>';
                  echo '</div>';
              }
            ?>           
            <div class="form-group">
              <label for="Login" class="col-form-label">Login</label>
              <input type="text" class="form-control" name="login" id="loginrs" readonly>
            </div>
            <div class="form-group">
              <label for="Login" class="col-form-label">Nome Completo</label>
              <input type="text" class="form-control" name="nome" id="nomers" readonly>
            </div>              
            <div class="form-group">
              <label for="senha" class="col-form-label">Senha Provisória</label>
              <input type="password" class="form-control" name="senha" id="senhars" value="" autofocus>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" id="btnRessetarSenha" name="btnRessetarSenha" value="btnRessetarSenha" class="btn btn-outline-danger"  >Confirmar</button>
          </div>
       </form>
      </div>
    </div>
  </div>  <!-- Fim ModalRessetarSenha -->
  
  <!-- Modal Excluir Usuário -->
  <div class="modal fade" id="ModalExcluirUsuario">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title">Confirma Exclusão do Usuário?</h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
          <form  id="formExcluirUsuario" action="excluirUsuario.php" method="post">  
            <div class="modal-body">
            <?php 
                if (isset($_SESSION['msgerro'])) {
                  echo '<div id="msg-erros-excluir" class="alert alert-danger" role="alert">';
                  echo '<ul>';
                  echo $_SESSION['msgerro']; 
                  echo '</ul>';
                  echo '</div>';
              }
            ?>           
              <div class="row">
                <h5 class="h5">Login:</h5>
                <h5 class="h4 ms-4" id="loginextxt"></h5>
                <input type="hidden" name="login" id="loginex">
              </div>
              <div class="row">
                <h5 class="h5">Nome:</h5>            
                <h5 class="h4 ms-4" id="nomeextxt"></h5>
              </div>           
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancelar</button>                    
              <button type="submit" id="btnExcluir" name="btnExcluir" value="btnExcluir" class="btn btn-outline-danger"  >Confirmar</button>
            </div>
          </form>
      </div>
    </div>
  </div> <!-- Fim ModalExcluirUsuario -->
  
  
</div>

<script>
    //Mostra o Modal quando ocorrer erro de validação
    document.addEventListener("DOMContentLoaded", function () {
        var modal = new bootstrap.Modal(document.getElementById("<?php if (isset($_SESSION['Modal'])) echo $_SESSION['Modal'];?>"));
        modal.show();
        <?php //Limpa a Sessão após preencher o Formulário reapresentado
          //Aqui faço isso somente para o Modal Novo Usuário. Os demais faço dentro do 
          // script que passa dados do botão trigger para o formulário          
          if (isset($_SESSION['Modal']) AND ($_SESSION['Modal']=='ModalNovoUsuario')){
            if (isset($_SESSION['form'])) unset($_SESSION['form']);
            if (isset($_SESSION['erroValida'])) unset($_SESSION['erroValida']);
            if (isset($_SESSION['msgerro'])) unset($_SESSION['msgerro']);
            if (isset($_SESSION['Modal'])) unset($_SESSION['Modal']);
          }
        ?>
    });
</script>

<script>
  //Aplica autofocus no campo Login do Modal Novo Usuário
  const modal = document.getElementById('ModalNovoUsuario');
  modal.addEventListener('shown.bs.modal', function () {
    document.getElementById('login').focus();
  });
</script>

<script>
  //Limpa o Formulário de Cadastro de Novo Usuário, caso tenha informações na Sessão
  document.querySelector('#btnNovoUsuario').addEventListener('click', function() {
      // Seleciona todos os inputs dentro do modal
      const inputs = document.querySelectorAll('#ModalNovoUsuario input');
      const select = document.querySelector('#permissao');
      const mensagensErro = document.querySelector('#msgNovoUsrModal');

      // Limpa cada input
      inputs.forEach(input => {
            input.value = ''; // Limpa o valor
      });

      // Remove a div de mensagens de erro dentro do Modal
      if (mensagensErro) {
          mensagensErro.remove();
      }

      //Seta o select da Permissão para Selecione
      select.value = 'Selecione';

      // Abre o modal
  });
</script>
   
<script>
  //Preenche os campos do Formulário de Edição do Usuário com os dados do botão trigger
  // ou com dados da Sessão, caso o Formulário esteja sendo reapresentado
  document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('ModalEditarUsuario');

    modal.addEventListener('shown.bs.modal', function (event) {
      let recipientLogin, recipientNome, recipientEmail, recipientPermissao;

      if (event.relatedTarget) {
        const button = event.relatedTarget; // Botão que acionou o modal

        recipientLogin         = button.getAttribute('data-login');
        recipientNome       = button.getAttribute('data-nome');
        recipientEmail      = button.getAttribute('data-email');
        recipientPermissao  = button.getAttribute('data-permissao');

        // Remove a div de mensagens de erro dentro do Modal
        const mensagensErro = document.getElementById('msg-erros-editar');
        if (mensagensErro) {
          mensagensErro.remove();
        }
      } else { //Modal foi acionado Automaticamente para reapresentação do Formulário, pois não passou na validação
            //Então pega os dados da Sessão
        recipientLogin         = "<?php if (isset($_SESSION['form']['login'])) echo $_SESSION['form']['login'];?>";
        recipientNome       = "<?php if (isset($_SESSION['form']['nome'])) echo $_SESSION['form']['nome'];?>";
        recipientEmail      = "<?php if (isset($_SESSION['form']['email'])) echo $_SESSION['form']['email'];?>";
        recipientPermissao  = "<?php if (isset($_SESSION['form']['permissao'])) echo $_SESSION['form']['permissao'];?>";
        
        <?php //Limpa a Sessão após preencher o Formulário reapresentado
          if (isset($_SESSION['Modal']) AND ($_SESSION['Modal']=='ModalEditarUsuario')){
            if (isset($_SESSION['form'])) unset($_SESSION['form']);
            if (isset($_SESSION['erroValida'])) unset($_SESSION['erroValida']);
            if (isset($_SESSION['msgerro'])) unset($_SESSION['msgerro']);
            if (isset($_SESSION['Modal'])) unset($_SESSION['Modal']);
          }
        ?>
      }

      // Preenche os campos do modal com os valores
      modal.querySelector('#logined').value = recipientLogin;
      modal.querySelector('#nomeed').value = recipientNome;
      modal.querySelector('#emailed').value = recipientEmail;
      modal.querySelector('#permissaoed').value = recipientPermissao;

      // Dá foco no campo de Login
      const loginInput = modal.querySelector('#logined');
      if (loginInput) {
        loginInput.focus();
      }
    });
  });
</script>

<script>
  //Preenche os campos do Formulário de Ressetar Senha com os dados do botão trigger
  // ou com dados da Sessão, caso o Formulário esteja sendo reapresentado
  document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('ModalRessetarSenha');

    modal.addEventListener('shown.bs.modal', function (event) {
      let recipientLogin, recipientNome;

      if (event.relatedTarget) {
        const button = event.relatedTarget; // Botão que acionou o modal

        recipientLogin         = button.getAttribute('data-login');
        recipientNome       = button.getAttribute('data-nome');

        // Remove a div de mensagens de erro dentro do Modal
        const mensagensErro = document.getElementById('msg-erros-ressetar');
        if (mensagensErro) {
          mensagensErro.remove();
        }
      } else { //Modal foi acionado Automaticamente para reapresentação do Formulário, pois 
            //não passou na validação. Então pega os dados da Sessão
        recipientLogin         = "<?php if (isset($_SESSION['form']['login'])) echo $_SESSION['form']['login'];?>";
        recipientNome       = "<?php if (isset($_SESSION['form']['nome'])) echo $_SESSION['form']['nome'];?>";
        
        <?php //Limpa a Sessão após preencher o Formulário reapresentado
          if (isset($_SESSION['Modal']) AND ($_SESSION['Modal']=='ModalRessetarSenha')){
            if (isset($_SESSION['form'])) unset($_SESSION['form']);
            if (isset($_SESSION['erroValida'])) unset($_SESSION['erroValida']);
            if (isset($_SESSION['msgerro'])) unset($_SESSION['msgerro']);
            if (isset($_SESSION['Modal'])) unset($_SESSION['Modal']);
          }
        ?>
      }

      // Preenche os campos do modal com os valores
      modal.querySelector('#loginrs').value = recipientLogin;
      modal.querySelector('#nomers').value = recipientNome;

      // Dá foco no campo de Senha
      const senhaInput = modal.querySelector('#senhars');
      if (senhaInput) {
        senhaInput.focus();
      }
    });
  });
</script>

<script>
  //Preenche os campos do Formulário de Excluir Usuário com os dados do botão trigger
  document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('ModalExcluirUsuario');

    modal.addEventListener('shown.bs.modal', function (event) {
      let recipientLogin, recipientNome;

      if (event.relatedTarget) {
        const button = event.relatedTarget; // Botão que acionou o modal

        recipientLogin         = button.getAttribute('data-login');
        recipientNome       = button.getAttribute('data-nome');

        // Remove a div de mensagens de erro dentro do Modal
        const mensagensErro = document.getElementById('msg-erros-excluir');
        if (mensagensErro) {
          mensagensErro.remove();
        }
      } 

      // Preenche os campos do modal com os valores
      modal.querySelector('#loginextxt').textContent = recipientLogin;
      modal.querySelector('#loginex').value = recipientLogin;  //Campo hidden do Form
      modal.querySelector('#nomeextxt').textContent = recipientNome;
      

    });
  });
</script>

</main>

<?php
require_once 'footer.php';
