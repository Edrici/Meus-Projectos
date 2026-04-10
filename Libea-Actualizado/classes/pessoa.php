<?php

class Pessoa
{
    public $id;
    public $nome;
    public $data_nascimento;
    public $endereco;
    public $telefone;
    public $email;
    public $genero;
    public $num_bi;
    public $data_criacao;



    public function __construct($id)
    {
        $query = mysqli_query(buscaConexao(),"select * from pessoa where id = '$id'") or die(mysqli_error(buscaConexao()));
        $dados = mysqli_fetch_array($query);
        $total = mysqli_num_rows($query);
        $this->id = $dados["id"];
        $this->nome = $dados["nome"];
        $this->data_nascimento = $dados["data_nascimento"];
        $this->endereco = $dados["endereco"];
        $this->telefone = $dados["telefone"];
        $this->email = $dados["email"];
        $this->genero = $dados["genero"];
        $this->num_bi = $dados["num_bi"];
        $this->data_criacao = $dados["data_criacao"];
        
    }
}

?>