<?php

require_once("Pessoa.php");
require_once("Data.php");

class Cliente extends Pessoa
{

    private Data $dataCadastro;
    private string $preferencias;

    public function __construct(string $nome, string $cpf, string $sexo, Data $data)
    {
        parent::__construct($nome, $cpf, $sexo, $data);

        $diaAtual = (int) date('d');
        $mesAtual = (int) date('m');
        $anoAtual = (int) date('Y');
        $this->dataCadastro = new Data($diaAtual, $mesAtual, $anoAtual);

        $this->preferencias = "";
    }

    public function imprimir(): void
    {
        parent::imprimir();
        echo "Data Cadastro: {$this->dataCadastro}\n";
        echo "Preferências: {$this->preferencias}\n";
    }

    public function getPreferencias(): string
    {

        return $this->preferencias;
    }
    public function setPreferencias(string $preferencias): void
    {

        $this->preferencias = $preferencias;
    }
}


?>