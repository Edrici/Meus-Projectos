<?php
include "../autoload.php";
$titulo = "Eventos";
$buscaEventos = utils::buscaEventos(1,"",100000);

include "head.php";
?>
<main class="ttr-wrapper">
    <div class="container-fluid">
        <div class="db-breadcrumb">
            <h4 class="breadcrumb-title">Eventos</h4>
            <ul class="db-breadcrumb-list">
                <li><a href="#"><i class="fa fa-home"></i>Página Inicial</a></li>
                <li>Eventos</li>
            </ul>
        </div>	
        <div class="row">
            <!-- Your Profile Views Chart -->
            <div class="col-lg-12 m-b30">
                <div class="widget-box">
                    <div class="wc-title">
                        <h4>Eventos</h4>
                    </div>
                    <div class="widget-inner">
                    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalExemplo">Adicionar</button>
                          
                        <div class="table-responsive">
                          <table class="table">
                            <thead class="thead-dark">
                                <tr>
                                <th scope="col">Foto</th>
                                <th scope="col">Título</th>
                                <th scope="col">Data de realização</th>
                                <th scope="col">Data de criação</th>
                                <th scope="col">Local</th>
                                <th scope="col">Acções</th>
                                </tr>
                            </thead>
                            <tbody>
                              <?php
                                foreach($buscaEventos["data"] as $c){
                                    $eventos = new Eventos($c["id"]);
                                    ?>
                                      <tr id=eventos<?php echo $eventos->id; ?>>
                                          <td class="nowrap"><img width="50" height="50" src="<?php echo $eventos->foto; ?>" class="rounded "></td>
                                          <td class="nowrap"><?php echo $eventos->titulo; ?></td>
                                          <td class="nowrap"><?php echo date("d/m ", strtotime($eventos->data)); ?></td>
                                          <td class="nowrap"><?php echo date("d/m/Y ", strtotime($eventos->data_criacao)); ?></td>
                                          <td class="nowrap"><?php echo $eventos->local; ?></td>
                                          <td class="nowrap">
                                              <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                  <button class="btn-info" data-toggle="modal" data-target="#modalExemploView-<?php echo $eventos->id; ?>">Ver mais</button>

                                                  <button class="btn" data-toggle="modal" data-target="#modalExemploEditar-<?php echo $eventos->id; ?>">Editar</button>
                                                  <button class="btn-danger" onclick="eliminarEvento(<?php echo $eventos->id; ?>)">Eliminar</button>
                                              </div>
                                          </td>
                                      </tr>

                                     

                                      <!-- Modal de editar eventos -->
                                      <div class="modal fade" id="modalExemploEditar-<?php echo $eventos->id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                      <div class="modal-dialog modal-lg" role="document">
                                          <div class="modal-content">
                                          <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabel<?php echo $eventos->id; ?>">Editar eventos: <?php echo $eventos->titulo; ?></h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                              <span aria-hidden="true">&times;</span>
                                              </button>
                                          </div>
                                          <form onsubmit="editarEvento(this,<?php echo $eventos->id; ?>,event)" class="edit-profile m-b30" method="POST" action="./acoes/editar_evento.php" enctype="multipart/form-data">
                                              <div class="modal-body">
                                                  <div class="">
                                                      <div class="form-group row">
                                                          <label class="col-sm-2 col-form-label">Título</label>
                                                          <div class="col-sm-7">
                                                              <input class="form-control" value="<?php echo $eventos->titulo; ?>" type="text" name="titulo" required>
                                                          </div>
                                                      </div>
                                                      <div class="form-group row">
                                                          <label class="col-sm-2 col-form-label">Descrição</label>
                                                          <div class="col-sm-7">
                                                              <textarea class="form-control" name="descricao" rows="5" required><?php echo $eventos->descricao; ?></textarea>
                                                          </div>
                                                      </div>
                                                      <div class="form-group row">
                                                          <label class="col-sm-2 col-form-label">Foto</label>
                                                          <div class="col-sm-7">
                                                              <!-- Campo para enviar nova foto -->
                                                              <input type="file" class="form-control" name="foto">
                                                              <!-- Mostrar imagem atual -->
                                                              <?php if (!empty($eventos->foto)) : ?>
                                                                  <small class="form-text text-muted mt-2">Foto atual:</small>
                                                                  <img src="<?php echo $eventos->foto; ?>" alt="Foto do evento" style="max-height: 50px; margin-top: 5px;">
                                                              <?php endif; ?>
                                                          </div>
                                                      </div>

                                                      <div class="form-group row">
                                                          <label class="col-sm-2 col-form-label">Local</label>
                                                          <div class="col-sm-7">
                                                              <input type="text" value="<?php echo $eventos->local; ?>" class="form-control" name="local">
                                                          </div>
                                                      </div>
                                                      <div class="form-group row">
                                                          <label class="col-sm-2 col-form-label">Data</label>
                                                          <div class="col-sm-7">
                                                              <input type="date" value="<?php echo $eventos->data; ?>" class="form-control" name="data">
                                                          </div>
                                                      </div>
                                                      <div class="form-group row">
                                                          <label class="col-sm-2 col-form-label">Hora de início</label>
                                                          <div class="col-sm-7">
                                                              <input type="time" value="<?php echo $eventos->hora_inicio; ?>" class="form-control" name="hora_inicio">
                                                          </div>
                                                      </div>
                                                      <div class="form-group row">
                                                          <label class="col-sm-2 col-form-label">Hora de término</label>
                                                          <div class="col-sm-7">
                                                              <input type="time" value="<?php echo $eventos->hora_termino; ?>" class="form-control" name="hora_termino">
                                                          </div>
                                                      </div>

                                                      <input type="hidden" name="id" value="<?php echo $eventos->id; ?>">
                                                
                                                  </div>
                                                  <div class="modal-footer">
                                                      <button type="submit" class="btn btn-primary">Atualizar</button>
                                                      <button type="button" class="btn-secondry" data-dismiss="modal">Fechar</button>
                                                  </div>
                                              </div>
                                          </form>
                                      </div>
                                      </div>


                                       <!-- Modal de ver eventos -->
                                       <div class="modal fade" id="modalExemploView-<?php echo $eventos->id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                      <div class="modal-dialog modal-lg" role="document">
                                          <div class="modal-content">
                                          <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabelVer<?php echo $eventos->id; ?>">Ver mais</h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                              <span aria-hidden="true">&times;</span>
                                              </button>
                                          </div>
                                            <div class="modal-body">
                                                <div class="">
                                                  <div class="media">
                                                    <img class="mr-3" width="100" height="100" style="object-fit: cover;" class="rounded" src="<?php echo $eventos->foto; ?>" alt="Generic placeholder image">
                                                    <div class="media-body">
                                                      <h5 class="mt-0"><?php echo $eventos->titulo; ?></h5>
                                                      <?php echo $eventos->descricao; ?>
                                                    </div>
                                                  </div>
                                              
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Atualizar</button>
                                                    <button type="button" class="btn-secondry" data-dismiss="modal">Fechar</button>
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
            <!-- Your Profile Views Chart END-->
        </div>
    </div>


    <!-- Modal de adicionar eventos -->
    <div class="modal fade" id="modalExemplo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Adicionar eventos</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form onsubmit="adicionarEvento(this,event)" class="edit-profile m-b30" method="POST" action="./acoes/adicionar_evento.php" enctype="multipart/form-data">
            <div class="modal-body">
                <div class="">
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Título</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" name="titulo" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Descrição</label>
                        <div class="col-sm-7">
                            <textarea class="form-control" name="descricao" rows="5" required></textarea>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Foto</label>
                        <div class="col-sm-7">
                            <input type="file" class="form-control" name="foto" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Local</label>
                        <div class="col-sm-7">
                            <input class="form-control" type="text" name="local" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Data</label>
                        <div class="col-sm-7">
                            <input type="date" name="data" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Hora de início</label>
                        <div class="col-sm-7">
                            <input type="time" name="hora_inicio" required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label">Hora de término</label>
                        <div class="col-sm-7">
                            <input type="time" name="hora_termino" required>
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


</main>

<script>



    function adicionarEvento(isto,e){

      e.preventDefault();
      e.stopPropagation();

      var form = $(isto);
      var action = $(isto).attr("action");
      var formData = new FormData(isto);

      $.ajax({
        type: "POST",
        url: action,
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function(data){

          if(data["estado"] === "ok"){

              $(isto).find("input, select, textarea").val("");


              // Adiciona no evento
              var newEvento = data["evento_atualizado"];
              var newRow = `
              <tr>
                <th class="nowrap"><img src="${newEvento.foto}" class="circle-rounded"></th>
                <td class="nowrap">${newEvento.titulo}</td>
                <td class="nowrap">${newEvento.local}</td>
                <td class="nowrap">${newEvento.data}</td>
                <td class="nowrap">${newEvento.data_criacao}</td>
                <td class="nowrap">
                  <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <button class="btn" data-target="#modal-defaultEdit${newEvento.id}">Editar</button>
                    <button class="btn-danger" onclick="eliminarCurso(${newEvento.id})">Eliminar</button>
                  </div>
                </td>
              </tr>`;

              $("table tbody").append(newRow);

            Swal.fire(
              '',
              'Evento adicionado com sucesso',
              'success'
            );

          } else {

            Swal.fire(
              '',
              data["texto"],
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

    function editarEvento(isto,id,e){

      var form = $(isto);
      var action = $(isto).attr("action");
      var formData = new FormData(isto);

      $.ajax({
        type:"POST",
        url: action,
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function(data){


          if(data["estado"] === "ok"){


              // Atualiza os dados do evento na lista
              var updatedEvento = data["evento_atualizado"];
              var updatedRow = `
              <tr>
                <th scope="row" class="nowrap">${updatedEvento.titulo}</th>
                <td class="nowrap">${updatedEvento.foto}</td>
                <td class="nowrap">${updatedEvento.data}</td>
                <td class="nowrap">${updatedEvento.descricao}</td>
                <td class="nowrap">
                  <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <button class="btn" data-target="#modal-defaultEdit${updatedEvento.id}">Editar</button>
                    <button class="btn-danger" onclick="eliminarCurso(${updatedEvento.id})">Eliminar</button>
                  </div>
                </td>
              </tr>`;

              // Encontra o elemento da tabela que corresponde ao produto editado e substitui-o
              $("#evento" + id).replaceWith(updatedRow)

            //$("#modalExemplo"+id).modal("hide");

            Swal.fire(
              '',
              'Evento editado com sucesso',
              'success'
            );

          } else {

            Swal.fire(
              '',
              data["texto"],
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




    function eliminarEvento(id){

      Swal.fire({
        title: 'Tens a certeza?',
        text: "Tens a certeza que queres eliminá-lo?!",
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
            url: "./acoes/eliminar_evento.php",
            data: "id="+id,
            dataType: "json",
            success: function(data){


              if(data["estado"] === "ok"){

                $("#evento"+id).slideUp("slow");

                Swal.fire(
                  'Eliminado!',
                  'Evento eliminado com sucesso.',
                  'success'
                )

              } else {

                Swal.fire(
                  '',
                  data["texto"],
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