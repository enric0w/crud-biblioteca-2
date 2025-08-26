<?php

class Autor {
    private $id_autor;
    private $nome;
    private $nacionalidade;
    private $ano_nascimento;

    public function __construct($id_autor, $nome, $nacionalidade, $ano_nascimento) {
        $this->id_autor = $id_autor;
        $this->nome = $nome;
        $this->nacionalidade = $nacionalidade;
        $this->ano_nascimento = $ano_nascimento;
    }

    public function getIdAutor() {
        return $this->id_autor;
    }

    public function getNome() {
        return $this->nome;
    }

    public function getNacionalidade() {
        return $this->nacionalidade;
    }

    public function getAnoNascimento() {
        return $this->ano_nascimento;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function setNacionalidade($nacionalidade) {
        $this->nacionalidade = $nacionalidade;
    }

    public function setAnoNascimento($ano_nascimento) {
        $this->ano_nascimento = $ano_nascimento;
    }
}