<?php
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../classes/EmailHelperAsync.php';

// Verificar se o usuário está logado
if(!utils::estaLogado()){
    header("Location: ../admin/login.php");
    exit;
}

// Verificar se todos os dados necessários foram enviados
if(!isset($_POST['turma_id']) || !isset($_POST['candidato_id']) || 
   !isset($_POST['inscricao_id']) || !isset($_POST['codigo_inscricao']) || !isset($_POST['curso_id'])) {
    header("Location: ../admin/inscricoes.php?error=parametros_faltando");
    exit;
}

// Obter e sanitizar os dados do formulário
$turma_id = intval($_POST['turma_id']);
$candidato_id = intval($_POST['candidato_id']);
$inscricao_id = intval($_POST['inscricao_id']);
$curso_id = intval($_POST['curso_id']);
$codigo_inscricao = htmlspecialchars($_POST['codigo_inscricao']);

// Obter o nome do candidato e outros dados
$candidato = utils::buscaCandidatoPorId($candidato_id);
if (!$candidato) {
    header("Location: ../admin/inscricoes.php?error=candidato_nao_encontrado");
    exit;
}

// Buscar dados da turma
$turma = new Turma($turma_id);
if (!$turma->id) {
    header("Location: ../admin/realizar-matricula.php?codigo=" . $codigo_inscricao . "&error=turma_nao_encontrada");
    exit;
}

// Conectar ao banco de dados
$conn = buscaConexao();

// Iniciar transação
$conn->begin_transaction();

try {
    // 1. Verificar se já existe um registro do aluno
    $stmt = $conn->prepare("SELECT a.id FROM aluno a WHERE a.candidato_id = ?");
    $stmt->bind_param("i", $candidato_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Aluno já existe, usar o ID existente
        $aluno = $result->fetch_assoc();
        $aluno_id = $aluno['id'];
    } else {
        // Primeiro criar um registro na tabela pessoa
        $stmt->close();
        
        // Obter dados do candidato para criar a pessoa
        $genero = $candidato['sexo'] == 'M' ? 1 : 2; // Converter sexo para formato numérico
        $nome_candidato = $candidato['nome'];
        $morada = $candidato['morada'];
        $telemovel = $candidato['enc_telemovel'];
        $email = $candidato['enc_email'];
        $num_bi = 'Pendente'; // Número de BI provisório
        
        $stmt = $conn->prepare("INSERT INTO pessoa (nome, data_nascimento, endereco, telefone, genero, email, num_bi, data_criacao, data_alteracao) 
                                VALUES (?, CURDATE(), ?, ?, ?, ?, ?, NOW(), NOW())");
        $stmt->bind_param("sssiss", 
            $nome_candidato,
            $morada,
            $telemovel,
            $genero,
            $email,
            $num_bi
        );
        $stmt->execute();
        $pessoa_id = $conn->insert_id;
        $stmt->close();
        
        // Agora criar o registro do aluno
        $stmt = $conn->prepare("INSERT INTO aluno (candidato_id, pessoa_id, data_criacao, data_alteracao) 
                                VALUES (?, ?, NOW(), NOW())");
        $stmt->bind_param("ii", $candidato_id, $pessoa_id);
        $stmt->execute();
        $aluno_id = $conn->insert_id;
        $stmt->close();
    }
    
    // 2. Inserir na tabela matricula
    $stmt = $conn->prepare("INSERT INTO matricula (aluno_id, curso_id, turma_id, data_criacao, data_alteracao) 
                            VALUES (?, ?, ?, NOW(), NOW())");
    $stmt->bind_param("iii", $aluno_id, $curso_id, $turma_id);
    $stmt->execute();
    $stmt->close();
    
    // 3. Atualizar o estado da inscrição para 5 (matriculado)
    $stmt = $conn->prepare("UPDATE inscricao SET estado = 5, data_alteracao = NOW() WHERE id = ?");
    $stmt->bind_param("i", $inscricao_id);
    $stmt->execute();
    $stmt->close();
    
    // Confirmar transação
    $conn->commit();
    
    // Enviar email para o aluno informando sobre a turma atribuída (assíncrono)
    $emailHelper = new EmailHelperAsync();
    $emailHelper->enviarEmailTurmaAtribuidaAsync(
        $candidato['enc_email'],
        $candidato['nome'],
        $codigo_inscricao,
        $turma->sigla,
        $turma->buscaSala(),
        $turma->turno,
        1 // Prioridade alta
    );
    
    // Redirecionar para a página de inscrições com mensagem de sucesso
    header("Location: ../admin/inscricoes.php?success=matricula_realizada&codigo=" . $codigo_inscricao);
    exit;
    
} catch (Exception $e) {
    // Reverter transação em caso de erro
    $conn->rollback();
    
    // Redirecionar para a página de matrícula com mensagem de erro
    header("Location: ../admin/realizar-matricula.php?codigo=" . $codigo_inscricao . "&error=" . urlencode($e->getMessage()));
    exit;
}
?>
