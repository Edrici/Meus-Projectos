<?php
require_once __DIR__ . '/../vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class EmailHelper {
    private $mail;
    
    public function __construct() {
        $this->mail = new PHPMailer(true);
        
        // Configure email settings
        $this->mail->isSMTP();
        $this->mail->Host = 'smtp.gmail.com';
        $this->mail->SMTPAuth = true;
        $this->mail->Username = 'patriciomuzubisimao@gmail.com';
        
        // IMPORTANTE: Substitua pela senha de aplicativo gerada no Google
        // Passos para gerar: 
        // 1. Acesse https://myaccount.google.com/security
        // 2. Ative a verificação em duas etapas
        // 3. Acesse "Senhas de app" e crie uma nova senha para seu aplicativo
        $this->mail->Password = 'eaoh ctuh kzez grgc'; // SUBSTITUA pela senha de app de 16 caracteres
        
        $this->mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mail->Port = 587;
        $this->mail->setFrom('patriciomuzubisimao@gmail.com', 'LIBEA Grupo');
        $this->mail->isHTML(true);
        $this->mail->CharSet = 'UTF-8'; // Definir charset como UTF-8 para suportar acentuação
        
        // Debug para diagnóstico de problemas (1=erros, 2=mensagens, 3=completo)
        $this->mail->SMTPDebug = 2;
        $this->mail->Debugoutput = function($str, $level) {
            error_log("PHPMailer: $str");
        };
    }
    
    /**
     * Método genérico para envio de emails
     * 
     * @param string $email Email do destinatário
     * @param string $nome Nome do destinatário
     * @param string $assunto Assunto do email
     * @param string $mensagem Corpo do email (HTML)
     * @return bool True se o email foi enviado com sucesso, False caso contrário
     */
    public function enviarEmailGenerico($email, $nome, $assunto, $mensagem) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($email, $nome);
            $this->mail->Subject = $assunto;
            $this->mail->Body = $mensagem;
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Erro ao enviar email: " . $e->getMessage());
            return false;
        }
    }
    
    public function enviarEmailInscricao($email, $nome, $codigo_inscricao) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($email, $nome);
            $this->mail->Subject = 'Confirmação de Inscrição - LIBEA Grupo';
            
            // Email body
            $body = "
            <h2>Confirmação de Inscrição</h2>
            <p>Prezado(a) {$nome},</p>
            <p>Sua inscrição foi recebida com sucesso!</p>
            <p><strong>Código de Inscrição:</strong> {$codigo_inscricao}</p>
            <p>Aguarde a análise da sua inscrição pela nossa equipe. Você receberá um email quando sua inscrição for aprovada, com informações para pagamento.</p>
            <p>Você pode consultar o status da sua inscrição a qualquer momento em: 
            <a href='https://libea.it.ao/consultar-inscricao'>Consultar Inscrição</a></p>
            ";
            
            $this->mail->Body = $body;
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Erro ao enviar email: " . $e->getMessage());
            return false;
        }
    }

    public function enviarEmailInscricaoAprovada($email, $nome, $codigo_inscricao) {
        try {
            // Buscar informações do curso
            $conn = buscaConexao();
            $stmt = $conn->prepare("
                SELECT c.nome as curso_nome
                FROM inscricao i 
                JOIN candidato ca ON i.candidato_id = ca.id
                JOIN curso c ON ca.curso_id = c.id
                WHERE i.codigo_inscricao = ?
            ");
            $stmt->bind_param("s", $codigo_inscricao);
            $stmt->execute();
            $result = $stmt->get_result();
            $curso = $result->fetch_assoc();
            $stmt->close();
            
            $curso_nome = $curso['nome'] ?? 'Curso selecionado';
            $valor_matricula = '6.000,00 KZ'; // Valor fixo da matrícula
            $valor_mensalidade = '15.000,00 KZ'; // Valor da primeira mensalidade
            
            $this->mail->clearAddresses();
            $this->mail->addAddress($email, $nome);
            $this->mail->Subject = 'Inscrição Aprovada - LIBEA Grupo';
            
            // Email body
            $body = "
            <h2>Inscrição Aprovada</h2>
            <p>Prezado(a) <strong>{$nome}</strong>,</p>
            <p>Temos o prazer de informar que sua inscrição para o curso <strong>{$curso_nome}</strong> foi <strong>APROVADA</strong>!</p>
            <p><strong>Código de Inscrição:</strong> {$codigo_inscricao}</p>
            
            <h3>Informações para Pagamento:</h3>
            <table border='1' cellpadding='5' style='border-collapse: collapse; width: 100%; max-width: 500px;'>
                <tr>
                    <th style='background-color: #f2f2f2; text-align: left;'>Banco</th>
                    <td>BAI - Banco Angolano de Investimentos</td>
                </tr>
                <tr>
                    <th style='background-color: #f2f2f2; text-align: left;'>Titular da Conta</th>
                    <td>LIBEA Grupo</td>
                </tr>
                <tr>
                    <th style='background-color: #f2f2f2; text-align: left;'>Nº da Conta</th>
                    <td>123456789</td>
                </tr>
                <tr>
                    <th style='background-color: #f2f2f2; text-align: left;'>IBAN</th>
                    <td>AO06004000005534998710117</td>
                </tr>
                <tr>
                    <th style='background-color: #f2f2f2; text-align: left;'>Valor da Matrícula</th>
                    <td><strong>{$valor_matricula}</strong></td>
                </tr>
                <tr>
                    <th style='background-color: #f2f2f2; text-align: left;'>Valor da Primeira Mensalidade</th>
                    <td><strong>{$valor_mensalidade}</strong></td>
                </tr>
                <tr>
                    <th style='background-color: #f2f2f2; text-align: left;'>Valor Total a Pagar</th>
                    <td><strong>21.000,00 KZ</strong> (Matrícula + Primeira Mensalidade)</td>
                </tr>
            </table>
            
            <h3>Próximos Passos:</h3>
            <ol>
                <li>Realize o pagamento da matrícula <strong>e da primeira mensalidade</strong> através de transferência bancária ou depósito.</li>
                <li>Guarde o comprovativo de pagamento (recibo, screenshot da transferência).</li>
                <li>Acesse a página de consulta de inscrição em <a href='https://libea.it.ao/consultar-inscricao'>https://libea.it.ao/consultar-inscricao</a>.</li>
                <li>Digite seu código de inscrição: <strong>{$codigo_inscricao}</strong> e clique em \"Consultar\".</li>
                <li>Na página de detalhes da sua inscrição, você encontrará a seção \"Enviar Comprovativo de Pagamento\".</li>
                <li>Faça o upload do comprovativo em formato PDF, JPG ou PNG (tamanho máximo: 5MB).</li>
            </ol>
            
            <p><strong>Importante:</strong> Após o envio do comprovativo, nossa equipe irá analisar e confirmar o pagamento em até 48 horas úteis. Você receberá um email quando seu pagamento for confirmado.</p>
            
            <p>Em caso de dúvidas, entre em contato conosco pelo email <a href='mailto:secretaria@libea.it.ao'>secretaria@libea.it.ao</a> ou pelo telefone +244 923 456 789.</p>
            
            <p>Atenciosamente,<br>
            <strong>Equipe LIBEA Grupo</strong></p>
            ";
            
            $this->mail->Body = $body;
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Erro ao enviar email: " . $e->getMessage());
            return false;
        }
    }

    public function enviarEmailInscricaoRejeitada($email, $nome, $codigo_inscricao) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($email, $nome);
            $this->mail->Subject = 'Inscrição Não Aprovada - LIBEA Grupo';
            
            // Email body
            $body = "
            <h2>Inscrição Não Aprovada</h2>
            <p>Prezado(a) {$nome},</p>
            <p>Lamentamos informar que sua inscrição com código <strong>{$codigo_inscricao}</strong> não foi aprovada neste momento.</p>
            
            <p>Isto pode ocorrer por diversos motivos, como documentação incompleta, vagas limitadas ou critérios específicos de seleção.</p>
            
            <p>Para mais informações, entre em contato com nossa secretaria através do telefone: (XX) XXXX-XXXX ou pelo email: contato@libeagrupo.com</p>
            
            <p>Agradecemos seu interesse em nossa instituição e esperamos poder atendê-lo em futuras oportunidades.</p>
            ";
            
            $this->mail->Body = $body;
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Erro ao enviar email: " . $e->getMessage());
            return false;
        }
    }

    public function enviarEmailPagamentoConfirmado($email, $nome, $codigo_inscricao) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($email, $nome);
            $this->mail->Subject = 'Pagamento Confirmado - LIBEA Grupo';
            
            // Email body
            $body = "
            <h2>Pagamento Confirmado</h2>
            <p>Prezado(a) {$nome},</p>
            <p>Temos o prazer de informar que seu pagamento da matrícula foi <strong>CONFIRMADO</strong>!</p>
            <p><strong>Código de Inscrição:</strong> {$codigo_inscricao}</p>
            
            <p>Você já está quase concluindo seu processo de ingresso na nossa instituição. Em breve, nossa equipe entrará em contato para informar sobre a turma designada e a data de início das aulas.</p>
            
            <p>Você pode verificar o status atual da sua matrícula em: 
            <a href='https://libea.it.ao/consultar-inscricao'>Consultar Inscrição</a></p>
            
            <p>Bem-vindo(a) à família LIBEA!</p>
            ";
            
            $this->mail->Body = $body;
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Erro ao enviar email: " . $e->getMessage());
            return false;
        }
    }

    public function enviarEmailPagamentoRejeitado($email, $nome, $codigo_inscricao) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($email, $nome);
            $this->mail->Subject = 'Comprovativo de Pagamento Não Aceito - LIBEA Grupo';
            
            // Email body
            $body = "
            <h2>Comprovativo de Pagamento Não Aceito</h2>
            <p>Prezado(a) {$nome},</p>
            <p>Lamentamos informar que o comprovativo de pagamento enviado para a inscrição <strong>{$codigo_inscricao}</strong> não pôde ser aceito.</p>
            
            <p>Isto pode ocorrer pelos seguintes motivos:</p>
            <ul>
                <li>Comprovativo ilegível ou com qualidade insuficiente</li>
                <li>Valor de pagamento incorreto</li>
                <li>Dados bancários inconsistentes</li>
                <li>Outros problemas com a documentação</li>
            </ul>
            
            <p>Por favor, envie um novo comprovativo através da página: 
            <a href='https://libea.it.ao/consultar-inscricao'>Consultar Inscrição</a></p>
            
            <p>Para mais informações, entre em contato com nossa secretaria através do telefone: (XX) XXXX-XXXX ou pelo email: contato@libeagrupo.com</p>
            ";
            
            $this->mail->Body = $body;
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Erro ao enviar email: " . $e->getMessage());
            return false;
        }
    }

    public function enviarEmailMatriculaConfirmada($email, $nome, $codigo_inscricao) {
        try {
            $this->mail->clearAddresses();
            $this->mail->addAddress($email, $nome);
            $this->mail->Subject = 'Matrícula Confirmada - LIBEA Grupo';
            
            // Email body
            $body = "
            <h2>Matrícula Confirmada!</h2>
            <p>Prezado(a) {$nome},</p>
            <p>Temos o prazer de informar que sua matrícula foi <strong>FINALIZADA COM SUCESSO</strong>!</p>
            <p><strong>Código de Inscrição:</strong> {$codigo_inscricao}</p>
            
            <h3>Informações Importantes:</h3>
            <ul>
                <li>As aulas terão início em: [DATA DE INÍCIO]</li>
                <li>Horário de funcionamento da secretaria: Segunda a Sexta, das 8h às 17h</li>
                <li>Traga seu documento de identidade no primeiro dia de aula</li>
            </ul>
            
            <p>Você receberá em breve um email com mais detalhes sobre sua turma, horários e materiais necessários.</p>
            
            <p>Seja bem-vindo(a) à família LIBEA! Estamos muito felizes em tê-lo(a) connosco.</p>
            ";
            
            $this->mail->Body = $body;
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Erro ao enviar email: " . $e->getMessage());
            return false;
        }
    }

    public function enviarEmailTurmaAtribuida($email, $nome, $codigo_inscricao, $turma_nome, $sala_nome, $horario) {
        try {
            // Buscar informações do curso (opcional)
            $conn = buscaConexao();
            $stmt = $conn->prepare("SELECT c.nome as curso_nome FROM inscricao i JOIN candidato ca ON i.candidato_id = ca.id JOIN curso c ON ca.curso_id = c.id WHERE i.codigo_inscricao = ?");
            $stmt->bind_param("s", $codigo_inscricao);
            $stmt->execute();
            $result = $stmt->get_result();
            $curso = $result->fetch_assoc();
            $stmt->close();
            
            $curso_nome = $curso['curso_nome'] ?? 'seu curso';
            
            $this->mail->clearAddresses();
            $this->mail->addAddress($email, $nome);
            $this->mail->Subject = 'Turma Atribuída - LIBEA Grupo';
            
            // Email body
            $body = "
            <h2>Sua Turma foi Atribuída!</h2>
            <p>Prezado(a) <strong>{$nome}</strong>,</p>
            <p>Temos o prazer de informar que você foi atribuído(a) a uma turma para iniciar suas aulas em {$curso_nome}!</p>
            <p><strong>Código de Inscrição:</strong> {$codigo_inscricao}</p>
            
            <h3>Detalhes da sua Turma:</h3>
            <table border='1' cellpadding='5' style='border-collapse: collapse; width: 100%; max-width: 500px;'>
                <tr>
                    <th style='background-color: #f2f2f2; text-align: left;'>Turma</th>
                    <td><strong>{$turma_nome}</strong></td>
                </tr>
                <tr>
                    <th style='background-color: #f2f2f2; text-align: left;'>Sala</th>
                    <td>{$sala_nome}</td>
                </tr>
                <tr>
                    <th style='background-color: #f2f2f2; text-align: left;'>Horário</th>
                    <td>{$horario}</td>
                </tr>
            </table>
            
            <h3>Próximos Passos:</h3>
            <ol>
                <li>Apresente-se no primeiro dia de aulas com seu documento de identidade.</li>
                <li>Verifique a lista de materiais necessários para seu curso na nossa página: <a href='https://libea.it.ao/materiais'>Lista de Materiais</a>.</li>
                <li>Em caso de dúvidas, entre em contato com nossa secretaria pelo telefone +244 923 456 789.</li>
            </ol>
            
            <p>Você também pode consultar informações sobre sua turma a qualquer momento em: 
            <a href='https://libea.it.ao/consultar-inscricao'>Consultar Inscrição</a>, usando seu código de inscrição.</p>
            
            <p>Estamos ansiosos para recebê-lo(a) no primeiro dia de aula!</p>
            
            <p>Atenciosamente,<br>
            <strong>Equipe LIBEA Grupo</strong></p>
            ";
            
            $this->mail->Body = $body;
            $this->mail->send();
            return true;
        } catch (Exception $e) {
            error_log("Erro ao enviar email: " . $e->getMessage());
            return false;
        }
    }
}
