<?php

class BuscaInscricao {
    
    /**
     * Busca uma inscrição pelo código
     * @param string $codigo Código da inscrição
     * @return array|null Dados da inscrição ou null se não encontrada
     */
    public static function porCodigo($codigo) {
        $conn = buscaConexao();
        
        // Sanitizar entrada
        $codigo = htmlspecialchars($codigo ?? '');
        
        // Usar prepared statement para evitar injeção SQL
        $sql = "SELECT i.*, c.nome as curso_nome, ca.nome as candidato_nome 
                FROM inscricao i 
                JOIN candidato ca ON i.candidato_id = ca.id
                JOIN curso c ON ca.curso_id = c.id 
                WHERE i.codigo_inscricao = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $codigo);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $inscricao = $result->fetch_assoc();
            $stmt->close();
            return $inscricao;
        } else {
            $stmt->close();
            return null;
        }
    }
    
    /**
     * Busca inscrições com paginação
     * @param int $pagina Número da página
     * @param string $condicoes Condições adicionais para a consulta
     * @param int $limite Limite de registros por página
     * @return array Dados das inscrições e informações de paginação
     */
    public static function listar($pagina = 1, $condicoes = "", $limite = 10) {
        $conn = buscaConexao();
        
        // Validar entradas
        $pagina = filter_var($pagina, FILTER_VALIDATE_INT) ? $pagina : 1;
        $limite = filter_var($limite, FILTER_VALIDATE_INT) ? $limite : 10;
        
        // Consulta base para contar total de registros
        $baseQuery = "SELECT i.id FROM inscricao i WHERE i.id != '0' $condicoes";
        $query1 = $conn->query($baseQuery);
        $total = $query1->num_rows;
        
        // Calcular paginação
        $paginas = ceil($total/$limite);
        $inicio = ($pagina*$limite)-$limite;
        $dadosArray = array();
        
        // Consulta para buscar dados paginados
        $query = $conn->query("SELECT i.*, c.nome as curso_nome, ca.nome as candidato_nome 
                              FROM inscricao i 
                              JOIN candidato ca ON i.candidato_id = ca.id
                              JOIN curso c ON ca.curso_id = c.id 
                              WHERE i.id != '0' $condicoes 
                              ORDER BY i.data_criacao DESC 
                              LIMIT $inicio,$limite");
        
        while($u = $query->fetch_assoc()){
            $dados["id"] = $u["id"];
            $dados["codigo_inscricao"] = $u["codigo_inscricao"];
            $dados["candidato_nome"] = htmlspecialchars($u["candidato_nome"], ENT_QUOTES, 'UTF-8');
            $dados["curso_nome"] = htmlspecialchars($u["curso_nome"], ENT_QUOTES, 'UTF-8');
            $dados["estado"] = $u["estado"];
            $dados["estado_pagamento"] = $u["estado_pagamento"] ?? 'pendente';
            $dados["data_criacao"] = $u["data_criacao"];
            $dadosArray[] = $dados;
        }
        
        $data["data"] = $dadosArray;
        $data["paginas"] = $paginas;
        $data["total"] = $total;
        
        return $data;
    }
    
    /**
     * Atualiza o status de pagamento de uma inscrição
     * @param string $codigo Código da inscrição
     * @param string $status Novo status (pendente, pago, rejeitado)
     * @param string $comprovativo Caminho do arquivo de comprovativo (opcional)
     * @return bool Sucesso da operação
     */
    public static function atualizarStatusPagamento($codigo, $status, $comprovativo = null) {
        $conn = buscaConexao();
        
        // Validar status
        $statusValidos = ['pendente', 'pago', 'rejeitado'];
        if (!in_array($status, $statusValidos)) {
            return false;
        }
        
        // Preparar consulta
        $sql = "UPDATE inscricao SET estado_pagamento = ?, data_pagamento = NOW()";
        $params = [$status];
        $types = "s";
        
        // Adicionar comprovativo se fornecido
        if ($comprovativo !== null) {
            $sql .= ", comprovativo_pagamento = ?";
            $params[] = $comprovativo;
            $types .= "s";
        }
        
        $sql .= " WHERE codigo_inscricao = ?";
        $params[] = $codigo;
        $types .= "s";
        
        // Executar consulta
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $result = $stmt->execute();
        $stmt->close();
        
        return $result;
    }
}