<?php
include "../autoload.php";
$titulo = "Cursos";
include "head.php";

$buscaCursos = utils::buscaCursos(1,"",100000);

?>
<main class="ttr-wrapper">
    <div class="container-fluid">
        <div class="db-breadcrumb">
            <h4 class="breadcrumb-title">Cursos</h4>
            <ul class="db-breadcrumb-list">
                <li><a href="#"><i class="fa fa-home"></i>Página Inicial</a></li>
                <li>Cursos</li>
            </ul>
        </div>	
        <div class="row">
            <!-- Your Profile Views Chart -->
            <div class="col-lg-12 m-b30">
                <div class="widget-box">
                    <div class="wc-title">
                        <h4>Cursos</h4>
                    </div>
                    <div class="widget-inner">

                    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalExemplo">Adicionar</button>
                        
                    <div class="table-responsive">
                      <table class="table">
                        <thead class="thead-dark">
                            <tr>
                            <th scope="col">Foto</th>
                            <th scope="col">Nome</th>
                            <th scope="col">Área</th>
                            <th scope="col">Sigla</th>
                            <th scope="col">Data de criação</th>
                            <th scope="col">Acções</th>
                            </tr>
                        </thead>
                        <tbody>

                        <?php
                            foreach($buscaCursos["data"] as $c){
                                $curso = new Curso($c["id"]);

                                ?>
                                    <tr id=curso<?php echo $curso->id; ?>>
                                        <td scope="row" class="nowrap">
                                            <img src="<?php echo $curso->foto; ?>" alt="" class="rounded-circle" width="50px" height="50px">
                                        </td>
                                        <td class="nowrap"><?php echo $curso->nome; ?></td>
                                        <td class="nowrap"><?php echo $curso->campo_area; ?></td>
                                        <td class="nowrap"><?php echo $curso->sigla; ?></td>
                                        <td class="nowrap"><?php echo $curso->data_criacao; ?></td>
                                        <td class="nowrap">
                                            <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                <button class="btn" data-toggle="modal" data-target="#modalExemplo<?php echo $curso->id; ?>">Editar</button>
                                                <button class="btn-danger" onclick="eliminarCurso(<?php echo $curso->id; ?>)">Eliminar</button>
                                            </div>
                                        </td>
                                    </tr>


                                    <div class="modal fade" id="modalExemplo<?php echo $curso->id; ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel<?php echo $curso->id; ?>">Editar curso: <?php echo $curso->nome; ?></h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                                <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <form onsubmit="editarCurso(this,<?php echo $curso->id; ?>,event)" class="edit-profile m-b30" method="post" action="./acoes/editar_curso.php" enctype="multipart/form-data">
                                                <div class="modal-body">
                                                    <div class="">
                                                        <div class="form-group row">
                                                            <label class="col-sm-2 col-form-label">Nome</label>
                                                            <div class="col-sm-7">
                                                                <input class="form-control" type="text" name="nome" value="<?php echo $curso->nome; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-sm-2 col-form-label">Sigla</label>
                                                            <div class="col-sm-7">
                                                                <input class="form-control" type="text" name="sigla"  value="<?php echo $curso->sigla; ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-sm-2 col-form-label">Área</label>
                                                            <div class="col-sm-7">
                                                                <input class="form-control" value="<?php echo $curso->campo_area; ?>" type="text" name="campo_area">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-sm-2 col-form-label">Foto</label>
                                                            <div class="col-sm-7">
                                                                <input value="<?php echo $curso->foto; ?>" class="form-control" type="file" name="foto">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-sm-2 col-form-label">Descrição</label>
                                                            <div class="col-sm-7">
                                                                 <textarea class="form-control" name="descricao" ><?php echo $curso->descricao;?></textarea>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                    <input type="hidden" name="id" value="<?php echo $curso->id; ?>">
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
                    <h5 class="modal-title" id="exampleModalLabel">Adicionar curso</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form onsubmit="adicionarCurso(this,event)" class="edit-profile m-b30" method="post" action="./acoes/adicionar_curso.php" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="">
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Nome</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="text" name="nome">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Sigla</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="text" name="sigla">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Área</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="text" name="campo_area">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Foto</label>
                                <div class="col-sm-7">
                                    <input class="form-control" type="file" name="foto">
                                </div>
                            </div>
                            <div class="form-group row">
                                <label class="col-sm-2 col-form-label">Descrição</label>
                                <div class="col-sm-7">
                                    <textarea class="form-control" name="descricao"></textarea>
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
    function adicionarCurso(isto,e){
      e.preventDefault();
      e.stopPropagation();

      var form = $(isto);
      var action = $(isto).attr("action");
      
      // Show loading indicator
      Swal.fire({
        title: 'A processar...',
        text: 'Aguarde enquanto o curso é adicionado',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });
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
              // Limpar o formulário e fechar o modal
              $(isto).find("input, select, textarea").val("");
              $("#modalExemplo").modal("hide");

              // Mostrar mensagem de sucesso
              Swal.fire({
                title: 'Sucesso!',
                text: data["texto"] || 'Curso adicionado com sucesso!',
                icon: 'success',
                confirmButtonText: 'OK'
              }).then((result) => {
                // Recarregar a página após clicar em OK
                if (result.isConfirmed) {
                  window.location.reload();
                } else {
                  // Caso seja fechado de outra forma, também recarrega
                  window.location.reload();
                }
              });

          } else {
            Swal.fire({
              title: 'Erro!',
              text: data["texto"] || 'Ocorreu um erro ao adicionar o curso',
              icon: 'error',
              confirmButtonText: 'OK'
            });
          }
        },
        error: function(xhr, status, error){
          console.error("Erro AJAX:", error);
          console.log("Resposta bruta:", xhr.responseText); // Adicionado para debug
          Swal.fire({
            title: 'Erro!',
            text: 'Ocorreu um erro na conexão. Verifique sua internet.',
            icon: 'error',
            confirmButtonText: 'OK'
          });
        }
      });
    }

    function editarCurso(isto,id,e){
      e.preventDefault();
      e.stopPropagation();

      var form = $(isto);
      var action = $(isto).attr("action");
      
      // Show loading indicator
      Swal.fire({
        title: 'A processar...',
        text: 'Aguarde enquanto o curso é atualizado',
        allowOutsideClick: false,
        didOpen: () => {
          Swal.showLoading();
        }
      });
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
              // Fechar o modal de edição
              $(`#modalExemplo${id}`).modal("hide");
              // Remover o modal de edição para evitar duplicação
              $(`#modalExemplo${id}`).remove();
              
              // Mostrar mensagem de sucesso
              Swal.fire({
                title: 'Sucesso!',
                text: data["texto"] || 'Curso atualizado com sucesso!',
                icon: 'success',
                confirmButtonText: 'OK'
              }).then((result) => {
                // Recarregar a página após clicar em OK
                if (result.isConfirmed) {
                  window.location.reload();
                } else {
                  // Caso seja fechado de outra forma, também recarrega
                  window.location.reload();
                }
              });
          } else {
            Swal.fire({
              title: 'Erro!',
              text: data["texto"] || 'Ocorreu um erro ao editar o curso',
              icon: 'error',
              confirmButtonText: 'OK'
            });
          }
        },
        error: function(xhr, status, error){
          console.error("Erro AJAX:", error);
          console.log("Resposta bruta:", xhr.responseText); // Adicionado para debug
          
          let errorMsg = 'Ocorreu um erro na conexão. Verifique sua internet.';
          try {
            // Tenta analisar a resposta como JSON
            const response = JSON.parse(xhr.responseText);
            if (response && response.texto) {
              errorMsg = response.texto;
            }
          } catch (e) {
            console.error("Erro ao analisar resposta JSON:", e);
          }
          
          Swal.fire({
            title: 'Erro!',
            text: errorMsg,
            icon: 'error',
            confirmButtonText: 'OK'
          });
        }
      });
    }

    function eliminarCurso(id){
      // Certificar-se que o ID é um número
      id = parseInt(id);
      
      // Verificar se o ID foi passado corretamente
      console.log("ID do curso a eliminar:", id);
      
      // Mostrar todos os parâmetros disponíveis
      console.log("Elemento que chamou a função:", this);
      
      if (!id || isNaN(id)) {
        console.error("ERRO: ID inválido!", id);
        Swal.fire({
          title: 'Erro!',
          text: 'ID do curso inválido: ' + id,
          icon: 'error',
          confirmButtonText: 'OK'
        });
        return;
      }
      
      Swal.fire({
        title: 'Tens a certeza?',
        text: "Não poderás recuperar este curso!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sim, eliminar!',
        cancelButtonText: 'Cancelar'
      }).then((result) => {
        if (result.isConfirmed) {
          console.log("Usuário confirmou a eliminação do curso ID:", id);
          
          // Mostrar indicador de carregamento
          Swal.fire({
            title: 'A processar...',
            text: 'Aguarde enquanto o curso é eliminado',
            allowOutsideClick: false,
            didOpen: () => {
              Swal.showLoading();
            }
          });
          
          // Método alternativo: enviar dados com $.post
          $.post("./acoes/eliminar_curso.php", {id: id})
            .done(function(response) {
              console.log("Resposta bruta do servidor:", response);
              
              // Tentar interpretar a resposta como JSON
              var data;
              try {
                // Se a resposta já for um objeto (jQuery pode ter feito o parsing)
                if (typeof response === 'object') {
                  data = response;
                  console.log("Resposta já é um objeto:", data);
                } else {
                  data = JSON.parse(response);
                  console.log("Resposta convertida para objeto:", data);
                }
              } catch (e) {
                console.error("Erro ao analisar resposta JSON:", e);
                console.log("Resposta original (texto):", response);
                
                // Tentativa de recuperação: mostrar a resposta bruta
                Swal.fire({
                  title: 'Erro no processamento!',
                  html: 'Resposta do servidor não pôde ser interpretada:<br><pre>' + response + '</pre>',
                  icon: 'error',
                  confirmButtonText: 'OK'
                });
                return;
              }
              
              // Mostrar informações de depuração no console
              if (data.debug_info) {
                console.log("Informações de depuração do servidor:", data.debug_info);
              }
              
              if (data && data.estado === "ok") {
                Swal.fire({
                  title: 'Eliminado!',
                  text: data.texto || 'O curso foi eliminado com sucesso.',
                  icon: 'success',
                  confirmButtonText: 'OK'
                }).then(() => {
                  // Recarregar a página após clicar em OK
                  window.location.reload();
                });
              } else {
                let mensagemErro = data.texto || 'Erro ao eliminar o curso';
                if (data.detalhes) {
                  mensagemErro += '\n' + data.detalhes;
                }
                
                Swal.fire({
                  title: 'Erro!',
                  text: mensagemErro,
                  icon: 'error',
                  confirmButtonText: 'OK'
                });
              }
            })
            .fail(function(xhr, status, error) {
              console.error("Erro AJAX:", error);
              console.log("Status HTTP:", status);
              console.log("Resposta bruta:", xhr.responseText);
              console.log("Objeto xhr completo:", xhr);
              
              Swal.fire({
                title: 'Erro na conexão!',
                html: 'Ocorreu um erro na conexão com o servidor.<br>Detalhes: ' + error,
                icon: 'error',
                confirmButtonText: 'OK'
              });
            });
        }
      });
    }
</script>

<?php
include "footer.php"
?>