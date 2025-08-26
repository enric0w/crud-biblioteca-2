<?php

class Leitor {
    private $id_leitor;
    private $nome;
    private $email;
    private $telefone;

    public function __construct($id_leitor, $nome, $email, $telefone) {
        $this->id_leitor = $id_leitor;
        $this->nome = $nome;
        $this->email = $email;
        $this->telefone = $telefone;
    }

    public function getIdLeitor() {
        return $this->id_leitor;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getTelefone() {
        return $this->telefone;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function setTelefone($telefone) {
        $this->telefone = $telefone;
    }
}