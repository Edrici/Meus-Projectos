<?php


class usuario
{
    public $id;
    public $nome;
    public $email;
    public $usuario;
    public $senha;
    public $nivel_acesso;

    public function __construct($id)
    {
        $id = mysqli_real_escape_string(buscaConexao(),$id);
        $query = mysqli_query(buscaConexao(),"select * from usuario where id = '$id'");
        $u = mysqli_fetch_array($query);
        $this->id = $id;
        $this->nome = $u['nome'];
        $this->email = $u['email'];
        $this->usuario = $u['usuario'];
        $this->senha = $u['senha'];
        $this->nivel_acesso = $u['nivel_acesso'];
    }

    function fotoLink($width = 0){
        if($this->foto == ""){
            return "/assets/images/users/1.jpg";
        } else {
            return "/imagem?i=".$this->foto."&w=$width";
        }
    }


    function editarNome($data){

        if(trim($data["nome"]) == ""){
            $data["estado"] = "erro";
            $data["texto"] = "O nome não pode estar vazio";
        } else {

            $nome = mysqli_real_escape_string(buscaConexao(),$data["nome"]);
            $update = mysqli_query(buscaConexao(),"update usuarios set nome='$nome' where id = '".$this->id."'");

            $data["estado"] = "ok";
            $data["texto"] = null;

        }

        return $data;

    }

    function editarPasse($data){


        if(trim($data["passe1"]) == "" && trim($data["passe"]) == ""){
            $data["estado"] = "erro";
            $data["texto"] = "A palavra-passe não pode estar vazia";
        } else if(md5($data["passe"]) != $this->senha){
            $data["estado"] = "erro";
            $data["texto"] = "A palavra-passe antiga não está correcta";
        } else if($data["passe1"] != $data["passe2"]){
            $data["estado"] = "erro";
            $data["texto"] = "A primeira palavra-passe não corresponde a segunda";
        } else {

            $passe = md5($data["passe1"]);
            $update = mysqli_query(buscaConexao(),"update usuarios set senha='$passe' where id = '".$this->id."'");

            $data["estado"] = "ok";
            $data["texto"] = null;

        }

        return $data;

    }

    function editarEmail($data){

        if(trim($data["email"]) == ""){
            $data["estado"] = "erro";
            $data["texto"] = "O email não pode estar vazio";
        } else {

            $email = mysqli_real_escape_string(buscaConexao(),$data["email"]);
            $update = mysqli_query(buscaConexao(),"update usuarios set email='$email' where id = '".$this->id."'");

            $data["estado"] = "ok";
            $data["texto"] = null;

        }

        return $data;

    }


    function editarFoto($data){



        $foto = mysqli_real_escape_string(buscaConexao(),$data["foto"]);
        $update = mysqli_query(buscaConexao(),"update usuarios set foto='$foto' where id = '".$this->id."'");

        $data["estado"] = "ok";
        $data["texto"] = null;


        return $data;

    }


    function editarUsuario($data){

        $stringWithout = preg_replace('/[^a-zA-Z]/', '', $data["usuario"]);
        $stringWith = $data["usuario"];


        if(trim($data["usuario"]) == ""){
            $data["estado"] = "erro";
            $data["texto"] = "O nome de usúario não pode estar vazio";
        } if ($stringWith != $stringWithout) {
            $data["estado"] = "erro";
            $data["texto"] = "O nome de usúario é inválido";
        } else {

            $usuario = mysqli_real_escape_string(buscaConexao(),$data["usuario"]);
            $update = mysqli_query(buscaConexao(),"update usuarios set usuario='$usuario' where id = '".$this->id."'");

            $data["estado"] = "ok";
            $data["texto"] = null;

        }

        return $data;

    }




}
