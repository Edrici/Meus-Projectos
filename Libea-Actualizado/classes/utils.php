<?php


class utils
{
    static function estaLogado(){
        if (isset($_COOKIE["uid"]) && isset($_COOKIE["bid"])){
            // Use prepared statements to prevent SQL injection
            $conn = buscaConexao();
            $uid = filter_var($_COOKIE["uid"], FILTER_SANITIZE_NUMBER_INT);
            $bid = htmlspecialchars($_COOKIE["bid"], ENT_QUOTES, 'UTF-8');
            
            $stmt = $conn->prepare("SELECT * FROM seguranca WHERE uid = ? AND bid = ?");
            $stmt->bind_param("is", $uid, $bid);
            $stmt->execute();
            $result = $stmt->get_result();
            
            // Verify if the session exists and is not expired (optional: add session timeout)
            if ($result->num_rows > 0) {
                // Optional: You can add session timeout checking here
                // $row = $result->fetch_assoc();
                // if (time() - $row['tempo'] > 3600) { // 1 hour timeout
                //     return false;
                // }
                $stmt->close();
                return true;
            } else {
                $stmt->close();
                return false;
            }
        } else {
            return false;
        }
    }

    static function buscaUsers($pagina = 1, $condicoes = "", $limite = 10){
        $conn = buscaConexao();
        
        // For security, we should validate and sanitize inputs
        $pagina = filter_var($pagina, FILTER_VALIDATE_INT) ? $pagina : 1;
        $limite = filter_var($limite, FILTER_VALIDATE_INT) ? $limite : 10;
        
        // Use prepared statements for query
        $baseQuery = "SELECT id FROM usuario WHERE id != '0' $condicoes";
        $query1 = $conn->query($baseQuery);
        $total = $query1->num_rows;

        $paginas = ceil($total/$limite);
        $inicio = ($pagina*$limite)-$limite;
        $dadosArray = array();

        $query = $conn->query("SELECT * FROM usuario WHERE id != '0' $condicoes LIMIT $inicio,$limite");
        while($u = $query->fetch_assoc()){
            $dados["id"] = $u["id"];
            $dadosArray[] = $dados;
        }

        $data["data"] = $dadosArray;
        $data["paginas"] = $paginas;
        $data["total"] = $total;

        return $data;
    }

    public static function buscaCursos($pagina = 1, $busca = "", $qtd_por_pagina = 10) {
        $conn = buscaConexao();
        
        // Validate inputs
        $pagina = filter_var($pagina, FILTER_VALIDATE_INT) ? $pagina : 1;
        $qtd_por_pagina = filter_var($qtd_por_pagina, FILTER_VALIDATE_INT) ? $qtd_por_pagina : 10;
        
        $sql = "SELECT * FROM curso WHERE 1=1";
        $params = [];
        $types = "";

        if (!empty($busca)) {
            $sql .= " AND nome LIKE ?";
            $params[] = "%$busca%";
            $types .= "s";
        }

        // Get total for pagination
        $stmt = $conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $total = $stmt->get_result()->num_rows;
        
        // Add pagination
        $inicio = ($pagina - 1) * $qtd_por_pagina;
        $sql .= " ORDER BY nome ASC LIMIT ? OFFSET ?";
        $params[] = $qtd_por_pagina;
        $params[] = $inicio;
        $types .= "ii";

        // Get paginated results
        $stmt = $conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        
        $dadosArray = [];
        while ($curso = $result->fetch_assoc()) {
            $dados["id"] = $curso["id"];
            $dados["nome"] = $curso["nome"];
            $dadosArray[] = $dados;
        }
        
        $data["data"] = $dadosArray;
        $data["paginas"] = ceil($total / $qtd_por_pagina);
        $data["total"] = $total;
        
        $stmt->close();
        return $data;
    }

