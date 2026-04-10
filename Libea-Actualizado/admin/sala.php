<?php
include "../autoload.php";
$titulo = "Salas";
include "head.php";

$buscaSala = utils::buscaSala(1,"",100000);

?>
<main class="ttr-wrapper">
    <div class="container-fluid">
        <div class="db-breadcrumb">
            <h4 class="breadcrumb-title">Salas</h4>
            <ul class="db-breadcrumb-list">
                <li><a href="#"><i class="fa fa-home"></i>Página Inicial</a></li>
                <li>Salas</li>
            </ul>
        </div>	
        <div class="row">
            <!-- Your Profile Views Chart -->
            <div class="col-lg-12 m-b30">
                <div class="widget-box">
                    <div class="wc-title">
                        <h4>Salas</h4>
                    </div>
                    <div class="widget-inner">

                      <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalExemplo">Adicionar</button>
                          
                      <div class="table-responsive">
                        <table class="table">
                          <thead class="thead-dark">
                              <tr>
                              <th scope="col">Referência</th>
                              <th scope="col">Capacidade</th>
                              <th scope="col">Data de criação</th>
                              <th scope="col">Acções</th>
                              </tr>
                          </thead>
                          <tbody>

                          <?php
                              foreach($buscaSala["data"] as $s){
                                  $sala = new Sala($s["id"]);

                                  ?>
                                      <tr id=sala<?php echo $sala->id; ?>>
                                          <td class="nowrap"><?php echo $sala->referencia; ?></td>
                                          <td class="nowrap"><?php echo $sala->capacidade; ?></td>
                                          <td class="nowrap"><?php echo date("d/m/Y ", strtotime($sala->data_criacao)); ?></td>
                                          <td class="nowrap">
                                              <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                  <button class="btn" data-toggle="modal" data-target="#modalExemplo<?php echo $sala->id; ?>">Editar</button>
                                                  <button class="btn-danger" onclick="eliminarSala(<?php echo $sala->id; ?>)">Eliminar</button>
                                              </div>
                                          </td>
                                      </tr>


                                      <div class="modal fade" id="modalExemplo<?php echo $sala->id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                          <div class="modal-dialog modal-lg" role="document">
                                              <div class="modal-content">
                                              <div class="modal-header">
                                                  <h5 class="modal-title" id="exampleModalLabel<?php echo $sala->id; ?>">Editar sala: <?php echo $sala->referencia; ?></h5>
                                                  <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                                  <span aria-hidden="true">&times;</span>
                                                  </button>
                                              </div>
                                              <form onsubmit="editarSala(this,<?php echo $sala->id; ?>,event)" class="edit-profile m-b30" method="post" action="./acoes/editar_sala.php">
                                                  <div class="modal-body">
                                                      <div class="">
                                                          <div class="form-group row">
                                                              <label class="col-sm-2 col-form-label">Referencia</label>
                                                              <div class="col-sm-7">
                                                                  <input class="form-control" type="text" name="referencia" value="<?php echo $sala->referencia; ?>">
                                                              </div>
                                                          </div>
                                                          <div class="form-group row">
                                                              <label class="col-sm-2 col-form-label">Capacidade</label>
                                                              <div class="col-sm-7">
                                                                  <input class="form-control" type="number" name="capacidade"  value="<?php echo $sala->capacidade; ?>" required>
                                                              </div>
                                                          </div>
                                                      </div>
                                                      <input type="hidden" name="id" value="<?php echo $sala->id; ?>">
                                                      <div class="modal-footer" required>
                                                          <button type="submit" class="btn btn-primary">Guardar</button>
                                                          <button type="button" class="btn-secondry" data-dismiss="modal">Fechar</button>
                                                      </div>
                                                  </div>
                                              </form>
                                          </div>
                                      </div>
                                  </div>
                              </div>




                                  <?php
                              }
                          
                          ?>
                              
                            
                          </tbody>
                          </table>
                      </div>

                    </div>
                </div>
            </div>
            
            <!-- Modal de adicionar cursos -->
            <div class="modal fade" id="modalExemplo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Adicionar sala</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form onsubmit="adicionarSala(this,event)" class="edit-profile m-b30" method="POST" action="./acoes/adicionar_sala.php">
                    <div class="modal-body">
                        <div class="">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Referencia</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="text" name="referencia" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Capacidade</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="number" name="capacidade" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Guardar</button>
                            <button type="button" class="btn-secondry" data-dismiss="modal">Fechar</button>
                        </div>
                    </div>
                </form>
            </div>
            </div>
        </div>
    </div>
</main>


