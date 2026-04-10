<?php



class utils
{
    
    static function estaLogado()
    {
        if (!isset($_COOKIE["uid"], $_COOKIE["bid"])) {
            return false;
        }

        $conn = buscaConexao();

        $uid = filter_var($_COOKIE["uid"], FILTER_SANITIZE_NUMBER_INT);
        $bid = $_COOKIE["bid"]; // htmlspecialchars não é necessário para SQL

        $stmt = $conn->prepare(
            "SELECT tempo FROM seguranca WHERE uid = ? AND bid = ?"
        );
        $stmt->bind_param("is", $uid, $bid);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $stmt->close();
            return false;
        }

        $row = $result->fetch_assoc();
        $stmt->close();

        // Tempo máximo: 30 dias
        $tempoMaximo = 60 * 60 * 24 * 30;

        if (time() - $row['tempo'] > $tempoMaximo) {

            // Remove sessão expirada do banco
            $delete = $conn->prepare(
                "DELETE FROM seguranca WHERE uid = ? AND bid = ?"
            );
            $delete->bind_param("is", $uid, $bid);
            $delete->execute();
            $delete->close();

            return false;
        }

        // Cookie válido → cria sessão
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $uid;

        return true;
}

    
    /*static function estaLogado(){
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

                 //SINCRONIZA COOKIE → SESSION
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                $_SESSION['admin_id'] = (int) $uid;
                
                // Optional: You can add session timeout checking here
                $row = $result->fetch_assoc();
                
                $tempoMaximo = 60 * 60 * 24 * 30;

                if (time() - $row['tempo'] > $tempoMaximo) {

                    // Sessão expirada → limpa no banco
                    $delete = $conn->prepare("DELETE FROM seguranca WHERE uid = ? AND bid = ?");
                    $delete->bind_param("is", $uid, $bid);
                    $delete->execute();
                    $delete->close();

                    return false;
                }

                $stmt->close();
                return true;

            } else {
                $stmt->close();
                return false;
            }
        } else {
            return false;
        }
    }*/

    // função buscaUsuarioLogado
    static function buscaUsuarioLogado(){
        if (isset($_COOKIE["uid"])){
            $conn = buscaConexao();
            $uid = filter_var($_COOKIE["uid"], FILTER_SANITIZE_NUMBER_INT);
            
            // Use prepared statements to prevent SQL injection
            $stmt = $conn->prepare("SELECT * FROM usuario WHERE id = ?");
            $stmt->bind_param("i", $uid);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result->num_rows > 0) {
                $user = $result->fetch_assoc();
                $stmt->close();
                return $user;
            } else {
                $stmt->close();
                return null;
            }
        } else {
            return null;
        }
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
            $dados = array();
            $dados["id"] = (int) $u["id"];
            $dados["nome"] = htmlspecialchars($u["nome"] ?? '', ENT_QUOTES, 'UTF-8');
            $dados["funcao"] = htmlspecialchars($u["funcao"] ?? '', ENT_QUOTES, 'UTF-8');
            $dados["descricao"] = htmlspecialchars($u["descricao"] ?? '', ENT_QUOTES, 'UTF-8');
            $dados["foto"] = htmlspecialchars($u["foto"] ?? '', ENT_QUOTES, 'UTF-8');
            $dadosArray[] = $dados;
        }
        
        $data["data"] = $dadosArray;
        $data["paginas"] = $paginas;
        $data["total"] = $total;
        
        return $data;
    }

    //função buscaProjecto
    static function buscaProjecto($pagina = 1, $condicoes = "", $limite = 10){
        $conn = buscaConexao();
        
        // Validate inputs
        $pagina = filter_var($pagina, FILTER_VALIDATE_INT) ? $pagina : 1;
        $limite = filter_var($limite, FILTER_VALIDATE_INT) ? $limite : 10;
        
        $baseQuery = "SELECT id FROM projecto WHERE id != '0' $condicoes";
        $query1 = $conn->query($baseQuery);
        $total = $query1->num_rows;
        
        $paginas = ceil($total/$limite);
        $inicio = ($pagina*$limite)-$limite;
        $dadosArray = array();
        
        $query = $conn->query("SELECT * FROM projecto WHERE id != '0' $condicoes LIMIT $inicio,$limite");
        while($u = $query->fetch_assoc()){
            $dados["id"] = $u["id"];
            $dados["imagem"] = htmlspecialchars($u["imagem"], ENT_QUOTES, 'UTF-8');
            $dados["titulo"] = htmlspecialchars($u["titulo"] ?? '', ENT_QUOTES, 'UTF-8');
            $dados["categoria"] = htmlspecialchars($u["categoria"] ?? '', ENT_QUOTES, 'UTF-8');
            $dadosArray[] = $dados;
        }
        
        $data["data"] = $dadosArray;
        $data["paginas"] = $paginas;
        $data["total"] = $total;
        
        return $data;       


}

    // Função Verifica banco de dados
    static function verificaBancoDados(){
        $conn = buscaConexao();
        
        //Se a conexão falhar, retorna false
        if ($conn->connect_error) {
            return false;
        }

        // Testa um query simples - garante que o banco de dados responde
        $result = $conn->query("SELECT 1");;
        if ($result === FALSE) {
            return false;
        }

        return true;
    }

    // Função Verifica storage
    static function verificaStorage(){
        $storagePath = __DIR__ . '/../pdf/comprovativo_20251201_132655_23920155356_signed.pdf';
        if (!is_dir($storagePath)) {
            if (!mkdir($storagePath, 0755, true)) {
                die("Falha ao criar o diretório de armazenamento.");
            }
        }

        if (!is_writable($storagePath)) {
            die("O diretório de armazenamento não é gravável.");
        }

        return $storagePath;
    }

    // Função Contas com sessões ativas
    static function contaSessoesAtivas(){
        $conn = buscaConexao();
        $query = $conn->query("SELECT COUNT(*) AS total FROM seguranca");
        $total_sessoes = $query->fetch_assoc()['total'];

        return $total_sessoes;
    }


}

?>