<?php
include  "../autoload.php";
header("Content-Type: json");


$data["texto"] = "Ocorreu um erro";
$data["estado"] = "erro";

if(isset($_POST['venda']['cliente'])) {
    $cliente = $_POST['venda']['cliente'];
    $nif = $_POST['venda']['nif'];
    $telefone = $_POST['venda']['telefone'];
    $totalVenda = $_POST['venda']['totalVenda'];
    $valorPago = $_POST['venda']['valorPago'];
    $troco = $_POST['venda']['troco'];
    $user_id = 1;
    $data_hora = time();
    $itensVenda = $_POST['itensVenda'];
    
    $conn = buscaConexao();
    
    // Inserir venda com prepared statement
    $stmt = $conn->prepare("INSERT INTO venda (data_hora, total, valor_pago, troco, cliente, nif, telefone, user_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("idddsisi", $data_hora, $totalVenda, $valorPago, $troco, $cliente, $nif, $telefone, $user_id);
    $insere_venda = $stmt->execute();
    $venda_id = $conn->insert_id;
    $stmt->close();

    foreach ($itensVenda as $item) {
        $produto_id = $item['produto_id'];
        $quant_vendida = $item['quant_vendida'];
        $preco = $item['preco'];
        
        // Consultar produto com prepared statement
        $stmt = $conn->prepare("SELECT stock FROM produto WHERE id = ?");
        $stmt->bind_param("i", $produto_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $dados_produto = $result->fetch_assoc();
        $stock_actual = $dados_produto["stock"];
        $stmt->close();

        if ($stock_actual < $quant_vendida) {
            $data["texto"] = "Produto está sem stock.";
            $data["estado"] = "erro";
            echo json_encode($data);
            exit();
        } else {
            // Inserir item de venda
            $stmt = $conn->prepare("INSERT INTO itens_venda (venda_id, produto_id, quant_vendida, preco) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("iiid", $venda_id, $produto_id, $quant_vendida, $preco);
            $stmt->execute();
            $stmt->close();

            // Atualizar estoque
            $novo_stock = $stock_actual - $quant_vendida;
            $stmt = $conn->prepare("UPDATE produto SET stock = ? WHERE id = ?");
            $stmt->bind_param("ii", $novo_stock, $produto_id);
            $stmt->execute();
            $stmt->close();
        }
    }

    $data["texto"] = null;
    $data["estado"] = "ok";
    $data["venda_id"] = $venda_id;
}

echo json_encode($data);
?>