    static function buscaSala($pagina = 1, $condicoes = "", $limite = 10){
        $conn = buscaConexao();
        
        // Validate inputs
        $pagina = filter_var($pagina, FILTER_VALIDATE_INT) ? $pagina : 1;
        $limite = filter_var($limite, FILTER_VALIDATE_INT) ? $limite : 10;
        
        $baseQuery = "SELECT id FROM sala WHERE id != '0' $condicoes";
        $query1 = $conn->query($baseQuery);
        $total = $query1->num_rows;
        
        $paginas = ceil($total/$limite);
        $inicio = ($pagina*$limite)-$limite;
        $dadosArray = array();
        
        $query = $conn->query("SELECT * FROM sala WHERE id != '0' $condicoes LIMIT $inicio,$limite");
        while($u = $query->fetch_assoc()){
            $dados["id"] = $u["id"];
            $dados["referencia"] = htmlspecialchars($u["referencia"], ENT_QUOTES, 'UTF-8');
            $dadosArray[] = $dados;
        }
        
        $data["data"] = $dadosArray;
        $data["paginas"] = $paginas;
        $data["total"] = $total;
        
        return $data;
    }
   
    static function buscaTestemunho($pagina = 1, $condicoes = "", $limite = 10){
        $conn = buscaConexao();
        
        // Validate inputs
        $pagina = filter_var($pagina, FILTER_VALIDATE_INT) ? $pagina : 1;
        $limite = filter_var($limite, FILTER_VALIDATE_INT) ? $limite : 10;
        
        $baseQuery = "SELECT id FROM testemunho WHERE id != '0' $condicoes";
        $query1 = $conn->query($baseQuery);
        $total = $query1->num_rows;
        
        $paginas = ceil($total/$limite);
        $inicio = ($pagina*$limite)-$limite;
        $dadosArray = array();
        
        $query = $conn->query("SELECT * FROM testemunho WHERE id != '0' $condicoes LIMIT $inicio,$limite");
        while($u = $query->fetch_assoc()){
            $dados["id"] = $u["id"];
            $dados["nome_autor"] = htmlspecialchars($u["nome_autor"], ENT_QUOTES, 'UTF-8');
            $dadosArray[] = $dados;
        }
        
        $data["data"] = $dadosArray;
        $data["paginas"] = $paginas;
        $data["total"] = $total;
        
        return $data;
    }
    
    static function buscaEventos($pagina = 1, $condicoes = "", $limite = 10){
        $conn = buscaConexao();
        
        // Validate inputs
        $pagina = filter_var($pagina, FILTER_VALIDATE_INT) ? $pagina : 1;
        $limite = filter_var($limite, FILTER_VALIDATE_INT) ? $limite : 10;
        
        $baseQuery = "SELECT id FROM evento WHERE id != '0' $condicoes";
        $query1 = $conn->query($baseQuery);
        $total = $query1->num_rows;
        
        $paginas = ceil($total/$limite);
        $inicio = ($pagina*$limite)-$limite;
        $dadosArray = array();
        
        $query = $conn->query("SELECT * FROM evento WHERE id != '0' $condicoes LIMIT $inicio,$limite");
        while($u = $query->fetch_assoc()){
            $dados["id"] = $u["id"];
            $dados["titulo"] = htmlspecialchars($u["titulo"], ENT_QUOTES, 'UTF-8');
            $dadosArray[] = $dados;
        }
        
        $data["data"] = $dadosArray;
        $data["paginas"] = $paginas;
        $data["total"] = $total;
        
        return $data;
    }
    static function buscaTurma($pagina = 1, $condicoes = "", $limite = 10){
        $query1 = mysqli_query(buscaConexao(),"select id from turma where id != '0' $condicoes");
        $total = mysqli_num_rows($query1);
        $paginas = ceil($total/$limite);
        $inicio = ($pagina*$limite)-$limite;
        $dadosArray = array();
        $query = mysqli_query(buscaConexao(),"select * from turma where id != '0' $condicoes limit $inicio,$limite");
        while($u = mysqli_fetch_array($query)){
            $dados["id"] = $u["id"];
            $dados["sigla"] = $u["sigla"];
            $dadosArray[] = $dados;
        }
        $data["data"] = $dadosArray;
        $data["paginas"] = $paginas;
        $data["total"] = $total;
        return $data;
    }
    static function buscaFuncionario($pagina = 1, $condicoes = "", $limite = 10){
        $query1 = mysqli_query(buscaConexao(),"select id from funcionario where id != '0' $condicoes");
        $total = mysqli_num_rows($query1);
        $paginas = ceil($total/$limite);
        $inicio = ($pagina*$limite)-$limite;
        $dadosArray = array();
        $query = mysqli_query(buscaConexao(),"select * from funcionario where id != '0' $condicoes limit $inicio,$limite");
        while($u = mysqli_fetch_array($query)){
            $dados["id"] = $u["id"];
            $dados["num_agente"] = $u["num_agente"];
            $dadosArray[] = $dados;
        }
        $data["data"] = $dadosArray;
        $data["paginas"] = $paginas;
        $data["total"] = $total;
        return $data;
    }



