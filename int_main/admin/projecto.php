<?php
include "../autoload.php";
$titulo = "Projecto";
include "head.php";

$buscaProjecto = utils::buscaProjecto(1, "", 100000);


?>
    <main class="ttr-wrapper">
        <div class="container-fluid">
            <div class="db-breadcrumb">
                <h4 class="breadcrumb-title">Projectos feitos</h4>
                <ul class="db-breadcrumb-list">
                    <li><a href="./"><i class="fa fa-home"></i>Página Inicial</a></li>
                    <li>Projectos feitos</li>
                </ul>
            </div>
            <div class="row">
                <!-- Your Profile Views Chart -->
                <div class="col-lg-12 m-b30">
                    <div class="widget-box">
                        <div class="wc-title">
                            <h4>Projectos feitos</h4>
                        </div>
                        <div class="widget-inner">

                            <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalExemplo">
                                <i class="fa-solid fa-plus me-2"></i>
                            </button>

                            <div class="table-responsive">
                                <table class="table">
                                    <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">Imagem</th>
                                        <th scope="col">Título</th>
                                        <th scope="col">Categoria</th>
                                        <th scope="col">Acções</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    <?php
                                    foreach ($buscaProjecto["data"] as $s){
                                    $projecto = new Projecto($s["id"]);

                                    ?>
                                    <tr id="projecto<?php echo $projecto->id; ?>">
                                        <td class="nowrap">
                                            <img width="50" height="50"
                                                                src="<?php echo $projecto->getImagemUrl(); ?>" class="rounded ">
                                        </td>
                                        <td class="nowrap"><?php echo htmlspecialchars($projecto->titulo ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="nowrap"><?php echo htmlspecialchars($projecto->categoria ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                        <td class="nowrap">
                                            <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                                <button class="btn" data-toggle="modal"
                                                        data-target="#modalExemplo<?php echo $projecto->id; ?>">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                </button>
                                                <button class="btn-danger"
                                                        onclick="eliminarProjecto(<?php echo $projecto->id; ?>)">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>


                                    <div class="modal fade" id="modalExemplo<?php echo $projecto->id; ?>"
                                         tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                                         aria-hidden="true">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title"
                                                        id="exampleModalLabel<?php echo $projecto->id; ?>">Editar
                                                        projecto: <?php echo htmlspecialchars($projecto->titulo ?? $projecto->imagem, ENT_QUOTES, 'UTF-8'); ?></h5>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                            aria-label="Fechar">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <form onsubmit="editarProjecto(this, <?php echo $projecto->id; ?>, event)"
                                                      class="edit-profile m-b30" method="post"
                                                      action="./actions/editar_projecto.php" enctype="multipart/form-data">
                                                    <div class="modal-body">
                                                        <div class="">
                                                            <div class="form-group row">
                                                                <label class="col-sm-2 col-form-label">Imagem</label>
                                                                <div class="col-sm-7">
                                                                    <input class="form-control" type="file"
                                                                           name="imagem">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-sm-2 col-form-label">Título</label>
                                                            <div class="col-sm-7">
                                                                <input class="form-control" type="text" name="titulo" value="<?php echo htmlspecialchars($projecto->titulo ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                            </div>
                                                        </div>
                                                        <div class="form-group row">
                                                            <label class="col-sm-2 col-form-label">Categoria</label>
                                                            <div class="col-sm-7">
                                                                <input class="form-control" type="text" name="categoria" value="<?php echo htmlspecialchars($projecto->categoria ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                            </div>
                                                        </div>
                                                        <input type="hidden" name="id"
                                                               value="<?php echo $projecto->id; ?>">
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

            <!-- Modal de adicionar Projecto -->
            <div class="modal fade" id="modalExemplo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Adicionar Projecto</h5>

                            <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                                <form onsubmit="adicionarProjecto(this,event)" class="edit-profile m-b30" method="POST"
                            action="./actions/adicionar_projecto.php" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="">
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Imagem</label>
                                        <div class="col-sm-7">
                                            <input class="form-control" type="file" name="imagem" required>
                                        </div>
                                    </div>
                                </div>
                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Título</label>
                                            <div class="col-sm-7">
                                                <input class="form-control" type="text" name="titulo" required>
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <label class="col-sm-2 col-form-label">Categoria</label>
                                            <div class="col-sm-7">
                                                <input class="form-control" type="text" name="categoria" required>
                                            </div>
                                        </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-primary"><i class="fa fa-save me-1"></i> Guardar</button>
                                    <button type="button" class="btn-secondry"
                                    style="background:#6B7280 !important; border-color:#6B7280 !important; color:#fff !important"
                                    data-dismiss="modal"><i class="fa fa-times me-1"></i> Fechar</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>


    <script>

        function adicionarProjecto(isto, e) {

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
                    // console.log(data);

                    if (data["estado"] === "ok") {

                        // reload to show the new project and modals consistently
                        location.reload();

                    } else {

                        Swal.fire(
                            '',
                            data["texto"],
                            'error',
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

        function editarProjecto(isto, id, e) {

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

                        var updatedProjecto = data["projecto_atualizado"];
                                                var updatedRow = `
                            <tr id="projecto${updatedProjecto.id}">
                                <td class="nowrap"><img width="20" height="20" src="${updatedProjecto.imagem}" class="circle-rounded"></td>
                                <td class="nowrap">${updatedProjecto.titulo || ''}</td>
                                <td class="nowrap">${updatedProjecto.categoria || ''}</td>
                                <td class="nowrap">
                                        <div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                                        <button class="btn" data-toggle="modal" data-target="#modalExemplo${updatedProjecto.id}">Editar</button>
                                        <button class="btn-danger" onclick="eliminarProjecto(${updatedProjecto.id})">Eliminar</button>
                                        </div>
                                </td>
                                </tr>`;
                        $("#projecto" + id).replaceWith(updatedRow)

                        Swal.fire(
                            '',
                            'Projecto editado com sucesso',
                            'success',
                        );

                    } else {

                        Swal.fire(
                            '',
                            data["texto"],
                            'error',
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

        }


        function eliminarProjecto(id) {

            Swal.fire({
                title: 'Tens a certeza?',
                text: "Tens a certeza que queres eliminá-lo?!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Cancelar',
                confirmButtonText: 'Sim, eliminar!',

            }).then((result) => {
                if (result.value) {


                    $.ajax({
                        type: "POST",
                        url: "./actions/eliminar_projecto.php",
                        data: "id=" + id,
                        dataType: "json",

                        success: function (data) {


                            if (data["estado"] === "ok") {

                                $("#projecto" + id).slideUp("slow");

                                Swal.fire(
                                    'Eliminado!',
                                    'Projecto eliminado com sucesso.',
                                    'success',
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