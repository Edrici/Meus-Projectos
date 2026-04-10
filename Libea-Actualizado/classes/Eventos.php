<?php

class  Eventos
{
    public $id;
    public $titulo;
    public $foto;
    public $descricao;
    public $local;
    public $hora_inicio;
    public $hora_termino;
    public $data;
    public $usuario_id;
    public $data_criacao;
    public $data_alteracao;

    public function __construct($id)
    {
        $query = mysqli_query(buscaConexao(),"select * from evento where id = '$id'") or die(mysqli_error(buscaConexao()));
        $dados = mysqli_fetch_array($query);
        $total = mysqli_num_rows($query);
        $this->id = $dados["id"];
        $this->titulo = $dados["titulo"];
        $this->foto = $dados["foto"];
        $this->descricao = $dados["descricao"];
        $this->local = $dados["local"];
        $this->hora_inicio = $dados["hora_inicio"]; 
        $this->hora_termino = $dados["hora_termino"];
        $this->data = $dados["data"];
        $this->usuario_id = $dados["usuario_id"];
        $this->data_criacao = $dados["data_criacao"];
        $this->data_alteracao = $dados["data_alteracao"];
    }

    //formatar a data
    public function formataDataNomeMes(){
        $data = $this->data;

        $dataF = date("m",$data);
       
    }
}
