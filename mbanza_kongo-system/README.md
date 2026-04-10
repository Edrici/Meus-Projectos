# Mercado Mbanza Kongo — Sistema de Gestão
**Versão:** 1.0.0 | **Stack:** PHP 8.1+ · MySQL 8.0+ · Bootstrap 5.3

---

## Estrutura de Pastas

```
mercado_mk/
├── config/
│   ├── config.php          ← Configurações globais + constantes
│   └── Database.php        ← Classe PDO singleton
│
├── controllers/
│   ├── AuthController.php      ← Login, logout, reset de senha
│   ├── VendedorController.php  ← CRUD + busca API (QR/nome/bancada)
│   ├── CaixaController.php     ← Registo de pagamentos + facturas
│   ├── RelatorioController.php ← KPIs, gráficos, exportação CSV/PDF
│   ├── DividaController.php    ← Controlo de dívidas + estados automáticos
│   └── UsuarioController.php   ← Gestão de admins e operadores
│
├── models/                 ← (próxima fase: classes Model para cada entidade)
│
├── views/
│   ├── layouts/main.php    ← Layout base (sidebar + header)
│   ├── auth/login.php      ← Página de login
│   ├── dashboard/          ← Views do dashboard
│   ├── caixa/              ← Views da caixa
│   ├── vendedores/         ← Lista, form, perfil
│   ├── relatorios/         ← Relatórios e exportação
│   ├── dividas/            ← Controlo de dívidas
│   ├── usuarios/           ← Gestão de utilizadores
│   └── errors/             ← 404, 500
│
├── helpers/
│   └── helpers.php         ← Sessão, CSRF, AJAX, upload, log, formatação
│
├── assets/
│   ├── css/app.css         ← Estilos globais (do protótipo HTML)
│   ├── js/app.js           ← Lógica frontend: caixa, modais, webcam, toasts
│   └── uploads/            ← Fotos de vendedores
│
├── database/
│   └── schema.sql          ← Schema MySQL completo
│
├── public/
│   ├── index.php           ← Front controller (router)
│   └── .htaccess           ← Reescrita de URLs + segurança
│
└── logs/                   ← (criar manualmente, permissão 755)
```

---

## Instalação

### 1. Requisitos
- PHP 8.1+ com extensões: `pdo_mysql`, `mbstring`, `fileinfo`, `gd`
- MySQL 8.0+
- Apache com `mod_rewrite` activado
- (Opcional) Composer para mPDF (exportação PDF)

### 2. Base de Dados
```bash
mysql -u root -p < database/schema.sql
```

### 3. Configuração
Editar `config/config.php`:
```php
define('BASE_URL', 'http://seu-dominio.ao/mercado_mk/public');
define('DB_USER',  'seu_usuario');
define('DB_PASS',  'sua_senha');
```

### 4. Permissões
```bash
chmod 755 assets/uploads
chmod 755 logs
mkdir -p assets/uploads/vendedores
```

### 5. Primeiro Acesso
```
URL:   http://localhost/mercado_mk/public/login
Email: admin@mercadomk.ao
Senha: Admin@2026  ← alterar imediatamente após primeiro login
```

### 6. Actualizar a senha do admin (obrigatório)
```sql
UPDATE usuarios
   SET senha_hash = '$2y$12$HASH_GERADO'
 WHERE email = 'admin@mercadomk.ao';
```
Gerar hash:
```php
echo password_hash('NovaSenh@Forte', PASSWORD_BCRYPT, ['cost' => 12]);
```

---

## Cron Jobs (produção)
```bash
# Actualizar estados de vendedores — todos os dias às 00:05
5 0 * * * curl -s http://localhost/mercado_mk/public/cron/atualizar-estados

# Gerar dívidas mensais — 1º dia de cada mês às 00:30
30 0 1 * * curl -s http://localhost/mercado_mk/public/dividas/gerar-mensal
```

---

## APIs JSON disponíveis

| Método | Rota | Descrição |
|--------|------|-----------|
| GET | `/api/vendedor/buscar?q=` | Busca por nome, bancada ou QR Code |
| GET | `/api/vendedor/{id}` | Dados de um vendedor específico |
| GET | `/api/dashboard/kpis` | KPIs gerais do sistema |
| GET | `/api/dashboard/grafico-semana` | Arrecadação últimos 7 dias |
| GET | `/api/dashboard/grafico-mensal` | Arrecadação últimos 12 meses |
| GET | `/api/caixa/resumo-hoje` | Resumo de cobranças do dia |
| GET | `/api/dividas/resumo` | Totais de dívidas activas |

---

## Próximas Fases
- [ ] Classes Model (VendedorModel, PagamentoModel…)
- [ ] Exportação PDF com mPDF
- [ ] Painel de impressão de QR Codes em lote
- [ ] App PWA para operadores de caixa
- [ ] Notificações SMS (Multicaixa/Unitel)
