<?php
include "../autoload.php";
$titulo = "Funcionario";
include "head.php";

$buscaFuncionarios = utils::buscaFuncionario(1,"",100000);

?>
<main class="ttr-wrapper">
    <div class="container-fluid">
        <div class="db-breadcrumb">
            <h4 class="breadcrumb-title">Funcionarios</h4>
            <ul class="db-breadcrumb-list">
                <li><a href="#"><i class="fa fa-home"></i>Página Inicial</a></li>
                <li>Funcionarios</li>
            </ul>
        </div>	
        <div class="row">
            <!-- Your Profile Views Chart -->
            <div class="col-lg-12 m-b30">
                <div class="widget-box">
                    <div class="wc-title">
                        <h4>Funcionários</h4>
                    </div>
                    <div class="widget-inner">

                    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalExemplo">Adicionar</button>
                        
                    <div class="table-responsive">
                      <table class="table">
                        <thead class="thead-dark">
                            <tr>
                            <th scope="col">Nº agente</th>
                            <th scope="col">Nome</th>
                            <th scope="col">Cargo</th>
                            <th scope="col">Telefone</th>
                            <th scope="col">Data de Criação</th>
                            <th scope="col">Ações</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php
                            foreach($buscaFuncionarios["data"] as $s){
                                $funcionario = new Funcionario($s["id"]);
                                $pessoa = new Pessoa($funcionario->pessoa_id);

                                ?>
                                    <tr id=funcionario<?php echo $funcionario->id; ?>>
                                        <td class="nowrap"><?php echo $funcionario->num_agente; ?></td>
                                        <td class="nowrap"><?php echo $pessoa->nome; ?></td>
                                        <td class="nowrap"><?php echo $funcionario->cargo; ?></td>
                                        <td class="nowrap"><?php echo $pessoa->telefone; ?></td>
                                        <td class="nowrap"><?php echo date("d/m/Y ", strtotime($funcionario->data_criacao)); ?></td>
                                        <td class="nowrap">
                                            <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                <button class="btn" data-toggle="modal" data-target="#modalExemplo<?php echo $funcionario->id; ?>">Editar</button>
                                                <button class="btn-danger" onclick="eliminarFuncionario(<?php echo $funcionario->id; ?>)">Eliminar</button>
                                            </div>
                                        </td>
                                    </tr>

                                    <!-- Modal de adicionar cursos -->
                                    <div class="modal fade" id="modalExemplo<?php echo $funcionario->id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="exampleModalLabel">Editar Funcionário: <?php echo $pessoa->nome; ?></h5>
                                            <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                            <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <form onsubmit="editarFuncionario(this,<?php echo $funcionario->id; ?>,event)" class="edit-profile m-b30" method="POST" action="./acoes/editar_funcionario.php">
                                            <div class="modal-body">
                                                <div class="">
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Número de agente</label>
                                                        <div class="col-sm-7">
                                                            <input value="<?php echo $funcionario->num_agente; ?>" class="form-control" type="number" name="num_agente">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Nome</label>
                                                        <div class="col-sm-7">
                                                            <input value="<?php echo $pessoa->nome; ?>" class="form-control" type="text" name="nome">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Número B.I</label>
                                                        <div class="col-sm-7">
                                                            <input value="<?php echo $pessoa->num_bi; ?>" class="form-control" type="text" name="num_bi" maxlength="14">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Cargo</label>
                                                        <div class="col-sm-7">
                                                            <input value="<?php echo $funcionario->cargo; ?>" class="form-control" type="text" name="cargo">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Data de Nascimento</label>
                                                        <div class="col-sm-7">
                                                            <input value="<?php echo $pessoa->data_nascimento; ?>" class="form-control" type="date" name="data_nascimento">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Endereço</label>
                                                        <div class="col-sm-7">
                                                            <input value="<?php echo $pessoa->endereco; ?>" class="form-control" type="text" name="endereco">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Telefone</label>
                                                        <div class="col-sm-7">
                                                            <input value="<?php echo $pessoa->telefone; ?>" class="form-control" type="number" name="telefone">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                    <label class="col-sm-2 col-form-label">Gênero</label>
                                                      <div class="col-sm-7">
                                                            <select name="genero" id="" class="form-control">
                                                                <option value="#">Seleciona um gênero</option>
                                                                <option <?php if($pessoa->genero == 0){ echo "selected"; } ?> value="0">Masculino</option>
                                                                <option <?php if($pessoa->genero == 1){ echo "selected"; } ?> value="1">Femenino</option>
                                                            </select>
                                                      </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Email</label>
                                                        <div class="col-sm-7">
                                                            <input value="<?php echo $pessoa->email; ?>" class="form-control" type="email" name="email">
                                                        </div>
                                                    </div>
                                                    <div class="form-group row">
                                                        <label class="col-sm-2 col-form-label">Nome do utilizador</label>
                                                        <div class="col-sm-7">
                                                            <input value="<?php echo $funcionario->buscaNomeUsuario(); ?>" class="form-control" type="text" name="usuario">
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="id" value="<?php echo $funcionario->id; ?>">
                                                    <input type="hidden" name="pessoa_id" value="<?php echo $funcionario->pessoa_id; ?>">

                                                </div>
                                                <div class="modal-footer">
                                                  <button type="submit" class="btn btn-primary">Guardar</button>
                                                    <button type="button" class="btn-secondry" data-dismiss="modal">Fechar</button>
                                                </div>
                                            </div>
                                        </form>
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
                    <h5 class="modal-title" id="exampleModalLabel">Adicionar Funcionário</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form onsubmit="adicionarFuncionario(this,event)" class="edit-profile m-b30" method="POST" action="./acoes/adicionar_funcionario.php">
                    <div class="modal-body">
                        <div class="">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Número de agente</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="number" name="num_agente" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Nome</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="text" name="nome" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Número B.I</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="text" name="num_bi" maxlength="14" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Cargo</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="text" name="cargo" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Data de Nascimento</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="date" name="data_nascimento" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Endereço</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="text" name="endereco" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Telefone</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="number" name="telefone" required>
                                </div>
                            </div>
                            <div class="form-group row">
                            <label class="col-sm-2 col-form-label">Gênero</label>
                              <div class="col-sm-7">
                                    <select name="genero" id="" class="form-control">
                                            <option value="#" required>Seleciona um gênero</option>
                                            <option value="0">Masculino</option>
                                            <option value="1">Femenino</option>
                                    </select>
                              </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Email</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="email" name="email" required>
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Nome do utilizador</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="text" name="usuario" required>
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


    function adicionarFuncionario(isto,e){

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

          if(data["estado"] === "ok"){

              $(isto).find("input, select, textarea").val("");
              // Adiciona o novo produto à lista
              var newFuncionario = data["novo_funcionario"];
              
              
              var newRow = `
              <tr>
                <th class="nowrap">${newFuncionario.num_agente}</th>
                <th class="nowrap">${newFuncionario.nome}</th>
                <td class="nowrap">${newFuncionario.cargo}</td>
                <td class="nowrap">${newFuncionario.telefone}</td>
                <td class="nowrap">${newFuncionario.data_criacao}</td>
                <td class="nowrap">
                  <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <button class="btn" data-target="#modal-defaultEdit${newFuncionario.id}">Editar</button>
                    <button class="btn-danger" onclick="eliminarCurso(${newFuncionario.id})">Eliminar</button>
                  </div>
                </td>
              </tr>`;

              $("table tbody").append(newRow);

            Swal.fire(
              '',
              'Funcionario adicionada com sucesso',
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

    function editarFuncionario(isto,id,e){

      var form = $(isto);
      var action = $(isto).attr("action");

      $.ajax({
        type:"POST",
        url: action,
        data: form.serialize(),
        dataType: "json",
        success: function(data){


          if(data["estado"] === "ok"){


              // Atualiza os dados do funcionario na lista
              var updatedFuncionario = data["funcionario_atualizado"];
              var updatedPessoa = data["pessoa_atualizada"];
              var updatedRow = `
              <tr>
                <td class="nowrap">${updatedFuncionario.num_agente}</td>
                <td class="nowrap">${updatedPessoa.nome}</td>
                <td class="nowrap">${updatedFuncionario.cargo}</td>
                <td class="nowrap">${updatedPessoa.telefone}</td>
                <td class="nowrap">${updatedFuncionario.data_criacao}</td>
                <td class="nowrap">
                  <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <button class="btn" data-target="#modal-defaultEdit${updatedFuncionario.id}">Editar</button>
                    <button class="btn-danger" onclick="eliminarCurso(${updatedFuncionario.id})">Eliminar</button>
                  </div>
                </td>
              </tr>`;

              // Encontra o elemento da tabela que corresponde ao produto editado e substitui-o
              $("#funcionario" + id).replaceWith(updatedRow)

            $("#modalExemplo"+id).modal("hide");

            Swal.fire(
              '',
              'Funcionário editado com sucesso',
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




    function eliminarFuncionario(id){

      Swal.fire({
        title: 'Tens a certeza?',
        text: "Tens a certeza que queres eliminá-lo!?",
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
            url: "./acoes/eliminar_funcionario.php",
            data: "id="+id,
            dataType: "json",
            success: function(data){


              if(data["estado"] === "ok"){

                $("#funcionario"+id).slideUp("slow");

                Swal.fire(
                  'Eliminado!',
                  'Funcionário eliminado com sucesso.',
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