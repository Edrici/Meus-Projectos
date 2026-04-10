<?php
include "../autoload.php";
$titulo = "Usuários do Sistema";
include "head.php";

// Buscar todos os usuários do sistema
$buscaUsuarios = utils::buscaUsers(1,"",100000);
?>
<main class="ttr-wrapper">
    <div class="container-fluid">
        <div class="db-breadcrumb">
            <h4 class="breadcrumb-title">Usuários do Sistema</h4>
            <ul class="db-breadcrumb-list">
                <li><a href="#"><i class="fa fa-home"></i>Página Inicial</a></li>
                <li>Usuários do Sistema</li>
            </ul>
        </div>	
        <div class="row">
            <!-- Your Profile Views Chart -->
            <div class="col-lg-12 m-b30">
                <div class="widget-box">
                    <div class="wc-title">
                        <h4>Gestão de Usuários</h4>
                    </div>
                    <div class="widget-inner">
                        <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#modalExemplo">Adicionar Usuário</button>
                          
                        <div class="table-responsive">
                            <table class="table">
                                <thead class="thead-dark">
                                    <tr>
                                        <th scope="col">Nome</th>
                                        <th scope="col">E-mail</th>
                                        <th scope="col">Usuário</th>
                                        <th scope="col">Nível de Acesso</th>
                                        <th scope="col">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach($buscaUsuarios["data"] as $u){
                                        $usuario = new usuario($u["id"]);
                                        ?>
                                        <tr id="usuario<?php echo $usuario->id; ?>">
                                            <td class="nowrap"><?php echo $usuario->nome; ?></td>
                                            <td class="nowrap"><?php echo $usuario->email; ?></td>
                                            <td class="nowrap"><?php echo $usuario->usuario; ?></td>
                                            <td class="nowrap">
                                                <?php
                                                // Exibir o nível de acesso de forma amigável
                                                switch($usuario->nivel_acesso) {
                                                    case '1':
                                                        echo 'Administrador';
                                                        break;
                                                    case '2':
                                                        echo 'Supervisor';
                                                        break;
                                                    case '3':
                                                        echo 'Operador';
                                                        break;
                                                    default:
                                                        echo 'Usuário Básico';
                                                }
                                                ?>
                                            </td>
                                            <td class="nowrap">
                                                <div class="btn-group btn-group-sm" role="group" aria-label="Ações">
                                                    <button class="btn" data-toggle="modal" data-target="#modalEditarUsuario<?php echo $usuario->id; ?>">Editar</button>
                                                    <button class="btn-warning" onclick="redefinirSenha(<?php echo $usuario->id; ?>)">Redefinir Senha</button>
                                                    <button class="btn-danger" onclick="eliminarUsuario(<?php echo $usuario->id; ?>)">Eliminar</button>
                                                </div>
                                            </td>
                                        </tr>

                                        <!-- Modal de Edição de Usuário -->
                                        <div class="modal fade" id="modalEditarUsuario<?php echo $usuario->id; ?>" tabindex="-1" role="dialog" aria-labelledby="modalEditarUsuarioLabel<?php echo $usuario->id; ?>" aria-hidden="true">
                                            <div class="modal-dialog modal-lg" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="modalEditarUsuarioLabel<?php echo $usuario->id; ?>">Editar Usuário: <?php echo $usuario->nome; ?></h5>
                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <form onsubmit="editarUsuario(this,<?php echo $usuario->id; ?>,event)" class="edit-profile m-b30" method="post" action="./acoes/editar_usuario.php">
                                                        <div class="modal-body">
                                                            <div class="">
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Nome</label>
                                                                    <div class="col-sm-7">
                                                                        <input class="form-control" type="text" name="nome" value="<?php echo $usuario->nome; ?>" required>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">E-mail</label>
                                                                    <div class="col-sm-7">
                                                                        <input class="form-control" type="email" name="email" value="<?php echo $usuario->email; ?>" required>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Usuário</label>
                                                                    <div class="col-sm-7">
                                                                        <input class="form-control" type="text" name="usuario" value="<?php echo $usuario->usuario; ?>" required>
                                                                    </div>
                                                                </div>
                                                                <div class="form-group row">
                                                                    <label class="col-sm-2 col-form-label">Nível de Acesso</label>
                                                                    <div class="col-sm-7">
                                                                        <select class="form-control" name="nivel_acesso" required>
                                                                            <option value="1" <?php echo ($usuario->nivel_acesso == '1') ? 'selected' : ''; ?>>Administrador</option>
                                                                            <option value="2" <?php echo ($usuario->nivel_acesso == '2') ? 'selected' : ''; ?>>Supervisor</option>
                                                                            <option value="3" <?php echo ($usuario->nivel_acesso == '3') ? 'selected' : ''; ?>>Operador</option>
                                                                            <option value="4" <?php echo ($usuario->nivel_acesso == '4' || empty($usuario->nivel_acesso)) ? 'selected' : ''; ?>>Usuário Básico</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <input type="hidden" name="id" value="<?php echo $usuario->id; ?>">
                                                            <div id="err<?php echo $usuario->id; ?>"></div>
                                                            <div class="modal-footer">
                                                                <button type="submit" class="btn btn-primary">Guardar</button>
                                                                <button type="button" class="btn-secondry" data-dismiss="modal">Fechar</button>
                                                            </div>
                                                        </div>
                                                    </form>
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
            
            <!-- Modal de adicionar usuários -->
            <div class="modal fade" id="modalExemplo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Adicionar Usuário</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form onsubmit="adicionarUsuario(this,event)" class="edit-profile m-b30" method="POST" action="./acoes/adicionar_usuario.php">
                            <div class="modal-body">
                                <div class="">
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Nome</label>
                                        <div class="col-sm-7">
                                            <input class="form-control" type="text" name="nome" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">E-mail</label>
                                        <div class="col-sm-7">
                                            <input class="form-control" type="email" name="email" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Usuário</label>
                                        <div class="col-sm-7">
                                            <input class="form-control" type="text" name="usuario" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Senha</label>
                                        <div class="col-sm-7">
                                            <input class="form-control" type="password" name="senha" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Confirmar Senha</label>
                                        <div class="col-sm-7">
                                            <input class="form-control" type="password" name="confirmar_senha" required>
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label class="col-sm-2 col-form-label">Nível de Acesso</label>
                                        <div class="col-sm-7">
                                            <select class="form-control" name="nivel_acesso" required>
                                                <option value="1">Administrador</option>
                                                <option value="2">Supervisor</option>
                                                <option value="3">Operador</option>
                                                <option value="4" selected>Usuário Básico</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div id="err"></div>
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
    </div>
</main>

<script>
    function adicionarUsuario(isto,e){
        e.preventDefault();
        e.stopPropagation();

        var form = $(isto);
        var action = $(isto).attr("action");

        // Verificar se as senhas coincidem
        var senha = $('input[name="senha"]').val();
        var confirmar_senha = $('input[name="confirmar_senha"]').val();

        if (senha !== confirmar_senha) {
            Swal.fire('', 'As senhas não coincidem', 'error');
            return;
        }

        // Show loading indicator
        Swal.fire({
            title: 'A processar...',
            text: 'Aguarde enquanto o usuário é adicionado',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            type:"POST",
            url: action,
            data: form.serialize(),
            dataType: "json",
            success: function(data){
                if(data["estado"] === "ok"){
                    // Limpar o formulário
                    $(isto).find("input, select, textarea").val("");
                    $('select[name="nivel_acesso"]').val('4'); // Resetar para usuário básico
                    
                    // Fechar o modal
                    $("#modalExemplo").modal("hide");

                    // Mostrar mensagem de sucesso
                    Swal.fire({
                        title: 'Sucesso!',
                        text: 'Usuário adicionado com sucesso!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        // Recarregar a página para mostrar o novo usuário
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Erro!',
                        text: data["texto"] || 'Ocorreu um erro ao adicionar o usuário',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr){
                Swal.fire({
                    title: 'Erro!',
                    text: 'Ocorreu um erro na conexão. Verifique sua internet.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        });
    }

    function editarUsuario(isto,id,e){
        e.preventDefault();
        e.stopPropagation();

        var form = $(isto);
        var action = $(isto).attr("action");

        // Show loading indicator
        Swal.fire({
            title: 'A processar...',
            text: 'Aguarde enquanto o usuário é atualizado',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            type:"POST",
            url: action,
            data: form.serialize(),
            dataType: "json",
            success: function(data){
                if(data["estado"] === "ok"){
                    // Fechar o modal
                    $(`#modalEditarUsuario${id}`).modal("hide");

                    // Mostrar mensagem de sucesso
                    Swal.fire({
                        title: 'Sucesso!',
                        text: 'Usuário atualizado com sucesso!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        // Recarregar a página para mostrar os dados atualizados
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Erro!',
                        text: data["texto"] || 'Ocorreu um erro ao atualizar o usuário',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            },
            error: function(xhr){
                Swal.fire({
                    title: 'Erro!',
                    text: 'Ocorreu um erro na conexão. Verifique sua internet.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        });
    }

    function redefinirSenha(id){
        Swal.fire({
            title: 'Confirmação',
            text: "Deseja redefinir a senha deste usuário para o padrão? O usuário precisará alterar sua senha no próximo login.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancelar',
            confirmButtonText: 'Sim, redefinir!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading indicator
                Swal.fire({
                    title: 'A processar...',
                    text: 'Aguarde enquanto a senha é redefinida',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    type:"POST",
                    url: "./acoes/redefinir_senha.php",
                    data: "id="+id,
                    dataType: "json",
                    success: function(data){
                        if(data["estado"] === "ok"){
                            Swal.fire({
                                title: 'Sucesso!',
                                text: 'Senha redefinida com sucesso!',
                                icon: 'success',
                                confirmButtonText: 'OK'
                            });
                        } else {
                            Swal.fire({
                                title: 'Erro!',
                                text: data["texto"] || 'Ocorreu um erro ao redefinir a senha',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr){
                        Swal.fire({
                            title: 'Erro!',
                            text: 'Ocorreu um erro na conexão. Verifique sua internet.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }

    function eliminarUsuario(id){
        Swal.fire({
            title: 'Tens a certeza?',
            text: "Esta ação não pode ser revertida!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'Cancelar',
            confirmButtonText: 'Sim, eliminar!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading indicator
                Swal.fire({
                    title: 'A processar...',
                    text: 'Aguarde enquanto o usuário é eliminado',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    type:"POST",
                    url: "./acoes/eliminar_usuario.php",
                    data: "id="+id,
                    dataType: "json",
                    success: function(data){
                        if(data["estado"] === "ok"){
                            // Remover a linha da tabela
                            $("#usuario"+id).slideUp("slow");

                            Swal.fire({
                                title: 'Eliminado!',
                                text: 'Usuário eliminado com sucesso.',
                                icon: 'success',
                                confirmButtonText: 'OK'
                            }).then(() => {
                                // Recarregar a página para atualizar a tabela
                                window.location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Erro!',
                                text: data["texto"] || 'Ocorreu um erro ao eliminar o usuário',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr){
                        Swal.fire({
                            title: 'Erro!',
                            text: 'Ocorreu um erro na conexão. Verifique sua internet.',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    }
</script>

<?php
include "footer.php"
?>
