<?php
include "../autoload.php";
$titulo = "Notícias";
$buscaNoticias = utils::buscaNoticias(1,"",100000);

include "head.php";
?>
<main class="ttr-wrapper">
    <div class="container-fluid">
        <div class="db-breadcrumb">
            <h4 class="breadcrumb-title">Notícias</h4>
            <ul class="db-breadcrumb-list">
                <li><a href="#"><i class="fa fa-home"></i>Página Inicial</a></li>
                <li>Notícias</li>
            </ul>
        </div>	
        <div class="row">
            <!-- Your Profile Views Chart -->
            <div class="col-lg-12 m-b30">
                <div class="widget-box">
                    <div class="wc-title">
                        <h4>Notícias</h4>
                    </div>
                    <div class="widget-inner">
                    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalExemplo">Adicionar</button>
                          
                        <div class="table-responsive">
                          <table class="table">
                            <thead class="thead-dark">
                                <tr>
                                <th scope="col">Foto</th>
                                <th scope="col">Título</th>
                                <th scope="col">Data de criação</th>
                                <th scope="col">Acções</th>
                                </tr>
                            </thead>
                            <tbody>
                              <?php
                                foreach($buscaNoticias["data"] as $c){
                                    $noticia = new Noticias($c["id"]);
                                    ?>
                                      <tr id=noticia<?php echo $noticia->id; ?>>
                                          <td class="nowrap"><img width="50" height="50" src="<?php echo $noticia->foto; ?>" class="rounded "></td>
                                          <td class="nowrap"><?php echo $noticia->titulo; ?></td>
                                          <td class="nowrap"><?php echo $noticia->data_criacao; ?></td>
                                          <td class="nowrap">
                                              <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                  <button class="btn-info" data-toggle="modal" data-target="#modalExemploView-<?php echo $noticia->id; ?>">Ver mais</button>

                                                  <button class="btn" data-toggle="modal" data-target="#modalExemploEditar-<?php echo $noticia->id; ?>">Editar</button>
                                                  <button class="btn-danger" onclick="eliminarNoticia(<?php echo $noticia->id; ?>)">Eliminar</button>
                                              </div>
                                          </td>
                                      </tr>

                                     

                                      <!-- Modal de editar notícias -->
                                      <div class="modal fade" id="modalExemploEditar-<?php echo $noticia->id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                      <div class="modal-dialog modal-lg" role="document">
                                          <div class="modal-content">
                                          <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabel<?php echo $noticia->id; ?>">Editar notícia: <?php echo $noticia->titulo; ?></h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                              <span aria-hidden="true">&times;</span>
                                              </button>
                                          </div>
                                          <form onsubmit="editarNoticia(this,<?php echo $noticia->id; ?>,event)" class="edit-profile m-b30" method="POST" action="./acoes/editar_noticia.php" enctype="multipart/form-data">
                                              <div class="modal-body">
                                                  <div class="">
                                                      <div class="form-group row">
                                                          <label class="col-sm-2 col-form-label">Título</label>
                                                          <div class="col-sm-7">
                                                              <input class="form-control" value="<?php echo $noticia->titulo; ?>" type="text" name="titulo" required>
                                                          </div>
                                                      </div>
                                                      <div class="form-group row">
                                                          <label class="col-sm-2 col-form-label">Descrição</label>
                                                          <div class="col-sm-7">
                                                              <textarea class="form-control" name="descricao" rows="5" required><?php echo $noticia->descricao; ?></textarea>
                                                          </div>
                                                      </div>
                                                      <div class="form-group row">
                                                          <label class="col-sm-2 col-form-label">Foto</label>
                                                          <div class="col-sm-7">
                                                              <input type="file" value="<?php echo $noticia->foto; ?>" class="form-control" name="foto">
                                                          </div>
                                                      </div>

                                                      <input type="hidden" name="id" value="<?php echo $noticia->id; ?>">
                                                
                                                  </div>
                                                  <div class="modal-footer">
                                                      <button type="submit" class="btn btn-primary">Atualizar</button>
                                                      <button type="button" class="btn-secondry" data-dismiss="modal">Fechar</button>
                                                  </div>
                                              </div>
                                          </form>
                                      </div>
                                      </div>


                                       <!-- Modal de ver notícias -->
                                       <div class="modal fade" id="modalExemploView-<?php echo $noticia->id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                      <div class="modal-dialog modal-lg" role="document">
                                          <div class="modal-content">
                                          <div class="modal-header">
                                              <h5 class="modal-title" id="exampleModalLabelVer<?php echo $noticia->id; ?>">Ver mais</h5>
                                              <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                              <span aria-hidden="true">&times;</span>
                                              </button>
                                          </div>
                                            <div class="modal-body">
                                                <div class="">
                                                  <div class="media">
                                                    <img class="mr-3" width="100" height="100" style="object-fit: cover;" class="rounded" src="<?php echo $noticia->foto; ?>" alt="Generic placeholder image">
                                                    <div class="media-body">
                                                      <h5 class="mt-0"><?php echo $noticia->titulo; ?></h5>
                                                      <?php echo $noticia->descricao; ?>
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


    <!-- Modal de adicionar cursos -->
    <div class="modal fade" id="modalExemplo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Adicionar notícia</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
            <span aria-hidden="true">&times;</span>
            </button>
        </div>
        <form onsubmit="adicionarNoticia(this,event)" class="edit-profile m-b30" method="POST" action="./acoes/adicionar_noticia.php" enctype="multipart/form-data">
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



    function adicionarNoticia(isto,e){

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

              // Adiciona o novo produto à lista
              var newNoticia = data["nova_noticia"];
              var newRow = `
              <tr>
                <th class="nowrap"><img width="20" height="20" src="${newNoticia.foto}" class="circle-rounded"></th>
                <td class="nowrap">${newNoticia.titulo}</td>
                <td class="nowrap">${newNoticia.data_criacao}</td>
                <td class="nowrap">
                  <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <button class="btn" data-target="#modal-defaultEdit${newNoticia.id}">Editar</button>
                    <button class="btn-danger" onclick="eliminarCurso(${newNoticia.id})">Eliminar</button>
                  </div>
                </td>
              </tr>`;

              $("table tbody").append(newRow);

            Swal.fire(
              '',
              'Notícia adicionada com sucesso',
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

    function editarNoticia(isto,id,e){

     
      var form = $(isto);
      var action = $(isto).attr("action");
      var formData = new FormData(isto)

      $.ajax({
        type:"POST",
        url: action,
        data: formData,
        processData: false,
        contentType: false,
        dataType: "json",
        success: function(data){

          if(data["estado"] === "ok"){


              // Atualiza os dados do produto na lista
              var updatedNoticia = data["noticia_atualizada"];
              var updatedRow = `
              <tr>
                <th scope="row" class="nowrap">${updatedNoticia.titulo}</th>
                <td class="nowrap">${updatedNoticia.foto}</td>
                <td class="nowrap">${updatedSala.descricao}</td>
                <td class="nowrap">
                  <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <button class="btn" data-target="#modal-defaultEdit${updatedNoticia.id}">Editar</button>
                    <button class="btn-danger" onclick="eliminarCurso(${updatedNoticia.id})">Eliminar</button>
                  </div>
                </td>
              </tr>`;

              // Encontra o elemento da tabela que corresponde ao produto editado e substitui-o
              $("#noticia" + id).replaceWith(updatedRow)

            //$("#modalExemplo"+id).modal("hide");

            Swal.fire(
              '',
              'Noticia editado com sucesso',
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




    function eliminarNoticia(id){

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
            url: "./acoes/eliminar_noticia.php",
            data: "id="+id,
            dataType: "json",
            success: function(data){


              if(data["estado"] === "ok"){

                $("#curso"+id).slideUp("slow");

                Swal.fire(
                  'Eliminado!',
                  'Noticia eliminado com sucesso.',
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