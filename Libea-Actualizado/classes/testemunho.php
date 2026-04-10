<?php

class Testemunho
{
    public $id;
    public $nome_autor;
    public $cargo;
    public $foto;
    public $descricao;
    public $usuario_id;
    public $data_criacao;
    public $data_alteracao;

    public function __construct($id)
    {
        $query = mysqli_query(buscaConexao(),"select * from testemunho where id = '$id'") or die(mysqli_error(buscaConexao()));
        $dados = mysqli_fetch_array($query);
        $total = mysqli_num_rows($query);
        $this->id = $dados["id"];
        $this->nome_autor = $dados["nome_autor"];
        $this->cargo = $dados["cargo"];
        $this->foto = $dados["foto"];
        $this->data_criacao = $dados["data_criacao"];
        $this->data_alteracao = $dados["data_alteracao"];
        $this->descricao = $dados["descricao"];
        $this->usuario_id = $dados["usuario_id"];
        
    }
}
?>