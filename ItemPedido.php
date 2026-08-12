<?php

require_once("Produto.php");
class ItemPedido
{

    private Produto $item;
    private int $quantidade;
    private int $valor;

    public function __construct(Produto $produto, int $quantidade)
    {
        $this->item = $produto;
        $this->quantidade = $quantidade;
        $this->valor = $produto->getValor() * $quantidade;
    }

    public function getValor(): float
    {
        
        return $this->valor;
    }
    public function getItem(): Produto
    {

        return $this->item;
    }
    public function getQuantidade(): int
    {

        return $this->quantidade;
    }

}