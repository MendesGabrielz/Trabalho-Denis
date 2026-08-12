<?php

require_once("Data.php");

class Pessoa
{

    private string $nome;
    private string $cpf;
    private string $sexo;
    private Data $dataNascimento;

    function __construct(string $nome, string $cpf, string $sexo, Data $dataNascimento)
    {
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->sexo = $sexo;
        $this->dataNascimento = $dataNascimento;
    }

    public function imprimir(): void
    {
        echo "Nome: {$this->nome}\n";
        echo "CPF: {$this->cpf}\n";
        echo "Sexo: {$this->sexo}\n";
        echo "Data de Nascimento: {$this->dataNascimento}\n";
    }

    public function getNome(): string
    {
        return $this->nome;
    }
    public function getCpf(): string
    {
        return $this->cpf;
    }
    public function getSexo(): string
    {
        return $this->sexo;
    }
    public function getDataNascimento(): Data
    {
        return $this->dataNascimento;
    }

}