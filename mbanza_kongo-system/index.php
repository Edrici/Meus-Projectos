<?php
// ============================================================
//  index.php
//  Front controller — ponto de entrada único do sistema
// ============================================================

// Bootstrap
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/helpers/helpers.php';
require_once __DIR__ . '/controllers/AuthController.php';

// Autoload de controllers
spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/controllers/' . $class . '.php';
    if (file_exists($file)) require_once $file;
});

// Iniciar sessão
iniciarSessao();

// ── Resolver rota ─────────────────────────────────────────────
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base   = parse_url(BASE_URL, PHP_URL_PATH) ?: '';
$baseNoPublic = preg_replace('#/public$#', '', $base);

if ($base && str_starts_with($uri, $base)) {
    $uri = substr($uri, strlen($base));
} elseif ($baseNoPublic && str_starts_with($uri, $baseNoPublic)) {
    $uri = substr($uri, strlen($baseNoPublic));
} elseif (str_starts_with($uri, '/public')) {
    $uri = substr($uri, strlen('/public'));
}

$uri = '/' . trim($uri, '/');
$method = $_SERVER['REQUEST_METHOD'];

// ── Tabela de rotas ───────────────────────────────────────────
// [método, padrão regex, controller, método, [permissão]]
$rotas = [
    // Auth
    ['GET',  '#^/$#',                          'AuthController',    'loginForm'],
    ['GET',  '#^/login$#',                     'AuthController',    'loginForm'],
    ['POST', '#^/login$#',                     'AuthController',    'loginPost'],
    ['GET',  '#^/logout$#',                    'AuthController',    'logout'],
    ['GET',  '#^/recuperar-senha$#',           'AuthController',    'recuperarForm'],
    ['POST', '#^/recuperar-senha$#',           'AuthController',    'recuperarPost'],
    ['POST', '#^/alterar-senha$#',             'AuthController',    'alterarSenha'],

    // Dashboard
    ['GET',  '#^/dashboard/?$#',                'DashboardController','index'],

    // Caixa
    ['GET',  '#^/caixa$#',                     'CaixaController',   'index'],
    ['POST', '#^/caixa/registar$#',            'CaixaController',   'registar'],
    ['POST', '#^/caixa/anular/(\d+)$#',        'CaixaController',   'anular'],

    // Vendedores
    ['GET',  '#^/vendedores$#',                'VendedorController','listar'],
    ['GET',  '#^/vendedores/novo$#',           'VendedorController','novoForm'],
    ['POST', '#^/vendedores/novo$#',           'VendedorController','novoPost'],
    ['GET',  '#^/vendedores/(\d+)$#',          'VendedorController','perfil'],
    ['POST', '#^/vendedores/(\d+)/editar$#',   'VendedorController','editar'],
    ['POST', '#^/vendedores/(\d+)/inativar$#', 'VendedorController','inativar'],

    // Relatórios
    ['GET',  '#^/relatorios$#',                'RelatorioController','index'],
    ['GET',  '#^/relatorios/exportar$#',       'RelatorioController','exportar'],

    // Dívidas
    ['GET',  '#^/dividas$#',                   'DividaController',  'index'],
    ['POST', '#^/dividas/gerar-mensal$#',      'DividaController',  'gerarMensal'],

    // Usuários
    ['GET',  '#^/usuarios$#',                  'UsuarioController', 'listar'],
    ['POST', '#^/usuarios/novo$#',             'UsuarioController', 'novo'],
    ['POST', '#^/usuarios/(\d+)/editar$#',     'UsuarioController', 'editar'],
    ['POST', '#^/usuarios/(\d+)/toggle$#',     'UsuarioController', 'toggleAtivo'],
    ['POST', '#^/usuarios/(\d+)/eliminar$#',   'UsuarioController', 'eliminar'],

    // APIs JSON
    ['GET',  '#^/api/vendedor/buscar$#',       'VendedorController','buscarAPI'],
    ['GET',  '#^/api/vendedor/(\d+)$#',        'VendedorController','buscarPorIdAPI'],
    ['GET',  '#^/api/dashboard/kpis$#',        'RelatorioController','kpisAPI'],
    ['GET',  '#^/api/dashboard/grafico-semana$#',  'RelatorioController','graficoSemanaAPI'],
    ['GET',  '#^/api/dashboard/grafico-mensal$#',  'RelatorioController','graficoMensalAPI'],
    ['GET',  '#^/api/caixa/resumo-hoje$#',     'CaixaController',   'resumoHojeAPI'],
    ['GET',  '#^/api/dividas/resumo$#',        'DividaController',  'resumoAPI'],
    ['POST', '#^/cron/atualizar-estados$#',    'DividaController',  'atualizarEstados'],
];

// ── Despachar ─────────────────────────────────────────────────
$found = false;
foreach ($rotas as $rota) {
    [$rm, $pattern, $class, $action] = $rota;
    if ($rm !== $method) continue;

    if (preg_match($pattern, $uri, $matches)) {
        $found = true;
        array_shift($matches);
        $params = array_map('intval', $matches);
    
        // Verificação profissional
        if (!class_exists($class)) {
            die("Controller não encontrado: " . $class);
        }
    
        $controller = new $class();
        $controller->$action(...$params);
        break;
    }
}

// ── 404 ───────────────────────────────────────────────────────
if (!$found) {
    http_response_code(404);
    if (str_starts_with($uri, '/api/')) {
        jsonResposta(false, 'Rota não encontrada.', [], 404);
    }
    renderView('errors.404', ['titulo' => 'Página não encontrada']);
}
