<?php

class Funcionario
{
    public $id;
    public $num_agente;
    public $cargo;
    public $pessoa_id;
    public $data_criacao;
    public $data_alteracao;

    public function __construct($id)
    {
        $query = mysqli_query(buscaConexao(),"select * from funcionario where id = '$id'") or die(mysqli_error(buscaConexao()));
        $dados = mysqli_fetch_array($query);
        $total = mysqli_num_rows($query);
        $this->id = $dados["id"];
        $this->num_agente = $dados["num_agente"];
        $this->cargo = $dados["cargo"];
        $this->pessoa_id = $dados["pessoa_id"];
        $this->data_criacao = $dados["data_criacao"];
        $this->data_alteracao = $dados["data_alteracao"];
    }

    public function buscaPessoa()
    {
        $query = mysqli_query(buscaConexao(),"select * from pessoa where id = '$this->pessoa_id'") or die(mysqli_error(buscaConexao()));
        $dados = mysqli_fetch_array($query);
        return $dados;   
     }

     public function buscaNomeUsuario()
     {
        $query = mysqli_query(buscaConexao(),"select * from usuario where funcionario_id = '$this->id'") or die(mysqli_error(buscaConexao()));
        $dados = mysqli_fetch_array($query);
        return $dados["usuario"];
     }

}

