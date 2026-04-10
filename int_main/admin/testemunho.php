<?php
include "../autoload.php";
$titulo = "Testemunho";
include "head.php";

$conn = buscaConexao();

$buscaTestemunho = utils::buscaTestemunho(1, "", 100000);


?>
    <main class="ttr-wrapper">
        <div class="container-fluid">
            <div class="db-breadcrumb">
                <h4 class="breadcrumb-title">Testemunhos</h4>
                <ul class="db-breadcrumb-list">
                    <li><a href="./"><i class="fa fa-home"></i>Página Inicial</a></li>
                    <li>Testemunhos</li>
                </ul>
            </div>
            <div class="row">
                <!-- Your Profile Views Chart -->
                <div class="col-lg-12 m-b30">
                    <div class="widget-box">
                        <div class="wc-title">
                            <h4>Testemunhos</h4>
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
                                        <th scope="col">Nome</th>
                                        <th scope="col">Função</th>
                                        <th scope="col">Descrição</th>
                                        <th scope="col">Acções</th>
                                    </tr>
                                    </thead>
                                        <tbody>

                                            <?php foreach ($buscaTestemunho["data"] as $testemunho): ?>
                                                <tr id="testemunho<?= (int)$testemunho['id']; ?>">
                                                    <td class="nowrap">
                                                        <?php if (!empty($testemunho['foto']) && file_exists(__DIR__ . '/../' . $testemunho['foto'])): ?>
                                                            <img width="50" height="50"
                                                                src="../<?= htmlspecialchars($testemunho['foto'], ENT_QUOTES, 'UTF-8'); ?>"
                                                                class="rounded">
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="nowrap"><?= htmlspecialchars($testemunho['nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                                    <td class="nowrap"><?= htmlspecialchars($testemunho['funcao'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>
                                                    <td class="nowrap"><?= htmlspecialchars($testemunho['descricao'] ?? '', ENT_QUOTES, 'UTF-8'); ?></td>

                                                    <td class="nowrap">
                                                        <div class="btn-group btn-group-sm" role="group">
                                                            <button type="btn"
                                                                    class="btn btn-warning"
                                                                    data-toggle="modal"
                                                                    data-target="#modalExemplo<?= (int)$testemunho['id']; ?>">
                                                                <i class="fa-solid fa-pen-to-square"></i>
                                                            </button>

                                                            <button type="button"
                                                                    class="btn btn-delete"
                                                                    onclick="eliminarTestemunho(<?= (int)$testemunho['id']; ?>)">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- Modal de Editar testemunho -->
                                                <div class="modal fade"
                                                    id="modalExemplo<?= (int)$testemunho['id']; ?>"
                                                    tabindex="-1">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">

                                                            <div class="modal-header">
                                                                <h5 class="modal-title">
                                                                    Editar testemunho: <?= htmlspecialchars($testemunho['nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
                                                                </h5>
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>

                                                            <form onsubmit="editarTestemunho(this,<?= (int)$testemunho['id']; ?>,event)"
                                                                method="post"
                                                                action="./actions/editar_testemunho.php"
                                                                enctype="multipart/form-data">

                                                                <div class="modal-body">

                                                                    <div class="form-group row">
                                                                        <label class="col-sm-2 col-form-label">Nome</label>
                                                                        <div class="col-sm-7">
                                                                            <input class="form-control"
                                                                                type="text"
                                                                                name="nome"
                                                                                value="<?= htmlspecialchars($testemunho['nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                                        </div>
                                                                    </div>

                                                                    <div class="form-group row">
                                                                        <label class="col-sm-2 col-form-label">Função</label>
                                                                        <div class="col-sm-7">
                                                                            <input class="form-control"
                                                                                type="text"
                                                                                name="funcao"
                                                                                value="<?= htmlspecialchars($testemunho['funcao'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                                        </div>
                                                                    </div>

                                                                    <div class="form-group row">
                                                                        <label class="col-sm-2 col-form-label">Descrição</label>
                                                                        <div class="col-sm-7">
                                                                            <input class="form-control"
                                                                                type="text"
                                                                                name="descricao"
                                                                                value="<?= htmlspecialchars($testemunho['descricao'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                                                        </div>
                                                                    </div>

                                                                    <div class="form-group row">
                                                                        <label class="col-sm-2 col-form-label">Foto</label>
                                                                        <div class="col-sm-7">
                                                                            <input class="form-control" type="file" name="foto">
                                                                        </div>
                                                                    </div>

                                                                    <input type="hidden" name="id"
                                                                        value="<?= (int)$testemunho['id']; ?>">

                                                                </div>

                                                                <div class="modal-footer">
                                                                    <button type="submit" class="btn btn-primary">Guardar</button>
                                                                    <button type="button" class="btn-secondry" data-dismiss="modal">
                                                                        Fechar
                                                                    </button>
                                                                </div>

                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

                                            <?php endforeach; ?>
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
                        <form onsubmit="adicionarTestemunho(this, event)" class="edit-profile m-b30" method="POST"
                              action="./actions/adicionar_testemunho.php">
                            <div class="modal-body">
                                <div class="">
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Nome</label>
                                        <div class="col-sm-7">
                                            <input class="form-control" type="text" name="nome" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Função</label>
                                        <div class="col-sm-7">
                                            <input class="form-control" type="text" name="funcao" required>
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
                                    <button type="submit" class="btn btn-primary"><i class="fa fa-save me-1"></i> Guardar</button>
                                    <button type="button" class="btn btn-secundry" 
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

        function adicionarTestemunho(isto, e) {

            e.preventDefault();
            e.stopPropagation();

            var fomr = $(isto);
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

                       /* $(isto).find("input, select, textarea").val("");

                        // Adiciona o novo testemunho à lista
                        var newTestemunho = data["novo_testemunho"];
                        var newRow = `
                    <tr id="testemunho${newTestemunho.id}">
                    <td class="nowrap"><img width="50" height="50" src="${newTestemunho.foto}" class="rounded"></td>
                    <td class="nowrap">${newTestemunho.nome}</td>
                    <td class="nowrap">${newTestemunho.funcao}</td>
                    <td class="nowrap">${newTestemunho.descricao}</td>
                    <td class="nowrap">
                        <div class="btn-group btn-group-sm">
                        <button class="btn" data-toggle="modal" data-target="#modalExemplo${newTestemunho.id}">Editar</button>
                        <button class="btn-danger" onclick="eliminarTestemunho(${newTestemunho.id})">Eliminar</button>
                        </div>
                    </td>
                    </tr>`;

                        $("table tbody").append(newRow);

                        // Fecha o modal
                        $("#modalExemplo").modal("hide");

                        Swal.fire(
                            '',
                            'Testemunho adicionado com sucesso',
                            'success'
                        ).then(() => {
                            // Recarrega a página para mostrar o novo testemunho
                            window.location.reload();
                        });

                    } else {

                        Swal.fire(
                            '',
                            data["texto"] || 'Ocorreu um erro ao adicionar o testemunho',
                            'error'
                        );

                    }

                    */
                   location.reload();

                } else {

                    Swal.fire (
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

        function editarTestemunho(isto, id, e) {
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


                        // Atualiza a linha da tabela com os novos dados
                        var updatedTestemunho = data["testemunho_atualizado"];
                        var updatedRow = `
                            <tr id="testemunho${updatedTestemunho.id}">
                                <td class="nowrap"><img width="50" height="50" src="${updatedTestemunho.foto}" class="rounded"></td>
                                <td class="nowrap">${updatedTestemunho.nome}</td>
                                <td class="nowrap">${updatedTestemunho.funcao}</td>
                                <td class="nowrap">${updatedTestemunho.descricao}</td>
                                <td class="nowrap">
                                    <div class="btn-group btn-group-sm">
                                    <button class="btn" data-toggle="modal" data-target="#modalExemplo${updatedTestemunho.id}">Editar</button>
                                    <button class="btn-danger" onclick="eliminarTestemunho(${updatedTestemunho.id})">Eliminar</button>
                                    </div>
                                </td>
                                </tr>`;
                        // Efetua a substituição da linha antiga pela atualizada
                        $("#testemunho" + id).replaceWith(updatedRow)

                        //$("#modalExemplo"+id).modal("hide");

                        Swal.fire(
                            '',
                            'Testemunho editado com sucesso',
                            'success',
                        ).then(() => {
                            // Recarrega a página para mostrar o testemunho atualizado
                            window.location.reload();
                        });

                    } else {

                        Swal.fire(
                            '',
                            data["texto"] || 'Ocorreu um erro ao editar o testemunho',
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


        
    function eliminarTestemunho(id) {

        Swal.fire({
            title: 'Tens a certeza?',
            text: "Tens a certeza que queres eliminá-lo?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancelar',
            confirmButtonText: 'Sim, confirmar!',
            
        }).then((result) => {

            if (result.value) {

            $.ajax({
                type: "POST",
                url: "./actions/eliminar_testemunho.php",
                data: "id=" + id,
                dataType: "json",

                success: function (data) {
                    
                    if (data["estado"] === "ok") {
                        
                        $("#testemunho" + id).slideUp("slow");
                        
                        Swal.fire(
                            'Eliminado!',
                            'Testemunho eliminado com sucesso.',
                            'success',
                        );
                        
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