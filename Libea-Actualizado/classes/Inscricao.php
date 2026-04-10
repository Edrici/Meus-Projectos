<?php

class Inscricao {
    public $id;
    public $codigo_inscricao;
    public $candidato_id;
    public $curso_id;
    public $estado; // 0 = pendente, 1 = aprovado/pagamento confirmado, 2 = rejeitado, 3 = pagamento em análise, 4 = pagamento rejeitado, 5 = matriculado
    public $data_criacao;
    public $data_alteracao;
    public $comprovativo_pagamento;
    public $data_upload_comprovativo;
    public $data_pagamento;
    
    // Dados relacionados
    public $candidato_nome;
    public $curso_nome;
    
    // Propriedades virtuais (não existem na tabela)
    public $estado_pagamento = 'pendente'; // Estado do pagamento baseado na lógica de negócio
    
    public function __construct($id = null) {
        if ($id) {
            $this->id = $id;
            $this->carregar();
        }
    }
    
    public function carregar() {
        $conn = buscaConexao();
        
        // Usar prepared statements para prevenir SQL injection
        $stmt = $conn->prepare("
            SELECT i.*, c.nome as candidato_nome, cu.nome as curso_nome 
            FROM inscricao i
            LEFT JOIN candidato c ON i.candidato_id = c.id
            LEFT JOIN curso cu ON i.curso_id = cu.id
            WHERE i.id = ?
        ");
        
        $stmt->bind_param("i", $this->id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $dados = $result->fetch_assoc();
            $this->codigo_inscricao = $dados['codigo_inscricao'];
            $this->candidato_id = $dados['candidato_id'];
            $this->curso_id = $dados['curso_id'];
            $this->estado = $dados['estado'];
            $this->data_criacao = $dados['data_criacao'];
            $this->data_alteracao = $dados['data_alteracao'];
            $this->candidato_nome = $dados['candidato_nome'];
            $this->curso_nome = $dados['curso_nome'];
            
            // Carregar informações de pagamento
            $this->comprovativo_pagamento = isset($dados['comprovativo_pagamento']) ? $dados['comprovativo_pagamento'] : null;
            $this->data_upload_comprovativo = isset($dados['data_upload_comprovativo']) ? $dados['data_upload_comprovativo'] : null;
            $this->data_pagamento = isset($dados['data_pagamento']) ? $dados['data_pagamento'] : null;
            
            // Definir estado_pagamento com base na lógica de negócio
            if ($this->estado == 5 || !empty($this->data_pagamento)) {
                $this->estado_pagamento = 'pago';
            } elseif (!empty($this->comprovativo_pagamento)) {
                $this->estado_pagamento = 'em_analise';
            } else {
                $this->estado_pagamento = 'pendente';
            }
        }
        
        $stmt->close();
    }
    
    public function salvar() {
        $conn = buscaConexao();
        
        if ($this->id) {
            // Atualizar registro existente
            $stmt = $conn->prepare("
                UPDATE inscricao SET 
                    candidato_id = ?,
                    curso_id = ?,
                    estado = ?,
                    data_alteracao = NOW()
                WHERE id = ?
            ");
            
            $stmt->bind_param("iiii", 
                $this->candidato_id,
                $this->curso_id,
                $this->estado,
                $this->id
            );
            
            $stmt->execute();
            $result = $stmt->affected_rows > 0;
            $stmt->close();
            return $result;
        } else {
            // Inserir novo registro
            $codigo = $this->gerarCodigoInscricao();
            
            $stmt = $conn->prepare("
                INSERT INTO inscricao (
                    codigo_inscricao, candidato_id, curso_id, estado, 
                    data_criacao, data_alteracao
                ) VALUES (?, ?, ?, ?, NOW(), NOW())
            ");
            
            $estado = 0; // Pendente por padrão
            
            $stmt->bind_param("siis", 
                $codigo,
                $this->candidato_id,
                $this->curso_id,
                $estado
            );
            
            $stmt->execute();
            $this->id = $conn->insert_id;
            $this->codigo_inscricao = $codigo;
            $this->estado = $estado;
            $this->data_criacao = date('Y-m-d H:i:s');
            $this->data_alteracao = date('Y-m-d H:i:s');
            
            $result = $stmt->affected_rows > 0;
            $stmt->close();
            return $result;
        }
    }
    
    private function gerarCodigoInscricao() {
        // Gerar código único para a inscrição (ano + mês + 4 dígitos aleatórios)
        $ano = date('Y');
        $mes = date('m');
        $aleatorio = rand(1000, 9999);
        return "INS-{$ano}{$mes}-{$aleatorio}";
    }
    
    public function aprovar() {
        $this->estado = 1; // Aprovado
        return $this->salvar();
    }
    
    public function rejeitar() {
        $this->estado = 2; // Rejeitado
        return $this->salvar();
    }
    
    // Método para carregar inscrição pelo código
    public static function buscarPorCodigo($codigo) {
        $conn = buscaConexao();
        
        $stmt = $conn->prepare("SELECT id FROM inscricao WHERE codigo_inscricao = ?");
        $stmt->bind_param("s", $codigo);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $stmt->close();
            return new Inscricao($row['id']);
        }
        
        $stmt->close();
        return null;
    }
    
    /**
     * Retorna um badge HTML com o estado da inscrição
     * @return string Badge HTML
     */
    public function getEstadoBadge() {
        switch($this->estado) {
            case 0:
                return '<span class="badge badge-warning">Pendente</span>';
            case 1:
                return '<span class="badge badge-info">Aprovado</span>';
            case 2:
                return '<span class="badge badge-danger">Rejeitado</span>';
            case 3:
                return '<span class="badge badge-warning">Pagamento em Análise</span>';
            case 4:
                return '<span class="badge badge-danger">Pagamento Rejeitado</span>';
            case 5:
                return '<span class="badge badge-primary">Matriculado</span>';
            default:
                return '<span class="badge badge-secondary">Desconhecido</span>';
        }
    }
    
    /**
     * Retorna um badge HTML com o estado do pagamento
     * @return string Badge HTML
     */
    public function getEstadoPagamentoBadge() {
        // Verificar o estado do pagamento com base na lógica de negócio
        if ($this->estado == 5 || !empty($this->data_pagamento)) {
            return '<span class="badge badge-success">Pago</span>';
        } elseif (!empty($this->comprovativo_pagamento)) {
            return '<span class="badge badge-warning">Em Análise</span>';
        } elseif ($this->estado == 1) {
            return '<span class="badge badge-warning">Pendente</span>';
        } else {
            return '<span class="badge badge-secondary">N/A</span>';
        }
    }
}
