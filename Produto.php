<?php

class Produto
{

    private int $codigo;
    private string $nome;
    private float $valor;

    public function __construct(int $codigo, string $nome, float $valor)
    {
        $this->codigo = $codigo;
        $this->nome = $nome;
        $this->valor = $valor;
    }

    public function imrprimir(): void
    {
        echo "Código: " . $this->codigo . "\n" .
            "Nome: " . $this->nome . "\n" .
            "Valor: " . $this->valor . "\n";
    }

    public function getValor(): float
    {

        return $this->valor;
    }
    public function getNome(): string
    {

        return $this->nome;
    }

}