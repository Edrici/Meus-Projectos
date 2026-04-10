<?php
// ============================================================
//  config/Database.php
//  Conexão PDO com singleton e tratamento de erros
// ============================================================

class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST, DB_PORT, DB_NAME, DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
        ];

        try {
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            $msg = APP_ENV === 'development'
                ? 'Erro de conexão: ' . $e->getMessage()
                : 'Serviço temporariamente indisponível.';
            die(json_encode(['erro' => $msg]));
        }
    }

    // Retorna a instância única
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    // Expõe o objecto PDO
    public function getConnection(): PDO
    {
        return $this->pdo;
    }

    // Shortcut: executa query com bind e retorna statement
    public function query(string $sql, array $params = []): PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    // Shortcut: retorna múltiplas linhas
    public function fetchAll(string $sql, array $params = []): array
    {
        return $this->query($sql, $params)->fetchAll();
    }

    // Shortcut: retorna uma linha
    public function fetchOne(string $sql, array $params = []): array|false
    {
        return $this->query($sql, $params)->fetch();
    }

    // Shortcut: retorna último ID inserido
    public function lastInsertId(): string
    {
        return $this->pdo->lastInsertId();
    }

    // Transacções
    public function beginTransaction(): void  { $this->pdo->beginTransaction(); }
    public function commit(): void            { $this->pdo->commit(); }
    public function rollback(): void          { $this->pdo->rollBack(); }

    // Previne clonagem
    private function __clone() {}
}
