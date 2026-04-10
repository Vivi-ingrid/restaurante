  <?php
  require 'menu.php';
  require 'config.php';

  ?>

  <!DOCTYPE html>
  <html lang="pt-br">

  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Restaurante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>

  <body>

    <div class="container mt-3">
      <!-- botão modal cadastrdo - inicio -->
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalcadastro">
        Adicionar Cardápio
      </button>

      <!-- Modal cadastro-->
      <div class="modal fade" id="modalcadastro" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="exampleModalLabel">Cadastro de Cardápios</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

              <form action="opcardapio.php?acao=cadastrar" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                  <label class="form-label">Cardápio</label>
                  <input type="text" class="form-control" placeholder="Digite o nome do cardapio" name="txt_cardapio" required>
                </div>

                <div class="mb-3">
                  <label for="formFile" class="form-label">Foto</label>
                  <input class="form-control" type="file" name="file_foto" required>
                </div>

                <div class="modal-footer">
                  <button type="submit" class="btn btn-primary">Cadastrar</button>
                </div>
              </form>

            </div>

          </div>
        </div>
      </div>

      <!-- listagem - inicio -->

      <table class="table mt-3">
        <thead>
          <tr>
            <th scope="col">ID</th>
            <th scope="col">Cardapio</th>
            <th scope="col">Foto</th>
            <th scope="col">Ação</th>
          </tr>
        </thead>
        <tbody>

          <?php

          $lista = $db->query('SELECT * FROM cardapios');

          while ($linha = $lista->fetch(PDO::FETCH_ASSOC)) {

          ?>



            <tr>
              <th scope="row"><?php echo $linha['idcardapio'] ?></th>
              <td><?php echo $linha['cardapio'] ?></td>
              <td> <img src="img/<?php echo $linha['foto'] ?>" width="100px" alt=""></td>
              <td>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modaleditar<?php echo $linha['idcardapio']; ?>">
                  Editar
                </button>
                <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#Modalexcluir<?php echo $linha['idcardapio']; ?>">
                  Excluir
                </button>
              </td>
            </tr>

            <!-- modal excluir - inicio -->

            <!-- Modal -->
            <div class="modal fade" id="Modalexcluir<?php echo $linha['idcardapio']; ?>"> " tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Deseja excluir o Cardápio?</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body mx-auto">
                    <a href="opcardapio.php?acao=excluir&id=<?php echo $linha['idcardapio'] ?>&foto=<?php echo $linha['foto']; ?>" class="btn btn-danger">Sim</a>

                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Não</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- modal excluir - fim -->

            <!-- Modal editar-inicio -->

            <div class="modal fade" id="modaleditar<?php echo $linha['idcardapio']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Edição de Cardápios</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">

                    <form action="opcardapio.php?acao=editar&id=<?php echo $linha['idcardapio'] ?>&foto=<?php echo $linha['foto'] ?>" method="post" enctype="multipart/form-data">
                      <div class="mb-3">
                        <label class="form-label">Cardápio</label>
                        <input type="text" class="form-control" value="<?php echo $linha['cardapio'] ?>" name="txt_cardapio" required>
                      </div>

                      <div class="mb-3">
                        <label for="formFile" class="form-label">Foto</label>
                        <input class="form-control" type="file" name="file_foto">
                      </div>

                      <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Salvar</button>
                      </div>
                    </form>

                  </div>

                </div>
              </div>
            </div>

            <!-- Modal editar-fim-->






          <?php } ?>
        </tbody>
      </table>

      <!-- listagem - fim -->


    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

  </body>

  </html>