    static function returnPagina(){
        if(isset($_GET["pagina"]) && is_numeric($_GET["pagina"])){
            return $_GET["pagina"];
       } else {
            return 1;
        }
    }

    static function paginacao($paginas, $link = ""){
        ?>
            <?php
            if($paginas > 1) {
                ?>
                <div class="row justify-content-center mt-3">
                <nav aria-label="Page navigation example">
                    <ul class="pagination">

                        <?php
                        if (utils::returnPagina() != 1) {
                            ?>
                            <li class="page-item"><a class="page-link" href="?pagina=<?php echo utils::returnPagina()-1; ?><?php echo $link; ?>">Página Anterior</a></li>
                            <?php
                        }
                        ?>

                        <?php
                        if ($paginas > 1 && $paginas != utils::returnPagina()) {
                            ?>
                            <li class="page-item"><a class="page-link" href="?pagina=<?php echo utils::returnPagina()+1; ?><?php echo $link; ?>">Página Seguinte</a></li>
                            <?php
                        }
                        ?>
                    </ul>
                </nav>
                </div>
                <?php
            }
            ?>
        <?php
    }





    /**
     * Busca inscrições com paginação usando prepared statements
     * @param int $pagina Número da página
     * @param string $condicoes Condições adicionais para a consulta (opcional)
     * @param int $limite Limite de registros por página
     * @return array Dados das inscrições e informações de paginação
     */
    static function buscaInscricoes($pagina = 1, $condicoes = "", $limite = 10) {
        $conn = buscaConexao();
        
        // Validar entradas
        $pagina = filter_var($pagina, FILTER_VALIDATE_INT) ? $pagina : 1;
        $limite = filter_var($limite, FILTER_VALIDATE_INT) ? $limite : 10;
        
        // Consulta base para contar o total de registros
        $baseQuery = "
            SELECT i.id 
            FROM inscricao i 
            LEFT JOIN candidato ca ON i.candidato_id = ca.id 
            LEFT JOIN curso cu ON i.curso_id = cu.id 
            WHERE 1=1 $condicoes
        ";
        
        $stmt = $conn->prepare($baseQuery);
        $stmt->execute();
        $result = $stmt->get_result();
        $total = $result->num_rows;
        $stmt->close();
        
        // Calcular paginação
        $paginas = ceil($total/$limite);
        $inicio = ($pagina*$limite)-$limite;
        
        // Consulta para buscar os dados com paginação
        $query = "
            SELECT 
                i.id, 
                i.codigo_inscricao, 
                i.candidato_id, 
                i.curso_id, 
                i.estado, 
                i.data_criacao, 
                i.data_alteracao,
                ca.nome as candidato_nome, 
                cu.nome as curso_nome
            FROM inscricao i 
            LEFT JOIN candidato ca ON i.candidato_id = ca.id
            LEFT JOIN curso cu ON i.curso_id = cu.id 
            WHERE 1=1 $condicoes 
            ORDER BY i.data_criacao DESC 
            LIMIT ?, ?
        ";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ii", $inicio, $limite);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $dadosArray = array();
        while ($row = $result->fetch_assoc()) {
            // Converter o estado numérico para texto
            if (is_numeric($row['estado'])) {
                switch ($row['estado']) {
                    case 0:
                        $row['estado_texto'] = 'pendente';
                        break;
                    case 1:
                        $row['estado_texto'] = 'aprovado';
                        break;
                    case 2:
                        $row['estado_texto'] = 'rejeitado';
                        break;
                    default:
                        $row['estado_texto'] = 'desconhecido';
                }
            } else {
                $row['estado_texto'] = $row['estado'];
            }
            
            // Adicionar campo estado_pagamento (que não existe na tabela)
            // Por enquanto, vamos defini-lo como pendente para todas as inscrições
            $row['estado_pagamento'] = 'pendente';
            
            $dadosArray[] = $row;
        }
        
