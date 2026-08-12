<?php

require_once("Pessoa.php");

class Vendedor extends Pessoa
{

    private float $salario;
    private float $comissao;

    public function __construct(string $nome, string $cpf, string $sexo, Data $data, float $salario, float $comissao)
    {
        parent::__construct($nome, $cpf, $sexo, $data);
        $this->salario = $salario;
        $this->comissao = $comissao;
    }

    public function imprimir(): void
    {
        parent::imprimir();
        echo "Salário: " . $this->salario . "\n";
        echo "Comissão: " . $this->comissao . "\n";

    }

    public function getSalario(): float
    {

        return $this->salario;
    }

    public function getComissao(): float
    {

        return $this->comissao;

    }

    public function setSalario($salario): float
    {

        return $this->salario = $salario;
    }

    public function setComissao($comissao): float
    {

        return $this->comissao = $comissao;
    }


}

