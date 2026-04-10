<?php

class Testemunho {

    public $id;
    public $nome;
    public $funcao;
    public $descricao;
    public $foto;
    public $usuario_id;


    public function _construct($id) {

        $query = mysqli_query(buscaConexao(), "SELECT * FROM testemunho WHERE id = $this->id") or die(mysqli_error(buscaConexao()));
        $dados = mysqli_fetch_array($query);
        $total = mysqli_num_rows($query);
        $this->id = $dados["id"];
        $this->nome = $dados["nome"];
        $this->funcao = $dados["funcao"];
        $this->descricao = $dados["descricao"];
        $this->foto = $dados["foto"];
        $this->usuario_id = $dados["usuario_id"];
        
    }




}