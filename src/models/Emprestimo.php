<?php

class Emprestimo {
    public $id_emprestimo;
    public $id_livro;
    public $id_leitor;
    public $data_emprestimo;
    public $data_devolucao;

    public function __construct($id_emprestimo, $id_livro, $id_leitor, $data_emprestimo, $data_devolucao = null) {
        $this->id_emprestimo = $id_emprestimo;
        $this->id_livro = $id_livro;
        $this->id_leitor = $id_leitor;
        $this->data_emprestimo = $data_emprestimo;
        $this->data_devolucao = $data_devolucao;
    }
}