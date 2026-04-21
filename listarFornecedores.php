<?php
session_start();
require_once 'header.php';
?>

<main role="main" class="flex-shrink-0">
  <div class="container">
    <h1 class="mt-2">Listagem de Fornecedores</h1>
          <?php //Mensagens de Erro ou Sucesso na execução das funções
            if(isset($_SESSION['msg'])){
              echo $_SESSION["msg"];
              unset($_SESSION["msg"]);
            }
          ?>    
    <?php
      //Credenciais para conexão com o Banco
      $dsn = 'mysql:host=localhost;dbname=crudproduto;';
      $dbuser = 'root';
      $dbpass = '';
      
      //Abre conexão com o MySQL   
        try {
            $conn = new PDO($dsn, $dbuser, $dbpass);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
               
            $sql = 'SELECT * FROM fornecedores';
            $result = $conn->query($sql); 
        
            if ($result->rowCount() > 0) {
                echo '<div class="table-responsive">';
                echo '  <table class="table table-bordered table-hover table-sm">';
                echo '    <thead>';
                echo '      <tr class="table-info">';
                echo '        <th>Id</th>';
                echo '        <th>Nome</th>';
                echo '        <th>Site</th>';
                echo '        <th>Estado</th>';
                echo '        <th>Email</th>';
                echo '        <th></th>';
                echo '      </tr>';
                echo '    </thead>';
                echo '    <tbody>';
                while ($row = $result->fetch(PDO::FETCH_ASSOC)){
                $id = $row['id'];
                echo '<tr>'; 

                echo "  <td>$id</td>";
                echo "  <td>{$row['nome']}</td>";
                echo '  <td>'.$row['site'].'</td>';
                echo '  <td>'.strtoupper($row['uf']).'</td>';
                echo '  <td>'.$row['email'].'</td>';               
                echo ' <td> <a href="editarFornecedor.php?id='.$row['id'].'" class="btn btn-info btn-sm">Editar</a>
                <a href="excluirFornecedorValida.php?id='.$row['id'].'&nome='.$row['nome'].'" class="btn btn-danger btn-sm mt-1">Excluir</a>'; 

                echo '</tr>';

                }
                echo '    </tbody>';
                echo '  </table>';
                echo '</div>';
            }else {
                echo "Nenhum Fornecedor Encontrado.";
            }
        }
        catch(PDOException $e) {
                echo "Erro ao conectar com o Banco: " . $e->getMessage();
            }

    ?>      
  </div>
</main>

<?php
require_once 'footer.php';