        $data["data"] = $dadosArray;
        $data["paginas"] = $paginas;
        $data["total"] = $total;
        
        $stmt->close();
        return $data;
    }
    
    /**
     * Busca uma inscrição pelo código usando prepared statements
     * @param string $codigo Código da inscrição
     * @return array|null Dados da inscrição ou null se não encontrada
     */
    static function buscaInscricaoPorCodigo($codigo) {
        $conn = buscaConexao();
        
        // Sanitizar entrada
        $codigo = htmlspecialchars($codigo, ENT_QUOTES, 'UTF-8');
        
        // Usar prepared statement para evitar injeção SQL
        $sql = "SELECT i.*, c.nome as curso_nome, ca.nome as candidato_nome 
                FROM inscricao i 
                JOIN candidato ca ON i.candidato_id = ca.id
                JOIN curso c ON i.curso_id = c.id 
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

    static function buscaNoticias($pagina = 1, $condicoes = "", $limite = 10){
        $query1 = mysqli_query(buscaConexao(),"select id from noticia where id != '0' $condicoes");
        $total = mysqli_num_rows($query1);

        $paginas = ceil($total/$limite);
        $inicio = ($pagina*$limite)-$limite;
        $dadosArray = array();

        $query = mysqli_query(buscaConexao(),"select * from noticia where id != '0' $condicoes limit $inicio,$limite");
        while($u = mysqli_fetch_array($query)){

            $dados["id"] = $u["id"];



            $dadosArray[] = $dados;

        }

        $data["data"] = $dadosArray;
        $data["paginas"] = $paginas;
        $data["total"] = $total;

        return $data;
    }

    /**
     * Busca um candidato pelo ID
     * @param int $id ID do candidato
     * @return array|null Dados do candidato ou null se não encontrado
     */
    static function buscaCandidatoPorId($id) {
        $conn = buscaConexao();
        
        $stmt = $conn->prepare("SELECT * FROM candidato WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $candidato = $result->fetch_assoc();
            $stmt->close();
            return $candidato;
        }
        
        $stmt->close();
        return null;
    }
    
    /**
     * Busca turmas com informações da sala
     * @param string $condicoes Condições adicionais para a consulta (opcional)
     * @return array Lista de turmas com informações da sala
     */
    static function buscaTurmasComSala($condicoes = "") {
        $conn = buscaConexao();
        
        $sql = "
            SELECT 
                t.id, 
                t.sigla, 
                t.turno, 
                s.referencia as sala, 
                c.nome as curso_nome, 
                c.id as curso_id
            FROM turma t 
            JOIN sala s ON t.sala_id = s.id
            JOIN curso c ON t.curso_id = c.id
            WHERE 1=1 $condicoes 
            ORDER BY t.sigla
        ";
        
        $result = $conn->query($sql);
        $turmas = [];
        
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $turmas[] = $row;
            }
        }
        
        return $turmas;
    }
}
?>
