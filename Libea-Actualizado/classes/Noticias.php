<?php

class Noticias
{
    public $id;
    public $titulo;
    public $foto;
    public $descricao;
    public $usuario_id;
    public $data_criacao;
    public $data_alteracao;

    public function __construct($id)
    {
        $query = mysqli_query(buscaConexao(),"select * from noticia where id = '$id'") or die(mysqli_error(buscaConexao()));
        $dados = mysqli_fetch_array($query);
        $total = mysqli_num_rows($query);
        $this->id = $dados["id"];
        $this->titulo = $dados["titulo"];
        $this->foto = $dados["foto"];
        $this->descricao = $dados["descricao"];
        $this->usuario_id = $dados["usuario_id"];
        $this->data_criacao = $dados["data_criacao"];
        $this->data_alteracao = $dados["data_alteracao"];
    }

    public function buscaUsuario()
    {
        $query = mysqli_query(buscaConexao(),"select * from usuario where id = '$this->usuario_id'") or die(mysqli_error(buscaConexao()));
        $dados = mysqli_fetch_array($query);
        $total = mysqli_num_rows($query);
        return $dados["nome"];
    }
}
