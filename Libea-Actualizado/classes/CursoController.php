<?php

/**
 * Controller for handling Course-related actions
 */
class CursoController extends BaseController {
    /**
     * Add a new course
     */
    public function adicionar() {
        // Verify required fields
        if (!isset($_POST["nome"]) || !isset($_POST["sigla"]) || !isset($_POST["campo_area"]) || !isset($_POST["descricao"])  ) {
            $this->response["texto"] = "Todos os campos obrigatórios devem ser preenchidos";
            $this->outputResponse();
        }
        
        // Sanitize inputs
        $nome = $this->sanitizeInput($_POST["nome"]);
        $sigla = $this->sanitizeInput($_POST["sigla"]);
        $campo_area = $this->sanitizeInput($_POST["campo_area"]);
        $descricao = $this->sanitizeInput($_POST["descricao"]);
        
        // Handle file upload
        $foto = "";
        if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
            $upload_dir = "../upload/fotos/cursos/";
            $allowed_types = ["image/jpeg", "image/png", "image/gif", "image/webp"];
            
            $upload_result = $this->handleFileUpload($_FILES["foto"], $upload_dir, $allowed_types);
            
            if (!$upload_result["success"]) {
                $this->response["texto"] = $upload_result["error"];
                $this->outputResponse();
            }
            
            $foto = "upload/fotos/cursos/" . $upload_result["filename"];
        } else {
            $this->response["texto"] = "Nenhuma imagem foi enviada ou houve erro no upload";
            $this->outputResponse();
        }
        
        // Insert course using prepared statement
        $sql = "INSERT INTO curso (nome, sigla, foto, campo_area, descricao) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->executeQuery($sql, "ssss", [$nome, $sigla, $foto, $campo_area, $descricao]);
        
        if ($stmt) {
            $novoCursoID = $this->conn->insert_id;
            
            // Get the newly inserted course
            $result_query = "SELECT * FROM curso WHERE id = ?";
            $result_stmt = $this->executeQuery($result_query, "i", [$novoCursoID]);
            $novoCurso = $result_stmt->get_result()->fetch_assoc();
            $result_stmt->close();
            
            $this->response["estado"] = "ok";
            $this->response["texto"] = null;
            $this->response["data"] = $novoCurso;
            
            // Log the action
            Security::logSecurityEvent("Curso adicionado", ["id" => $novoCursoID, "nome" => $nome]);
        }
        
        $this->outputResponse();
    }
    
    /**
     * Edit an existing course
     */
    public function editar() {
        // Verify required fields
        if (!isset($_POST["nome"]) || !isset($_POST["sigla"]) || !isset($_POST["campo_area"]) || !isset($_POST["id"]) || !isset($_POST["descricao"])) {
            $this->response["texto"] = "Todos os campos obrigatórios devem ser preenchidos";
            $this->outputResponse();
        }
        
        // Sanitize inputs
        $nome = $this->sanitizeInput($_POST["nome"]);
        $sigla = $this->sanitizeInput($_POST["sigla"]);
        $campo_area = $this->sanitizeInput($_POST["campo_area"]);
        $descricao = $this->sanitizeInput($_POST["descricao"]);
        $id = $this->sanitizeInput($_POST["id"]);
        
        // Start with base parameters
        $params = [$nome, $sigla, $campo_area, $descricao];
        $types = "sss";
        $sql_base = "UPDATE curso SET nome = ?, sigla = ?, campo_area = ?, descricao = ?";
        
        // Handle file upload if provided
        if (isset($_FILES["foto"]) && $_FILES["foto"]["error"] == 0) {
            $upload_dir = "../upload/fotos/cursos/";
            $allowed_types = ["image/jpeg", "image/png", "image/gif", "image/webp"];
            
            $upload_result = $this->handleFileUpload($_FILES["foto"], $upload_dir, $allowed_types);
            
            if ($upload_result["success"]) {
                $foto = "upload/fotos/cursos/" . $upload_result["filename"];
                $sql_base .= ", foto = ?";
                $types .= "s";
                $params[] = $foto;
            } else {
                $this->response["texto"] = $upload_result["error"];
                $this->outputResponse();
            }
        }
        
        // Complete the query
        $sql_base .= " WHERE id = ?";
        $types .= "i";
        $params[] = $id;
        
        // Execute the update
        $stmt = $this->executeQuery($sql_base, $types, $params);
        
        if ($stmt) {
            // Get the updated course
            $result_query = "SELECT * FROM curso WHERE id = ?";
            $result_stmt = $this->executeQuery($result_query, "i", [$id]);
            $cursoAtualizado = $result_stmt->get_result()->fetch_assoc();
            $result_stmt->close();
            
            $this->response["estado"] = "ok";
            $this->response["texto"] = null;
            $this->response["data"] = $cursoAtualizado;
            
            // Log the action
            Security::logSecurityEvent("Curso atualizado", ["id" => $id, "nome" => $nome]);
        }
        
        $this->outputResponse();
    }
    
    /**
     * Delete a course
     */
    public function eliminar() {
        // Verify required fields
        if (!isset($_POST["id"])) {
            $this->response["texto"] = "ID do curso não fornecido";
            $this->outputResponse();
        }
        
        // Sanitize input
        $id = $this->sanitizeInput($_POST["id"]);
        
        // Get course info before deletion (for logging)
        $sql_select = "SELECT nome FROM curso WHERE id = ?";
        $stmt_select = $this->executeQuery($sql_select, "i", [$id]);
        $curso = $stmt_select->get_result()->fetch_assoc();
        $stmt_select->close();
        
        if (!$curso) {
            $this->response["texto"] = "Curso não encontrado";
            $this->outputResponse();
        }
        
        // Delete the course
        $sql_delete = "DELETE FROM curso WHERE id = ?";
        $stmt_delete = $this->executeQuery($sql_delete, "i", [$id]);
        
        if ($stmt_delete) {
            $this->response["estado"] = "ok";
            $this->response["texto"] = null;
            
            // Log the action
            Security::logSecurityEvent("Curso eliminado", ["id" => $id, "nome" => $curso['nome']]);
        }
        
        $this->outputResponse();
    }
}
?>
