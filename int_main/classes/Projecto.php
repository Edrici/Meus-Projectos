<?php

class Projecto {

    public $id;
    public $imagem;
    public $titulo;
    public $categoria;
    public $data_publicacao;
    public $usuario_id;

    public function __construct($id) {
        $this->id = (int) $id;
        $conn = buscaConexao();
        $stmt = $conn->prepare("SELECT id, imagem, titulo, categoria, data_publicacao, usuario_id FROM projecto WHERE id = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param('i', $this->id);
            if ($stmt->execute()) {
                $res = $stmt->get_result();
                if ($res && $res->num_rows > 0) {
                    $row = $res->fetch_assoc();
                    $this->id = $row['id'];
                    $this->imagem = $row['imagem'];
                    $this->titulo = $row['titulo'] ?? null;
                    $this->categoria = $row['categoria'] ?? null;
                    $this->data_publicacao = $row['data_publicacao'];
                    $this->usuario_id = $row['usuario_id'];
                }
            }
            $stmt->close();
        }
    }

    // Setter para permitir atribuir imagem externamente quando necessário
    public function setImagem($imagem) {
        $this->imagem = $imagem;
    }

    // Getter simples
    public function getImagem() {
        return $this->imagem;
    }

    // Retorna URL pública consistente para a imagem do projecto
    public function getImagemUrl() {
        $img = $this->imagem ?? '';
        if (empty($img)) {
            return './admin/uploads/default.jpg';
        }
        // Se já for URL absoluta
        if (stripos($img, 'http://') === 0 || stripos($img, 'https://') === 0) {
            return $img;
        }
        // Se já começa com 'admin/' ou './admin/'
        if (strpos($img, 'admin/') === 0) return './' . $img;
        if (strpos($img, './admin/') === 0) return $img;

        // Se começa com 'uploads/' (padrão usado internamente), prefixar './admin/'
        if (strpos($img, 'uploads/') === 0) return './admin/' . $img;

        // Caso geral: assume caminho relativo em 'uploads/...'
        return './admin/uploads/' . ltrim($img, '/');
    }

}


?>