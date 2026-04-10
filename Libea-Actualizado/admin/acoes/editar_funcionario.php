<?php
include  "../../autoload.php";
header("Content-Type: json");


$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST["num_agente"]) && isset($_POST["id"])) {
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
    $id = $_POST["id"];
    $pessoa_id = $_POST["pessoa_id"];

    $conn = buscaConexao();

    // Atualiza os dados da pessoa
    $stmt = $conn->prepare("UPDATE pessoa SET nome = ?, data_nascimento = ?, endereco = ?, telefone = ?, genero = ?, email = ?, num_bi = ? WHERE id = ?");
    $stmt->bind_param("sssssssi", $nome, $data_nascimento, $endereco, $telefone, $genero, $email, $num_bi, $pessoa_id);
    $updatePessoa = $stmt->execute();
    $stmt->close();

    // Atualiza os dados do funcionário
    $stmt = $conn->prepare("UPDATE funcionario SET num_agente = ?, cargo = ? WHERE id = ?");
    $stmt->bind_param("ssi", $num_agente, $cargo, $id);
    $updateFuncionario = $stmt->execute();
    $stmt->close();

    // Atualiza os dados do usuário
    $stmt = $conn->prepare("UPDATE usuario SET nome = ?, email = ?, usuario = ? WHERE funcionario_id = ?");
    $stmt->bind_param("sssi", $nome, $email, $usuario, $id);
    $updateUsuario = $stmt->execute();
    $stmt->close();

    if ($updatePessoa && $updateFuncionario && $updateUsuario) {
        // Consulta o funcionário atualizado
        $stmt = $conn->prepare("SELECT * FROM funcionario WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $funcionarioAtualizado = $result->fetch_assoc();
        $stmt->close();

        // Consulta a pessoa atualizada
        $stmt = $conn->prepare("SELECT * FROM pessoa WHERE id = ?");
        $stmt->bind_param("i", $pessoa_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $pessoaAtualizada = $result->fetch_assoc();
        $stmt->close();
        
        $data["texto"] = null;
        $data["estado"] = "ok";
        $data["funcionario_atualizado"] = $funcionarioAtualizado;
        $data["pessoa_atualizada"] = $pessoaAtualizada;
    }
}

echo json_encode($data);
?>