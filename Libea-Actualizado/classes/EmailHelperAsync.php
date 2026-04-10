<?php
/**
 * EmailHelperAsync.php
 * 
 * Classe responsável por gerenciar o envio assíncrono de emails
 * Estende a funcionalidade da classe EmailHelper original
 */
require_once __DIR__ . '/EmailHelper.php';
require_once __DIR__ . '/EmailQueue.php';

class EmailHelperAsync extends EmailHelper {
    private $queue;
    private $modo_async = true; // Por padrão, usa modo assíncrono
    
    public function __construct($modo_async = true) {
        parent::__construct();
        $this->queue = new EmailQueue();
        $this->modo_async = $modo_async;
    }
    
    /**
     * Define se o envio será assíncrono ou síncrono
     * 
     * @param bool $modo_async True para assíncrono, False para síncrono
     */
    public function setModoAsync($modo_async) {
        $this->modo_async = $modo_async;
    }
    
    /**
     * Envia ou enfileira um email genérico
     * 
     * @param string $email Email do destinatário
     * @param string $nome Nome do destinatário
     * @param string $assunto Assunto do email
     * @param string $mensagem Corpo do email (HTML)
     * @param int $prioridade Prioridade do email (0 = normal, 1 = alta)
     * @return bool|int True/ID se bem-sucedido, False se falhar
     */
    public function enviarEmailGenericoAsync($email, $nome, $assunto, $mensagem, $prioridade = 0) {
        if (!$this->modo_async) {
            // Envio direto
            return parent::enviarEmailGenerico($email, $nome, $assunto, $mensagem);
        } else {
            // Envio assíncrono via fila
            return $this->queue->adicionarEmail($email, $nome, $assunto, $mensagem, null, null, $prioridade);
        }
    }
    
    /**
     * Envia ou enfileira um email de inscrição
     * 
     * @param string $email Email do destinatário
     * @param string $nome Nome do destinatário
     * @param string $codigo_inscricao Código da inscrição
     * @param int $prioridade Prioridade do email (0 = normal, 1 = alta)
     * @return bool|int True/ID se bem-sucedido, False se falhar
     */
    public function enviarEmailInscricaoAsync($email, $nome, $codigo_inscricao, $prioridade = 0) {
        if (!$this->modo_async) {
            // Envio direto
            return parent::enviarEmailInscricao($email, $nome, $codigo_inscricao);
        } else {
            // Envio assíncrono via fila
            $params = [
                'codigo_inscricao' => $codigo_inscricao
            ];
            
            // Gerar a mensagem para exibição imediata ao usuário
            $assunto = 'Confirmação de Inscrição - LIBEA Grupo';
            $mensagem = "
            <h2>Confirmação de Inscrição</h2>
            <p>Prezado(a) <strong>{$nome}</strong>,</p>
            <p>Sua inscrição foi recebida com sucesso!</p>
            <p><strong>Código de Inscrição:</strong> {$codigo_inscricao}</p>
            <p>Em breve você receberá um email com mais detalhes sobre seu processo de inscrição.</p>
            <p>Atenciosamente,<br>
            <strong>Equipe LIBEA Grupo</strong></p>
            ";
            
            return $this->queue->adicionarEmail($email, $nome, $assunto, $mensagem, 'inscricao', $params, $prioridade);
        }
    }
    
    /**
     * Envia ou enfileira um email de aprovação de inscrição
     * 
     * @param string $email Email do destinatário
     * @param string $nome Nome do destinatário
     * @param string $codigo_inscricao Código da inscrição
     * @param int $prioridade Prioridade do email (0 = normal, 1 = alta)
     * @return bool|int True/ID se bem-sucedido, False se falhar
     */
    public function enviarEmailInscricaoAprovadaAsync($email, $nome, $codigo_inscricao, $prioridade = 0) {
        if (!$this->modo_async) {
            // Envio direto
            return parent::enviarEmailInscricaoAprovada($email, $nome, $codigo_inscricao);
        } else {
            // Envio assíncrono via fila
            $params = [
                'codigo_inscricao' => $codigo_inscricao
            ];
            
            // Gerar a mensagem para exibição imediata ao usuário
            $assunto = 'Inscrição Aprovada - LIBEA Grupo';
            $mensagem = "
            <h2>Inscrição Aprovada</h2>
            <p>Prezado(a) <strong>{$nome}</strong>,</p>
            <p>Temos o prazer de informar que sua inscrição foi <strong>APROVADA</strong>!</p>
            <p><strong>Código de Inscrição:</strong> {$codigo_inscricao}</p>
            <p>Em breve você receberá um email com mais detalhes sobre como proceder com o pagamento e matrícula.</p>
            <p>Atenciosamente,<br>
            <strong>Equipe LIBEA Grupo</strong></p>
            ";
            
            return $this->queue->adicionarEmail($email, $nome, $assunto, $mensagem, 'inscricao_aprovada', $params, $prioridade);
        }
    }
    
