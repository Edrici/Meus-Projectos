<?php

class Sala
{
    public $id;
    public $referencia;
    public $capacidade;
    public $data_criacao;
    public $data_alteracao;

    public function __construct($id)
    {
        $query = mysqli_query(buscaConexao(),"select * from sala where id = '$id'") or die(mysqli_error(buscaConexao()));
        $dados = mysqli_fetch_array($query);
        $total = mysqli_num_rows($query);
        $this->id = $dados["id"];
        $this->referencia = $dados["referencia"];
        $this->capacidade = $dados["capacidade"];
        $this->data_criacao = $dados["data_criacao"];
        $this->data_alteracao = $dados["data_alteracao"];
    }
}

?>