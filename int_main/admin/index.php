<?php
include "../autoload.php";
require_once 'auth.php';
require_once __DIR__ . '/../classes/utils.php';


if (!verificaAutenticacao()) {
    header("Location: ./login.php");
    exit();
}

// garantir sessão ativa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// buscar utilizador autenticado (via cookies + BD)
$admin = Utils::buscaUsuarioLogado();

// sincronizar sessão
if ($admin) {
    $_SESSION['admin_id'] = (int) $admin['id'];
}

include "./head.php"; 

// Buscar estatísticas do sistema
$conn = buscaConexao();

// Total de downloads do portfólio pdf
$query = $conn->prepare("SELECT COUNT(*) AS total FROM downloads_portfolio");
$query->execute();

$result = $query->get_result();
$row = $result->fetch_assoc();

$total_downloads = intval($row['total'] ?? 0);
$query->close();

// Total de projectos publicados
$query = $conn->prepare("SELECT COUNT(*) AS total FROM projecto");
$query->execute();
$result = $query->get_result();
$total_projectos = $result->fetch_assoc()['total'];
$query->close();

// Novos projectos publicados este mês
$mes_atual = date('m');
$ano_atual = date('Y');
$query = $conn->prepare("SELECT COUNT(*) AS total FROM projecto WHERE MONTH(data_publicacao) = ? AND YEAR(data_publicacao) = ?");
$query->bind_param("ii", $mes_atual, $ano_atual);
$query->execute();
$result = $query->get_result();
$novos_projectos_mes = $result->fetch_assoc()['total'];
$query->close();

// Último login do administrador
$admin_id = $_SESSION['admin_id'];

$query = $conn->prepare("SELECT ultimo_login FROM logs_login WHERE admin_id = ? ORDER BY ultimo_login DESC LIMIT 1");
$query->bind_param("i", $admin_id);
$query->execute();
$query->bind_result($ultimo_login_admin);
$query->fetch();
$query->close();
?>

<main class="ttr-wrapper">
    <div class="container-fluid">
        <div class="db-breadcrumb">
            <h4 class="breadcrumb-title">Dashboard</h4>
            <ul class="db-breadcrumb-list">
                <li><a href="index.php"><i class="fa fa-home"></i>Página Inicial</a></li>
                <li>Dashboard</li>
            </ul>
        </div>

        <!-- Card 1 Total de downloads do portfólio pdf -->
        <div class="row justify-content-center"> 
            <div class="col-md-6 col-lg-4 col-xl-4 col-sm-6 col-12">
                <div class="widget-card widget-bg1">
                    <div class="wc-item">
                        <h4 class="wc-title">
                            Total de downloads do Portfólio pdf
                        </h4>
                        <span class="wc-des">
                            Todos os downloads feitos
                        </span>
                        <span class="wc-stats">
                            <span class="counter"><?php echo $total_downloads; ?></span>
                        </span>
                        <div class="progress wc-progress">
                            <div class="progress-bar" role="progressbar" style="width: 100%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Fim Card 1 -->

            
            <!-- Card 2 - Total de projectos publicados -->
            <div class="col-md-6 col-lg-4 col-xl-4 col-sm-6 col-12">
                <div class="widget-card widget-bg2">
                    <div class="wc-item">
                        <h4 class="wc-title">
                            Total de Projectos Publicados
                        </h4>
                        <span class="wc-des">
                            Todos os projectos publicados
                        </span>
                        <span class="wc-stats">
                            <span class="counter"><?php echo $total_projectos; ?></span>
                        </span>
                        <div class="progress wc-progress">
                            <div class="progress-bar" role="progressbar" style="width: 100%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Fim Card 2 -->


            <!-- Card 3 - Novos projectos publicados este mês -->
            <div class="col-md-6 col-lg-4 col-xl-4 col-sm-6 col-12">
                <div class="widget-card widget-bg3">
                    <div class="wc-item">
                        <h4 class="wc-title">
                            Novos Projectos publicados este Mês
                        </h4>
                        <span class="wc-des">
                            Projectos publicados este mês
                        </span>
                        <span class="wc-stats">
                            <span class="counter"><?php echo $novos_projectos_mes; ?></span>
                        </span>
                        <div class="progress wc-progress">
                            <div class="progress-bar" role="progressbar" style="width: 100%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Card 3 - FIM -->

        <!-- Status do Sistema -->
        <div class="row">
        <div class="col-lg-12 m-b30">
            <div class="widget-box">
                <div class="wc-title">
                    <h4>Status do Sistema</h4>
                </div>
                <div class="widget-inner">
                    <div class="status-grid">
                        <div class="status-item">
                            <span class="status-label"> <i class="fa fa-database status-icon"></i>
                                Base de Dados:</span>
                            <?php $online = utils::verificaBancoDados(); ?>
                            <span class="status-badge <?php echo $online ? 'badge-success' : 'badge-danger'; ?>"> <i class="fa <?php echo $online ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                                <?php echo $online ? 'Online' : 'Offline'; ?>
                            </span>
                        </div>
                        <div class="status-item">
                            <span class="status-label"> <i class="fa fa-cloud status-icon"></i>
                                Conexão com Storage:</span>
                            <?php $storage_ok = utils::verificaStorage(); ?>
                            <span class="status-badge <?php echo $storage_ok ? 'badge-success' : 'badge-danger'; ?>"> <i class="fa <?php echo $storage_ok ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                                <?php echo $storage_ok ? 'OK' : 'Erro'; ?>
                            </span>
                        </div>
                        <div class="status-item">
                            <span class="status-label"> <i class="fa fa-users status-icon"></i>
                                Sessões Activas:</span>
                            <?php $sessoes_ativas = utils::contaSessoesAtivas(); ?>
                            <span class="status-badge badge-info"> <i class="fa fa-users status-icon"></i>
                                <?php echo $sessoes_ativas; ?> 
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <!-- Status do Sistema Fim -->

        <!-- Último login do Administrador -->
        <div class="row">
            <div class="col-lg-12 m-b30">
                <div class="widget-box">
                    <div class="wc-title">
                        <h4>Último Login</h4>
                    </div>
                    <div class="widget-inner">
                        <?php if ($ultimo_login_admin): ?>
                            <p><strong>Último login em:</strong> <?php echo date('d/m/Y H:i:s', strtotime($ultimo_login_admin)); ?></p>
                        <?php else: ?>
                            <p>Nenhum registro de login encontrado.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- Último login do Administrador Fim -->
    </div>
</main>

<?php include "footer.php"; ?>