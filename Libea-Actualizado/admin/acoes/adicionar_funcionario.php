<?php
include  "../../autoload.php";
header("Content-Type: json");

$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["num_agente"])) {
    $num_agente = $_POST["num_agente"];
    $nome = $_POST["nome"];
    $cargo = $_POST["cargo"];
    $telefone = $_POST["telefone"];
    $data_nascimento = $_POST["data_nascimento"]; 
    $endereco = $_POST["endereco"]; 
    $genero = $_POST["genero"]; 
    $email = $_POST["email"]; 
    $num_bi = $_POST["num_bi"]; 
    $usuario = $_POST["usuario"];

    $conn = buscaConexao();

    // INSERIR PESSOA
    $stmt = $conn->prepare("INSERT INTO pessoa (nome, data_nascimento, endereco, telefone, genero, email, num_bi) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $nome, $data_nascimento, $endereco, $telefone, $genero, $email, $num_bi);
    $insere = $stmt->execute();
    $pessoa_id = $conn->insert_id;
    $stmt->close();

    // INSERIR FUNCIONARIO
    $stmt = $conn->prepare("INSERT INTO funcionario (num_agente, cargo, pessoa_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $num_agente, $cargo, $pessoa_id);
    $insere2 = $stmt->execute();
    $funcionario_id = $conn->insert_id;
    $stmt->close();

    // INSERIR USUARIO
    $senha = md5($num_agente);
    $nivel_acesso = 1;
    $stmt = $conn->prepare("INSERT INTO usuario (nome, email, usuario, senha, nivel_acesso, funcionario_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssis", $nome, $email, $usuario, $senha, $nivel_acesso, $funcionario_id);
    $insere3 = $stmt->execute();
    $stmt->close();
    
    if ($insere) {
        // Consulta o funcionário recém-criado
        $stmt = $conn->prepare("SELECT * FROM funcionario WHERE id = ?");
        $stmt->bind_param("i", $funcionario_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $novoFuncionario = $result->fetch_assoc();
        $stmt->close();
        
        $data["texto"] = null;
        $data["estado"] = "ok";
        $data["novo_funcionario"] = $novoFuncionario;
    }
}

echo json_encode($data);
?>
