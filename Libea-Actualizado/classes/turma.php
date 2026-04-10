<?php

class Turma
{
    public $id;
    public $sigla;
    public $turno;
    public $curso_id;
    public $sala_id;
    public $data_criacao;
    public $data_alteracao;

    public function __construct($id)
    {
        $query = mysqli_query(buscaConexao(),"select * from turma where id = '$id'") or die(mysqli_error(buscaConexao()));
        $dados = mysqli_fetch_array($query);
        $total = mysqli_num_rows($query);
        $this->id = $dados["id"];
        $this->sigla = $dados["sigla"];
        $this->turno = $dados["turno"];
        $this->curso_id = $dados["curso_id"];
        $this->sala_id = $dados["sala_id"];
        $this->data_criacao = $dados["data_criacao"];
        $this->data_alteracao = $dados["data_alteracao"];
    }

    public function buscaSala()
    {
        $query = mysqli_query(buscaConexao(),"select * from sala where id = '$this->sala_id'") or die(mysqli_error(buscaConexao()));
        $dados = mysqli_fetch_array($query);
        return $dados["referencia"];
    }

    //buscar curso
    public function buscaCurso()
    {
        $query = mysqli_query(buscaConexao(),"select * from curso where id = '$this->curso_id'") or die(mysqli_error(buscaConexao()));
        $dados = mysqli_fetch_array($query);
        return $dados["nome"];
    }
}

