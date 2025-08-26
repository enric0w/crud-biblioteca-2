<?php

class Livro {
    private $id_livro;
    private $titulo;
    private $genero;
    private $ano_publicacao;
    private $id_autor;

    public function __construct($titulo, $genero, $ano_publicacao, $id_autor) {
        $this->titulo = $titulo;
        $this->genero = $genero;
        $this->setAnoPublicacao($ano_publicacao);
        $this->id_autor = $id_autor;
    }

    public function getIdLivro() {
        return $this->id_livro;
    }

    public function getTitulo() {
        return $this->titulo;
    }

    public function getGenero() {
        return $this->genero;
    }

    public function getAnoPublicacao() {
        return $this->ano_publicacao;
    }

    public function getIdAutor() {
        return $this->id_autor;
    }

    public function setIdLivro($id_livro) {
        $this->id_livro = $id_livro;
    }

    public function setTitulo($titulo) {
        $this->titulo = $titulo;
    }

    public function setGenero($genero) {
        $this->genero = $genero;
    }

    public function setAnoPublicacao($ano_publicacao) {
        if ($ano_publicacao > 1500 && $ano_publicacao <= date("Y")) {
            $this->ano_publicacao = $ano_publicacao;
        } else {
            throw new Exception("Ano de publicação deve ser maior que 1500 e menor ou igual ao ano atual.");
        }
    }

    public function setIdAutor($id_autor) {
        $this->id_autor = $id_autor;
    }
}