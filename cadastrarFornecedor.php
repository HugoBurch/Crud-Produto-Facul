<?php
session_start();
require_once 'header.php';
?>

<main role="main" class="flex-shrink-0">
  <div class="container">
    <div class="row">
      <div class="col-md-6 offset-md-3">
        <h1 class="mt-2">Cadastro de Fornecedor</h1>
        <?php //Mensagens de Erro ou Sucesso na execução das funções              
            if(isset($_SESSION['msg'])){
              echo $_SESSION["msg"];
              unset($_SESSION["msg"]);
            }
            if (isset($_SESSION['erroValida']) && $_SESSION['erroValida'] == true){
              echo '<div class="alert alert-danger" role="alert"><ul>'.$_SESSION["msgerro"].'</ul></div>';
              unset($_SESSION["msgerro"]);
              unset($_SESSION["erroValida"]);
            }
        ?>          

         <form action="salvarFornecedor.php" method="post" id="formFornecedor">
             <div class="form-group">
              <label for="nome">Nome do Fornecedor</label>
              <input type="text" class="form-control"  name="nome" value="<?php if (isset($_SESSION["form"]["nome"])) echo $_SESSION["form"]["nome"]; ?>" required>
            </div>
            <div class="form-group">
              <label for="site">Site</label>
              <textarea class="form-control" name="site"><?php if (isset($_SESSION["form"]["site"])) echo $_SESSION["form"]["site"]; ?></textarea>
            </div>
            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" class="form-control" name="email" value="<?php if (isset($_SESSION["form"]["email"])) echo $_SESSION["form"]["email"]; ?>" required>
            </div>
            <div class="form-group">
              <label for="uf">Estado</label>
            <select class="form-select form-select-sm form-control" name="uf"  >
                <option selected>Escolhe o estado</option>
                <option value="sp"  <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "sp") echo "selected"; ?>>São Paulo</option>
                <option value="rj" <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "rj") echo "selected"; ?>>Rio de Janeiro</option>
                <option value="mg" <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "mg") echo "selected"; ?>>Minas Gerais</option>
                <option value="es" <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "es") echo "selected"; ?>>Espírito Santo</option>
                <option value="pr" <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "pr") echo "selected"; ?>>Paraná</option>
                <option value="sc" <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "sc") echo "selected"; ?>>Santa Catarina</option>
                <option value="rs" <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "rs") echo "selected"; ?>>Rio Grande do Sul</option>
                <option value="go" <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "go") echo "selected"; ?>>Goiás</option>
                <option value="df" <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "df") echo "selected"; ?>>Distrito Federal</option>
                <option value="ba" <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "ba") echo "selected"; ?>>Bahia</option>
                <option value="se" <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "se") echo "selected"; ?>>Sergipe</option>
                <option value="al" <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "al") echo "selected"; ?>>Alagoas</option>
                <option value="pe" <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "pe") echo "selected"; ?>>Pernambuco</option>
                <option value="pb" <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "pb") echo "selected"; ?>>Paraíba</option>
                <option value="rn" <?php if (isset($_SESSION["form"]["uf"]) && $_SESSION["form"]["uf"] == "rn") echo "selected"; ?>>Rio Grande do Norte</option>
            </select>
            </div>
          <button type="submit" class="btn btn-success mt-2 ">Salvar</button>
        </form>
      </div>
    </div>      
  </div>
</main>

<?php
require_once 'footer.php';
