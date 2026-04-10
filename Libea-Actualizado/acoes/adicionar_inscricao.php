<?php
include "../autoload.php";
require_once __DIR__ . '/../classes/EmailHelperAsync.php';
header("Content-Type: application/json");

$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["nome"]) && isset($_POST["curso_id"])) {
    $conn = buscaConexao();
    
    // Dados básicos do candidato
    $nome = htmlspecialchars(trim($_POST["nome"]), ENT_QUOTES, 'UTF-8');
    $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
    $telemovel = htmlspecialchars(trim($_POST["telemovel"]), ENT_QUOTES, 'UTF-8');
    $curso_id = filter_var($_POST["curso_id"], FILTER_SANITIZE_NUMBER_INT);
    $sexo = htmlspecialchars(trim($_POST["sexo"]), ENT_QUOTES, 'UTF-8');
    $nacionalidade = htmlspecialchars(trim($_POST["nacionalidade"]), ENT_QUOTES, 'UTF-8');
    $morada = htmlspecialchars(trim($_POST["morada"]), ENT_QUOTES, 'UTF-8');
    $classe = htmlspecialchars(trim($_POST["classe"]), ENT_QUOTES, 'UTF-8');
    
    // Valores padrão para os campos que serão preenchidos na matrícula
    $nome_pai = "A ser preenchido na matrícula";
    $nome_mae = "A ser preenchido na matrícula";
    $media_final = 0; // Valor padrão para média final
    $periodo = 1; // Valor padrão (1 = manhã)
    $trabalha = 0; // Valor padrão (0 = não)
    $tipo_trabalho = NULL; // Valor padrão NULL para enum
    $ocupacao = NULL; // Usar NULL em vez de string vazia
    $situacao_militar = NULL; // Usar NULL em vez de string vazia
    $tem_irmaos = 0; // Valor padrão (0 = não)
    $problemas_medicos = 0; // Valor padrão (0 = não)
    $apto_ed_fisica = 1; // Valor padrão (1 = sim)
    
    // Dados do encarregado de educação (a serem preenchidos na matrícula)
    $enc_nome = "A ser preenchido na matrícula";
    $enc_parentesco = "A ser preenchido na matrícula";
    $enc_morada = "A ser preenchido na matrícula";
    $enc_telemovel = $telemovel; // Usar telemóvel do candidato como padrão temporário
    $enc_email = $email; // Usar email do candidato como padrão temporário
    $enc_empresa = NULL; // Usar NULL em vez de string vazia
    $enc_ocupacao = "A ser preenchido na matrícula";
    $observacoes = "Inscrição realizada via formulário simplificado. Dados complementares a serem preenchidos na matrícula.";
    
    // Directories for uploads
    $foto_dir = "../upload/fotos/candidatos/";
    $doc_dir = "../upload/documentos/candidatos/";
    
    // Create directories if they don't exist
    if (!file_exists($foto_dir)) {
        mkdir($foto_dir, 0777, true);
    }
    
    if (!file_exists($doc_dir)) {
        mkdir($doc_dir, 0777, true);
    }
    
    // Process photo upload
    $foto_path = "";
    if(isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
        $extensao = pathinfo($_FILES["foto"]["name"], PATHINFO_EXTENSION);
        $novo_nome = uniqid() . "." . $extensao;
        
        if(move_uploaded_file($_FILES["foto"]["tmp_name"], $foto_dir . $novo_nome)) {
            $foto_path = "/upload/fotos/candidatos/" . $novo_nome;
        } else {
            $data["texto"] = "Erro ao fazer upload da foto";
            echo json_encode($data);
            exit;
        }
    } else {
        $data["texto"] = "Nenhuma foto foi enviada ou houve erro no upload";
        echo json_encode($data);
        exit;
    }
    
    // Process BI document upload
    $bi_path = "";
    if(isset($_FILES["bi_pdf"]) && $_FILES["bi_pdf"]["error"] == 0) {
        $extensao = pathinfo($_FILES["bi_pdf"]["name"], PATHINFO_EXTENSION);
        $novo_nome = uniqid() . "." . $extensao;
        
        if(move_uploaded_file($_FILES["bi_pdf"]["tmp_name"], $doc_dir . $novo_nome)) {
            $bi_path = "/upload/documentos/candidatos/" . $novo_nome;
        } else {
            $data["texto"] = "Erro ao fazer upload do BI";
            echo json_encode($data);
            exit;
        }
    } else {
        $data["texto"] = "Nenhum documento de BI foi enviado ou houve erro no upload";
        echo json_encode($data);
        exit;
    }
    
    // Process certificate upload
    $cert_path = "";
    if(isset($_FILES["certificado"]) && $_FILES["certificado"]["error"] == 0) {
        $extensao = pathinfo($_FILES["certificado"]["name"], PATHINFO_EXTENSION);
        $novo_nome = uniqid() . "." . $extensao;
        
        if(move_uploaded_file($_FILES["certificado"]["tmp_name"], $doc_dir . $novo_nome)) {
            $cert_path = "/upload/documentos/candidatos/" . $novo_nome;
        } else {
            $data["texto"] = "Erro ao fazer upload do certificado";
            echo json_encode($data);
            exit;
        }
    } else {
        $data["texto"] = "Nenhum certificado foi enviado ou houve erro no upload";
        echo json_encode($data);
        exit;
    }
    
    // Insert candidate with prepared statement
    $stmt = $conn->prepare("INSERT INTO candidato (
        nome, nome_pai, nome_mae, media_final, curso_id, 
        foto, anexo_bi, anexo_cert, sexo, 
        nacionalidade, morada, classe, periodo,
        trabalha, tipo_trabalho, ocupacao, situacao_militar,
        tem_irmaos, problemas_medicos, apto_ed_fisica,
        enc_nome, enc_parentesco, enc_morada, enc_telemovel,
        enc_email, enc_empresa, enc_ocupacao, observacoes,
        data_criacao, data_alteracao
    ) VALUES (
        ?, ?, ?, ?, ?,
        ?, ?, ?, ?, 
        ?, ?, ?, ?, 
        ?, ?, ?, ?,
        ?, ?, ?,
        ?, ?, ?, ?,
        ?, ?, ?, ?,
        NOW(), NOW()
    )");
    
    $stmt->bind_param("ssssisssssssisssssssssssssss", 
        $nome, $nome_pai, $nome_mae, $media_final, $curso_id,
        $foto_path, $bi_path, $cert_path, $sexo,
        $nacionalidade, $morada, $classe, $periodo,
        $trabalha, $tipo_trabalho, $ocupacao, $situacao_militar,
        $tem_irmaos, $problemas_medicos, $apto_ed_fisica,
        $enc_nome, $enc_parentesco, $enc_morada, $enc_telemovel,
        $enc_email, $enc_empresa, $enc_ocupacao, $observacoes
    );
    
    $insere = $stmt->execute();
    $candidato_id = $conn->insert_id;
    $stmt->close();
    
    if ($insere) {
        // Generate unique inscription code
        $codigo_inscricao = strtoupper(uniqid('INS'));
        
        // Insert inscription record with prepared statement
        $stmt = $conn->prepare("INSERT INTO inscricao (candidato_id, curso_id, estado, codigo_inscricao, data_criacao, data_alteracao) 
                          VALUES (?, ?, '0', ?, NOW(), NOW())");
        $stmt->bind_param("iis", $candidato_id, $curso_id, $codigo_inscricao);
        $insere_inscricao = $stmt->execute();
        $stmt->close();
        
        if ($insere_inscricao) {
            // Enviar e-mail de confirmação de forma assíncrona
            $emailHelper = new EmailHelperAsync();
            $ok = $emailHelper->enviarEmailInscricaoAsync($enc_email, $nome, $codigo_inscricao, 1); // Prioridade alta
            
            // Sempre retorna sucesso para o usuário, mesmo que o email seja enviado depois
            $data["estado"] = "ok";
            $data["texto"] = "Inscrição realizada com sucesso! Um email de confirmação foi enviado para {$enc_email}.";
            $data["codigo_inscricao"] = $codigo_inscricao;
        } else {
            $data["texto"] = "Erro ao criar inscrição: " . $conn->error;
        }
    } else {
        $data["texto"] = "Erro ao cadastrar candidato: " . $conn->error;
    }
}

echo json_encode($data);

/**
 * Process file upload
 * @param array $file The file data from $_FILES
 * @param string $target_dir Target directory
 * @param array $allowed_types Allowed file types
 * @return string|null Path to the uploaded file or null if error
 */
function processarUpload($file, $target_dir, $allowed_types = []) {
    if (!$file || $file["error"] != 0) {
        return null;
    }
    
    $extensao = pathinfo($file["name"], PATHINFO_EXTENSION);
    
    // Verify file type if needed
    if (!empty($allowed_types) && !in_array($extensao, $allowed_types)) {
        return null;
    }
    
    $novo_nome = uniqid() . "." . $extensao;
    if (move_uploaded_file($file["tmp_name"], $target_dir . $novo_nome)) {
        return str_replace("../", "/", $target_dir) . $novo_nome;
    }
    
    return null;
}