    /**
     * Envia ou enfileira um email de confirmação de pagamento
     * 
     * @param string $email Email do destinatário
     * @param string $nome Nome do destinatário
     * @param string $codigo_inscricao Código da inscrição
     * @param int $prioridade Prioridade do email (0 = normal, 1 = alta)
     * @return bool|int True/ID se bem-sucedido, False se falhar
     */
    public function enviarEmailPagamentoConfirmadoAsync($email, $nome, $codigo_inscricao, $prioridade = 0) {
        if (!$this->modo_async) {
            // Envio direto
            return parent::enviarEmailPagamentoConfirmado($email, $nome, $codigo_inscricao);
        } else {
            // Envio assíncrono via fila
            $params = [
                'codigo_inscricao' => $codigo_inscricao
            ];
            
            // Gerar a mensagem para exibição imediata ao usuário
            $assunto = 'Pagamento Confirmado - LIBEA Grupo';
            $mensagem = "
            <h2>Pagamento Confirmado</h2>
            <p>Prezado(a) <strong>{$nome}</strong>,</p>
            <p>Seu pagamento foi confirmado com sucesso!</p>
            <p><strong>Código de Inscrição:</strong> {$codigo_inscricao}</p>
            <p>Agora você pode prosseguir para completar os dados adicionais da sua matrícula.</p>
            <p>Acesse a página de consulta de inscrição para continuar o processo.</p>
            <p>Atenciosamente,<br>
            <strong>Equipe LIBEA Grupo</strong></p>
            ";
            
            return $this->queue->adicionarEmail($email, $nome, $assunto, $mensagem, 'pagamento_confirmado', $params, $prioridade);
        }
    }
    
    /**
     * Envia ou enfileira um email de confirmação de matrícula
     * 
     * @param string $email Email do destinatário
     * @param string $nome Nome do destinatário
     * @param string $codigo_inscricao Código da inscrição
     * @param int $prioridade Prioridade do email (0 = normal, 1 = alta)
     * @return bool|int True/ID se bem-sucedido, False se falhar
     */
    public function enviarEmailMatriculaConfirmadaAsync($email, $nome, $codigo_inscricao, $prioridade = 0) {
        if (!$this->modo_async) {
            // Envio direto
            return parent::enviarEmailMatriculaConfirmada($email, $nome, $codigo_inscricao);
        } else {
            // Envio assíncrono via fila
            $params = [
                'codigo_inscricao' => $codigo_inscricao
            ];
            
            // Gerar a mensagem para exibição imediata ao usuário
            $assunto = 'Matrícula Confirmada - LIBEA Grupo';
            $mensagem = "
            <h2>Matrícula Confirmada!</h2>
            <p>Prezado(a) <strong>{$nome}</strong>,</p>
            <p>Sua matrícula foi confirmada com sucesso!</p>
            <p><strong>Código de Inscrição:</strong> {$codigo_inscricao}</p>
            <p>Em breve você receberá um email com os detalhes completos da sua matrícula.</p>
            <p>Seja bem-vindo(a) à família LIBEA!</p>
            <p>Atenciosamente,<br>
            <strong>Equipe LIBEA Grupo</strong></p>
            ";
            
            return $this->queue->adicionarEmail($email, $nome, $assunto, $mensagem, 'matricula_confirmada', $params, $prioridade);
        }
    }
    
    /**
     * Envia ou enfileira um email de atribuição de turma
     * 
     * @param string $email Email do destinatário
     * @param string $nome Nome do destinatário
     * @param string $codigo_inscricao Código da inscrição
     * @param string $turma_nome Nome da turma
     * @param string $sala_nome Nome da sala
     * @param string $horario Horário das aulas
     * @param int $prioridade Prioridade do email (0 = normal, 1 = alta)
     * @return bool|int True/ID se bem-sucedido, False se falhar
     */
    public function enviarEmailTurmaAtribuidaAsync($email, $nome, $codigo_inscricao, $turma_nome, $sala_nome, $horario, $prioridade = 0) {
        if (!$this->modo_async) {
            // Envio direto
            return parent::enviarEmailTurmaAtribuida($email, $nome, $codigo_inscricao, $turma_nome, $sala_nome, $horario);
        } else {
            // Envio assíncrono via fila
            $params = [
                'codigo_inscricao' => $codigo_inscricao,
                'turma_nome' => $turma_nome,
                'sala_nome' => $sala_nome,
                'horario' => $horario
            ];
            
            // Gerar a mensagem para exibição imediata ao usuário
            $assunto = 'Turma Atribuída - LIBEA Grupo';
            $mensagem = "
            <h2>Sua Turma foi Atribuída!</h2>
            <p>Prezado(a) <strong>{$nome}</strong>,</p>
            <p>Temos o prazer de informar que você foi atribuído(a) a uma turma!</p>
            <p><strong>Turma:</strong> {$turma_nome}</p>
            <p><strong>Sala:</strong> {$sala_nome}</p>
            <p><strong>Turno:</strong> {$horario}</p>
            <p>Em breve você receberá um email com mais detalhes sobre sua turma e início das aulas.</p>
            <p>Atenciosamente,<br>
            <strong>Equipe LIBEA Grupo</strong></p>
            ";
            
            return $this->queue->adicionarEmail($email, $nome, $assunto, $mensagem, 'turma_atribuida', $params, $prioridade);
        }
    }
}
?>
