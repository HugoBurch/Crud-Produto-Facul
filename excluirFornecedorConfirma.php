<?php
session_start();
require_once 'header.php';
?>

  <main role="main" class="flex-shrink-0">
  <div class="container">
    <div class="row">
    <div class="col-md-6 offset-md-3">
      <h1 class="mt-2">Exclusão de Fornecedor</h1>

      <form	action="excluirFornecedorExclusao.php"	method="post"
          id="formExcluirFornecedor">
        <input	type="hidden"	name="id"	value="<?php	if
        (isset($_SESSION["form"]["id"])) echo $_SESSION["form"]["id"]; ?>">
        <div class="card text-white bg-danger mb-3" style="max-width: 22 rem;">
          <div class="card-header">Confirmação da Exclusão do Fornecedor</div>
          <div class="card-body">
            <h5 class="card-title">Excluir?</h5>
            Confirma exclusão do fornecedor:	<?php	if
            (isset($_SESSION["form"]["nome"])) echo $_SESSION["form"]["nome"];?> ?
            <button	type="submit"	class="btn	btn-primary	btn-sm	mt-
                2">Confirmar</button>
              <a	href="listarFornecedores.php"	class="btn	btn-info	btn-sm	mt-
              2">Cancelar</a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
<?php
    unset($_SESSION['form']); //Limpando a Sessão
?>
</main>

<?php
require_once 'footer.php';