<script>


    function adicionarSala(isto,e){
      e.preventDefault();
      e.stopPropagation();

      var form = $(isto);
      var action = $(isto).attr("action");

      $.ajax({
        type:"POST",
        url: action,
        data: form.serialize(),
        dataType: "json",
        success: function(data){
          console.log("Resposta do servidor:", data); // Log para depuração

          if(data["estado"] === "ok"){
              // Limpar o formulário
              $(isto).find("input, select, textarea").val("");
              
              // Adiciona a nova sala à lista
              var newSala = data["novo_sala"];
              var newRow = `
              <tr id="sala${newSala.id}">
                <td class="nowrap">${newSala.referencia}</td>
                <td class="nowrap">${newSala.capacidade}</td>
                <td class="nowrap">${newSala.data_criacao}</td>
                <td class="nowrap">
                  <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <button class="btn" data-toggle="modal" data-target="#modalExemplo${newSala.id}">Editar</button>
                    <button class="btn-danger" onclick="eliminarSala(${newSala.id})">Eliminar</button>
                  </div>
                </td>
              </tr>`;

              $("table tbody").append(newRow);

            // Fechar modal e mostrar mensagem de sucesso
            $("#modalExemplo").modal("hide");
            
            Swal.fire(
              '',
              'Sala adicionada com sucesso',
              'success'
            ).then(() => {
              // Recarregar a página para mostrar a nova sala corretamente
              window.location.reload();
            });
          } else {
            Swal.fire(
              '',
              data["texto"] || 'Ocorreu um erro ao adicionar a sala',
              'error'
            );
          }
        }, beforeSend: function(xhr){
          $("#err").html("" +
            "" +
            "<div align='center' class='p-3'>" +
            "<h5>Carregando...</h5>" +
            "</div>" +
            "");
        }, error: function(xhr){
          $("#err").html("" +
            "" +
            "<div align='center' class='p-3'>" +
            "<h5>Ocorreu um erro</h5>" +
            "<p class='text-danger'>Certifica-te que tens acesso a internet</p>" +
            "</div>" +
            "");
        }
      });
    }

    function editarSala(isto,id,e){
      e.preventDefault();
      e.stopPropagation();
      
      var form = $(isto);
      var action = $(isto).attr("action");

      $.ajax({
        type:"POST",
        url: action,
        data: form.serialize(),
        dataType: "json",
        success: function(data){
          console.log("Resposta do servidor:", data); // Para depuração

          if(data["estado"] === "ok"){
              // Atualiza os dados da sala na lista
              var updatedSala = data["sala_atualizado"];
              var updatedRow = `
              <tr id="sala${id}">
                <td class="nowrap">${updatedSala.referencia}</td>
                <td class="nowrap">${updatedSala.capacidade}</td>
                <td class="nowrap">${updatedSala.data_criacao}</td>
                <td class="nowrap">
                  <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <button class="btn" data-toggle="modal" data-target="#modalExemplo${id}">Editar</button>
                    <button class="btn-danger" onclick="eliminarSala(${id})">Eliminar</button>
                  </div>
                </td>
              </tr>`;

              // Encontra o elemento da tabela que corresponde à sala editada e substitui
              $("#sala" + id).replaceWith(updatedRow);

            $("#modalExemplo"+id).modal("hide");

            Swal.fire(
              '',
              'Sala editada com sucesso',
              'success'
            ).then(() => {
              // Recarregar a página para mostrar os dados atualizados
              window.location.reload();
            });
          } else {
            Swal.fire(
              '',
              data["texto"] || 'Ocorreu um erro ao editar a sala',
              'error'
            );
          }
        }, beforeSend: function(xhr){
          $("#err"+id).html("" +
            "" +
            "<div align='center' class='p-3'>" +
            "<h5>Carregando...</h5>" +
            "</div>" +
            "");
        }, error: function(xhr){
          $("#err"+id).html("" +
            "" +
            "<div align='center' class='p-3'>" +
            "<h5>Ocorreu um erro</h5>" +
            "<p class='text-danger'>Certifica-te que tens acesso a internet</p>" +
            "</div>" +
            "");
        }
      });
    }

    function eliminarSala(id){
      Swal.fire({
        title: 'Tens a certeza?',
        text: "Tens a certeza que queres eliminá-la?!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        cancelButtonText: 'Cancelar',
        confirmButtonText: 'Sim, eliminar!'
      }).then((result) => {
        if (result.value) {
          $.ajax({
            type:"POST",
            url: "./acoes/eliminar_sala.php",
            data: "id="+id,
            dataType: "json",
            success: function(data){
              console.log("Resposta do servidor:", data); // Para depuração

              if(data["estado"] === "ok"){
                $("#sala"+id).slideUp("slow");

                Swal.fire(
                  'Eliminado!',
                  'Sala eliminada com sucesso.',
                  'success'
                ).then(() => {
                  // Recarregar a página para atualizar a lista
                  window.location.reload();
                });
              } else {
                Swal.fire(
                  '',
                  data["texto"] || 'Ocorreu um erro ao eliminar a sala',
                  'error'
                );
              }
            }, beforeSend: function(xhr){
              $("#eliminar"+id).html("A eliminar...");
            }, error: function(xhr){
              $("#eliminar"+id).html("Eliminar");

              Swal.fire(
                '',
                "Ocorreu um erro ao tentar eliminar",
                'error'
              );
            }
          });
        }
      });
    }

  </script>



<?php
include "footer.php"
?>