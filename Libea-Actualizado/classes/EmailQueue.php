<?php
/**
 * EmailQueue.php
 * 
 * Classe para gerenciar o envio assíncrono de emails
 * Armazena emails pendentes em um banco de dados para processamento posterior
 */
class EmailQueue {
    private $conn;
    
    public function __construct() {
        $this->conn = buscaConexao();
        $this->criarTabelaSeNaoExistir();
    }
    
    /**
     * Cria a tabela de fila de emails se não existir
     */
    private function criarTabelaSeNaoExistir() {
        $query = "CREATE TABLE IF NOT EXISTS email_queue (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email_to VARCHAR(255) NOT NULL,
            name_to VARCHAR(255) NOT NULL,
            subject VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            template VARCHAR(100) NULL,
            params TEXT NULL,
            priority INT DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            sent_at TIMESTAMP NULL,
            status ENUM('pending', 'sent', 'failed') DEFAULT 'pending'
        )";
        
        $this->conn->query($query);
    }
    
    /**
     * Adiciona um email à fila para envio posterior
     * 
     * @param string $email Email do destinatário
     * @param string $nome Nome do destinatário
     * @param string $assunto Assunto do email
     * @param string $mensagem Corpo do email (HTML)
     * @param string $template Nome do template a ser usado (opcional)
     * @param array $params Parâmetros para o template (opcional)
     * @param int $priority Prioridade do email (0 = normal, 1 = alta)
     * @return int ID do email na fila
     */
    public function adicionarEmail($email, $nome, $assunto, $mensagem, $template = null, $params = null, $priority = 0) {
        $stmt = $this->conn->prepare("INSERT INTO email_queue 
            (email_to, name_to, subject, message, template, params, priority) 
            VALUES (?, ?, ?, ?, ?, ?, ?)");
            
        $params_json = $params ? json_encode($params) : null;
        
        $stmt->bind_param("ssssssi", 
            $email, 
            $nome, 
            $assunto, 
            $mensagem, 
            $template,
            $params_json,
            $priority
        );
        
        $stmt->execute();
        $id = $this->conn->insert_id;
        $stmt->close();
        
        return $id;
    }
    
    /**
     * Processa um lote de emails pendentes
     * 
     * @param int $limit Número máximo de emails a processar
     * @return array Resultados do processamento
     */
    public function processarFila($limit = 10) {
        $emailHelper = new EmailHelper();
        $resultados = [
            'enviados' => 0,
            'falhas' => 0,
            'ids_enviados' => [],
            'ids_falhas' => []
        ];
        
        // Buscar emails pendentes
        $stmt = $this->conn->prepare("SELECT * FROM email_queue 
                                     WHERE status = 'pending' 
                                     ORDER BY priority DESC, created_at ASC 
                                     LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $stmt->close();
        
        // Processar cada email
        while ($email = $result->fetch_assoc()) {
            $sucesso = false;
            
            // Se tiver template, recuperar os parâmetros
            if (!empty($email['template']) && !empty($email['params'])) {
                $params = json_decode($email['params'], true);
                
                // Processar o email de acordo com o template
                switch($email['template']) {
                    case 'inscricao':
                        $sucesso = $emailHelper->enviarEmailInscricao(
                            $email['email_to'], 
                            $email['name_to'], 
                            $params['codigo_inscricao']
                        );
                        break;
                    case 'inscricao_aprovada':
                        $sucesso = $emailHelper->enviarEmailInscricaoAprovada(
                            $email['email_to'], 
                            $email['name_to'], 
                            $params['codigo_inscricao']
                        );
                        break;
                    case 'pagamento_confirmado':
                        $sucesso = $emailHelper->enviarEmailPagamentoConfirmado(
                            $email['email_to'], 
                            $email['name_to'], 
                            $params['codigo_inscricao']
                        );
                        break;
                    case 'matricula_confirmada':
                        $sucesso = $emailHelper->enviarEmailMatriculaConfirmada(
                            $email['email_to'], 
                            $email['name_to'], 
                            $params['codigo_inscricao']
                        );
                        break;
                    case 'turma_atribuida':
                        $sucesso = $emailHelper->enviarEmailTurmaAtribuida(
                            $email['email_to'],
                            $email['name_to'],
                            $params['codigo_inscricao'],
                            $params['turma_nome'],
                            $params['sala_nome'],
                            $params['horario']
                        );
                        break;
                    default:
                        // Template não reconhecido, enviar email genérico
                        $sucesso = $emailHelper->enviarEmailGenerico(
                            $email['email_to'], 
                            $email['name_to'], 
                            $email['subject'], 
                            $email['message']
                        );
                }
            } else {
                // Email sem template, enviar de forma genérica
                $sucesso = $emailHelper->enviarEmailGenerico(
                    $email['email_to'], 
                    $email['name_to'], 
                    $email['subject'], 
                    $email['message']
                );
            }
            
            // Atualizar o status do email
            $stmt = $this->conn->prepare("UPDATE email_queue 
                                         SET status = ?, sent_at = NOW() 
                                         WHERE id = ?");
            $status = $sucesso ? 'sent' : 'failed';
            $stmt->bind_param("si", $status, $email['id']);
            $stmt->execute();
            $stmt->close();
            
            // Atualizar contadores
            if ($sucesso) {
                $resultados['enviados']++;
                $resultados['ids_enviados'][] = $email['id'];
            } else {
                $resultados['falhas']++;
                $resultados['ids_falhas'][] = $email['id'];
            }
        }
        
        return $resultados;
    }
    
    /**
     * Retorna estatísticas da fila de emails
     * 
     * @return array Estatísticas da fila
     */
    public function getEstatisticas() {
        $query = "SELECT 
                    COUNT(*) as total,
                    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pendentes,
                    SUM(CASE WHEN status = 'sent' THEN 1 ELSE 0 END) as enviados,
                    SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as falhas
                  FROM email_queue";
        
        $result = $this->conn->query($query);
        return $result->fetch_assoc();
    }
}
?>
