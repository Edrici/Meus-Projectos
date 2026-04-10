<?php
include "../autoload.php";
$titulo = "Testemunho";
include "head.php";

$buscaTestemunho = utils::buscaTestemunho(1, "", 100000);


?>
    <main class="ttr-wrapper">
        <div class="container-fluid">
            <div class="db-breadcrumb">
                <h4 class="breadcrumb-title">Testemunho</h4>
                <ul class="db-breadcrumb-list">
                    <li><a href="#"><i class="fa fa-home"></i>Página Inicial</a></li>
                    <li>Testemunho</li>
                </ul>
            </div>
            <div class="row">
                <!-- Your Profile Views Chart -->
                <div class="col-lg-12 m-b30">
                    <div class="widget-box">
                        <div class="wc-title">
                            <h4>Testemunho</h4>
                        </div>
                        <div class="widget-inner">

                            <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalExemplo">
                                Adicionar
                            </button>

                            <div class="table-responsive">
                                <table class="table">
                                    <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">Foto</th>
                                        <th scope="col">Autor</th>
                                        <th scope="col">Cargo</th>
                                        <th scope="col">Descrição</th>
                                        <th scope="col">Data de criação</th>
                                        <th scope="col">Acções</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    <?php
                                    foreach ($buscaTestemunho["data"] as $s){
                                    $testemunho = new Testemunho($s["id"]);

                                    ?>
                                    <tr id=testemunho<?php echo $testemunho->id; ?>>
                                        <td class="nowrap"><img width="50" height="50"
                                                                src="<?php echo $testemunho->foto; ?>" class="rounded ">
                                        </td>
                                        <td class="nowrap"><?php echo $testemunho->nome_autor; ?></td>
                                        <td class="nowrap"><?php echo $testemunho->cargo; ?></td>
                                        <td class="nowrap"><?php echo $testemunho->descricao; ?></td>
                                        <td class="nowrap"><?php echo $testemunho->data_criacao; ?></td>
                                        <td class="nowrap">
                                            <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                <button class="btn" data-toggle="modal"
                                                        data-target="#modalExemplo<?php echo $testemunho->id; ?>">Editar
                                                </button>
                                                <button class="btn-danger"
                                                        onclick="eliminarTestemunho(<?php echo $testemunho->id; ?>)">
                                                    Eliminar
                                                </button>
                                            </div>
                                        </td>
                                    </tr>


                                    <div class="modal fade" id="modalExemplo<?php echo $testemunho->id; ?>"
                                         tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                                         aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title"
                                                        id="exampleModalLabel<?php echo $testemunho->id; ?>">Editar
                                                        testemunho: <?php echo $testemunho->nome_autor; ?></h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Fechar">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form onsubmit="editarTestemunho(this,<?php echo $testemunho->id; ?>,event)"
                                                      class="edit-profile m-b30" method="post"
                                                      action="./acoes/editar_testemunho.php">
                                                    <div class="modal-body">
                                                        <div class="">
                                                            <div class="form-group row">
                                                                <label class="col-sm-2 col-form-label">Nome do
                                                                    Autor</label>
                                                                <div class="col-sm-7">
                                                                    <input class="form-control" type="text"
                                                                           name="nome_autor"
                                                                           value="<?php echo $testemunho->nome_autor; ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row">
                                                                <label class="col-sm-2 col-form-label">Cargo</label>
                                                                <div class="col-sm-7">
                                                                    <input class="form-control" type="text"
                                                                           name="cargo"
                                                                           value="<?php echo $testemunho->cargo; ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row">
                                                                <label class="col-sm-2 col-form-label">Descrição</label>
                                                                <div class="col-sm-7">
                                                                    <input class="form-control" type="text"
                                                                           name="descricao"
                                                                           value="<?php echo $testemunho->descricao; ?>">
                                                                </div>
                                                            </div>
                                                            <div class="form-group row">
                                                                <label class="col-sm-2 col-form-label">Foto</label>
                                                                <div class="col-sm-7">
                                                                    <input class="form-control" type="file" name="foto"
                                                                           required>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <input type="hidden" name="id"
                                                               value="<?php echo $testemunho->id; ?>">
                                                        <div class="modal-footer" required>
                                                            <button type="submit" class="btn btn-primary">Guardar
                                                            </button>
                                                            <button type="button" class="btn-secondry"
                                                                    data-dismiss="modal">Fechar
                                                            </button>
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

            <!-- Modal de adicionar Testemunho -->
            <div class="modal fade" id="modalExemplo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Adicionar Testemunho</h5>

                            <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form onsubmit="adicionarTestemunho(this,event)" class="edit-profile m-b30" method="POST"
                              action="./acoes/adicionar_testemunho.php">
                            <div class="modal-body">
                                <div class="">
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Nome do Autor</label>
                                        <div class="col-sm-7">
                                            <input class="form-control" type="text" name="nome_autor" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Cargo</label>
                                        <div class="col-sm-7">
                                            <input class="form-control" type="text" name="cargo" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Descrição</label>
                                        <div class="col-sm-7">
                                            <input class="form-control" type="text" name="descricao" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Foto</label>
                                        <div class="col-sm-7">
                                            <input class="form-control" type="file" name="foto" required>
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

        function adicionarTestemunho(isto, e) {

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


                success: function (data) {

                    if (data["estado"] === "ok") {

                        $(isto).find("input, select, textarea").val("");

                        // Adiciona o novo produto à lista
                        var newTestemunho = data["novo_testemunho"];
                        var newRow = `
        <tr>
          <th class="nowrap"><img width="20" height="20" src="${newTestemunho.foto}" class="circle-rounded"></th>
          <td class="nowrap">${newTestemunho.nome_autor}</td>
          <td class="nowrap">${newTestemunho.cargo}</td>
          <td class="nowrap">${newTestemunho.descricao}</td>
          <td class="nowrap">${newTestemunho.data_criacao}</td>
          <td class="nowrap">
            <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
              <button class="btn" data-target="#modal-defaultEdit${newTestemunho.id}">Editar</button>
              <button class="btn-danger" onclick="eliminarCurso(${newTestemunho.id})">Eliminar</button>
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


                }, beforeSend: function (xhr) {

                    $("#err").html("" +
                        "" +
                        "<div align='center' class='p-3'>" +
                        "<h5>Carregando...</h5>" +
                        "</div>" +
                        "");

                }, error: function (xhr) {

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

        function editarTestemunho(isto, id, e) {

            var form = $(isto);
            var action = $(isto).attr("action");

            $.ajax({
                type: "POST",
                url: action,
                data: form.serialize(),
                dataType: "json",
                success: function (data) {


                    if (data["estado"] === "ok") {


                        // Atualiza os dados do produto na lista
                        var updatedTestemunho = data["testemunho_atualizado"];
                        var updatedRow = `
              <tr>
                <th class="nowrap"><img width="20" height="20" src="${newTestemunho.foto}" class="circle-rounded"></th>
                <td class="nowrap">${updatedTestemunho.nome_autor}</td>
                <td class="nowrap">${updatedTestemunho.cargo}</td>
                <td class="nowrap">${updatedTestemunho.descricao}</td>
                <td class="nowrap">${updatedTestemunho.data_criacao}</td>
                <td class="nowrap">
                    <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                    <button class="btn" data-target="#modal-defaultEdit${updatedTestemunho.id}">Editar</button>
                    <button class="btn-danger" onclick="eliminarCurso(${updatedTestemunho.id})">Eliminar</button>
                    </div>
                </td>
                </tr>`;
                        // Encontra o elemento da tabela que corresponde ao produto editado e substitui-o
                        $("#sala" + id).replaceWith(updatedRow)

                        //$("#modalExemplo"+id).modal("hide");

                        Swal.fire(
                            '',
                            'Sala editado com sucesso',
                            'success'
                        );

                    } else {

                        Swal.fire(
                            '',
                            data["texto"],
                            'error'
                        );

                    }


                }, beforeSend: function (xhr) {

                    $("#err" + id).html("" +
                        "" +
                        "<div align='center' class='p-3'>" +
                        "<h5>Carregando...</h5>" +
                        "</div>" +
                        "");

                }, error: function (xhr) {

                    $("#err" + id).html("" +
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


        function eliminarTestemunho(id) {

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
                        type: "POST",
                        url: "./acoes/eliminar_testemunho.php",
                        data: "id=" + id,
                        dataType: "json",
                        success: function (data) {


                            if (data["estado"] === "ok") {

                                $("#testemunho" + id).slideUp("slow");

                                Swal.fire(
                                    'Eliminado!',
                                    'Testemunho eliminado com sucesso.',
                                    'success'
                                )

                            } else {

                                Swal.fire(
                                    '',
                                    data["texto"],
                                    'error'
                                );

                            }


                        }, beforeSend: function (xhr) {

                            $("#eliminar" + id).html("A eliminar...");

                        }, error: function (xhr) {

                            $("#eliminar" + id).html("Eliminar");

                            Swal.fire(
                                '',
                                "Ocorreu um erro ao tentar eliminar",
                                'error'
                            );

                        }
                    });

                }
            })
        }


    </script>


<?php
include "footer.php"
?>