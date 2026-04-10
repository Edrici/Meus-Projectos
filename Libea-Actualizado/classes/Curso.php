<?php

class Curso
{
    public $id;
    public $nome;
    public $sigla;
    public $foto;
    public $campo_area;
    public $data_criacao;
    public $data_alteracao;
    public $descricao;

    public function __construct($id)
    {
        $query = mysqli_query(buscaConexao(),"select * from curso where id = '$id'") or die(mysqli_error(buscaConexao()));
        $dados = mysqli_fetch_array($query);
        $total = mysqli_num_rows($query);
        $this->id = $dados["id"];
        $this->nome = $dados["nome"];
        $this->sigla = $dados["sigla"];
        $this->foto = $dados["foto"];
        $this->campo_area = $dados["campo_area"];
        $this->data_criacao = $dados["data_criacao"];
        $this->data_alteracao = $dados["data_alteracao"];
        $this->descricao = $dados["descricao"];
    }
}