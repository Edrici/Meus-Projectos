<?php

include "../autoload.php";
$titulo = "Turmas";
include "head.php";

$buscaTurma = utils::buscaTurma(1,"",100000);

?>
<main class="ttr-wrapper">
    <div class="container-fluid">
        <!-- Cabeçalho de navegação -->
        <div class="db-breadcrumb">
            <h4 class="breadcrumb-title">Turma</h4>
            <ul class="db-breadcrumb-list">
                <li><a href="#"><i class="fa fa-home"></i>Página Inicial</a></li>
                <li>Turma</li>
            </ul>
        </div>

        <div class="row">
            <!-- Tabela de turmas -->
            <div class="col-lg-12 m-b30">
                <div class="widget-box">
                    <div class="wc-title">
                        <h4>Turmas</h4>
                    </div>
                    <div class="widget-inner">
                        <!-- Botão para abrir modal de adicionar -->
                        <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalExemplo">Adicionar</button>

                        <!-- Tabela de dados -->
                        <div class="table-responsive">
                            <table class="table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">Sigla</th>
                                        <th scope="col">Turno</th>
                                        <th scope="col">Sala</th>
                                        <th scope="col">Curso</th>
                                        <th scope="col">Data de Criação</th>
                                        <th scope="col">Acções</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach($buscaTurma["data"] as $c){
                                        $turma = new Turma($c["id"]);
                                    ?>
                                    <tr id=turma<?php echo $turma->id; ?>>
                                        <td class="nowrap"><?php echo $turma->sigla; ?></td>
                                        <td class="nowrap"><?php echo $turma->turno; ?></td>
                                        <td class="nowrap"><?php echo $turma->buscaSala(); ?></td>
                                        <td class="nowrap"><?php echo $turma->buscaCurso(); ?></td>
                                        <td class="nowrap"><?php echo $turma->data_criacao; ?></td>
                                        <td class="nowrap">
                                            <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                <button class="btn" data-toggle="modal" data-target="#modalExemplo<?php echo $turma->id; ?>">Editar</button>
                                                <button class="btn-danger" onclick="eliminarTurma(<?php echo $turma->id; ?>)">Eliminar</button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Modal de edição -->
                                    <div class="modal fade p" id="modalExemplo<?php echo $turma->id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg " role="document">
                                            <div class="modal-content p-3">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="exampleModalLabel<?php echo $turma->id; ?>">Editar turma: <?php echo $turma->sigla; ?></h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form onsubmit="editarTurma(this,<?php echo $turma->id; ?>,event)" class="edit-profile m-b30 " method="POST" action="./acoes/editar_turma.php">
                                                    <div class="modal-body">
                                                    <div class="">
                                                    <div class="form-group row">
                                                        <!-- Campo Sigla -->
                                                        <div class="form-group row">
                                                                  <label class="col-sm-2 col-form-label">Sigla</label>
                                                                  <div class="col-sm-7">
                                                                      <input class="form-control" type="text" name="sigla" required value="<?php echo $turma->sigla;?>">
                                                                  </div>
                                                          </div>
                                                      </div>
                                                          <!-- Campo Turno -->
                                                          <div class="form-group row">
                                                              <label class="col-sm-2 col-form-label">Turno</label>
                                                              <div class="col-sm-7">
                                                                  <select class="form-control" name="turno" required>
                                                                      <?php $turno_atual = $turma->turno; ?>
                                                                      <option value="Manhã" <?php echo ($turno_atual == 'Manhã') ? 'selected' : ''; ?>>Manhã</option>
                                                                      <option value="Tarde" <?php echo ($turno_atual == 'Tarde') ? 'selected' : ''; ?>>Tarde</option>
                                                                  </select>
                                                              </div>
                                                          </div>
                                                          <!-- Select Sala -->                              
                                                            <div class="form-group row">
                                                                <label class="col-sm-2 col-form-label">Sala</label>
                                                                <div class="col-sm-7">
                                                                    <select name="sala_id" class="form-control" required>
                                                                        <?php 
                                                                            $salas = utils::buscaSala(1, "", 1000);
                                                                            // Armazenar o ID da sala atual
                                                                            $atual_sala_id = $turma->sala_id;
                                                                            foreach($salas['data'] as $sala) { 
                                                                                $selected = ($sala['id'] == $atual_sala_id) ? 'selected' : '';
                                                                        ?>
                                                                            <option value="<?= $sala['id'] ?>" <?= $selected ?>><?= $sala['referencia'] ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                          <!-- Select Curso -->                              
                                                            <div class="form-group row">
                                                                <label class="col-sm-2 col-form-label">Curso</label>
                                                                <div class="col-sm-7">
                                                                    <select name="curso_id" class="form-control" required>
                                                                        <?php 
                                                                            $cursos = utils::buscaCursos(1, "", 1000);
                                                                            // Armazenar o ID do curso atual
                                                                            $atual_curso_id = $turma->curso_id;
                                                                            foreach($cursos['data'] as $curso) { 
                                                                                $selected = ($curso['id'] == $atual_curso_id) ? 'selected' : '';
                                                                        ?>
                                                                            <option value="<?= $curso['id'] ?>" <?= $selected ?>><?= $curso['nome'] ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>                                      
                                                        <input type="hidden" name="id" value="<?php echo $turma->id; ?>">
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary">Guardar</button>
                                                            <button type="button" class="btn-secondry" data-dismiss="modal">Fechar</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <?php } ?>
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
                    <h5 class="modal-title" id="exampleModalLabel">Adicionar turma</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form onsubmit="adicionarTurma(this,event)" class="edit-profile m-b30" method="POST" action="./acoes/adicionar_turma.php">
                    <div class="modal-body">
                        <div class="">
                          
                                <!-- Campo Turno -->
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Sigla</label>
                                    <div class="col-sm-7">
                                        <input class="form-control" type="text" name="sigla" required>
                                    </div>
                                </div>
            
                                <!-- Campo Turno -->
                                <div class="form-group row">
                                    <label class="col-sm-2 col-form-label">Turno</label>
                                    <div class="col-sm-7">
                                        <select class="form-control" name="turno" required>
                                            <option value="">Selecione o turno</option>
                                            <option value="Manhã">Manhã</option>
                                            <option value="Tarde">Tarde</option>
                                        </select>
                                    </div>
                                </div>
                                <!-- Select Sala -->                              
                                  <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Sala</label>
                                      <div class="col-sm-7">
                                          <select name="sala_id" class="form-control" required>
                                              <option value="">Seleciona uma sala</option>
                                              <?php 
                                                  $salas = utils::buscaSala(1, "", 1000);
                                                  foreach($salas['data'] as $sala) { 
                                              ?>
                                                  <option value="<?= $sala['id'] ?>"><?= $sala['referencia'] ?></option>
                                              <?php } ?>
                                          </select>
                                      </div>
                                  </div>
                                <!-- Select Curso -->                              
                                  <div class="form-group row">
                                      <label class="col-sm-2 col-form-label">Curso</label>
                                      <div class="col-sm-7">
                                          <select name="curso_id" class="form-control" required>
                                              <option value="">Seleciona um curso</option>
                                              <?php 
                                                  $cursos = utils::buscaCursos(1, "", 1000);
                                                  foreach($cursos['data'] as $curso) { 
                                              ?>
                                                  <option value="<?= $curso['id'] ?>"><?= $curso['nome'] ?></option>
                                              <?php } ?>
                                          </select>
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


    function adicionarTurma(isto,e){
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
              
              // Adiciona a nova turma à lista
              var newTurma = data["novo_turma"];
              var newRow = `
              <tr id="turma${newTurma.id}">
                <td class="nowrap">${newTurma.sigla}</td>
                <td class="nowrap">${newTurma.turno}</td>
                <td class="nowrap">${newTurma.sala_nome || ''}</td>
                <td class="nowrap">${newTurma.curso_nome || ''}</td>
                <td class="nowrap">${newTurma.data_criacao}</td>
                <td class="nowrap">
                  <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <button class="btn" data-toggle="modal" data-target="#modalExemplo${newTurma.id}">Editar</button>
                    <button class="btn-danger" onclick="eliminarTurma(${newTurma.id})">Eliminar</button>
                  </div>
                </td>
              </tr>`;

              $("table tbody").append(newRow);

            // Fechar modal e mostrar mensagem de sucesso
            $("#modalExemplo").modal("hide");
            
            Swal.fire(
              '',
              'Turma adicionada com sucesso',
              'success'
            ).then(() => {
              // Recarregar a página para mostrar a nova turma corretamente
              window.location.reload();
            });
          } else {
            Swal.fire(
              '',
              data["texto"] || 'Ocorreu um erro ao adicionar a turma',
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

    function editarTurma(isto,id,e){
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
              // Atualiza os dados da turma na lista
              var updatedTurma = data["turma_atualizado"];
              var updatedRow = `
              <tr id="turma${id}">
                <td class="nowrap">${updatedTurma.sigla}</td>
                <td class="nowrap">${updatedTurma.turno}</td>
                <td class="nowrap">${updatedTurma.sala_nome || ''}</td>
                <td class="nowrap">${updatedTurma.curso_nome || ''}</td>
                <td class="nowrap">${updatedTurma.data_criacao}</td>
                <td class="nowrap">
                  <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <button class="btn" data-toggle="modal" data-target="#modalExemplo${id}">Editar</button>
                    <button class="btn-danger" onclick="eliminarTurma(${id})">Eliminar</button>
                  </div>
                </td>
              </tr>`;

              // Encontra o elemento da tabela que corresponde à turma editada e substitui
              $("#turma" + id).replaceWith(updatedRow);

            $("#modalExemplo"+id).modal("hide");

            Swal.fire(
              '',
              'Turma editada com sucesso',
              'success'
            );
          } else {
            Swal.fire(
              '',
              data["texto"] || 'Ocorreu um erro ao editar a turma',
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

      e.preventDefault();
      e.stopPropagation();
    }

    function eliminarTurma(id){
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
            url: "./acoes/eliminar_turma.php",
            data: "id="+id,
            dataType: "json",
            success: function(data){
              console.log("Resposta do servidor:", data); // Para depuração

              if(data["estado"] === "ok"){
                $("#turma"+id).slideUp("slow");

                Swal.fire(
                  'Eliminado!',
                  'Turma eliminada com sucesso.',
                  'success'
                ).then(() => {
                  // Recarregar a página para atualizar a lista
                  window.location.reload();
                });
              } else {
                Swal.fire(
                  '',
                  data["texto"] || 'Ocorreu um erro ao eliminar a turma',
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
include "footer.php";
?>