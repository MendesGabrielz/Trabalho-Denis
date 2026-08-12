<?php

require_once("Data.php");
require_once("Cliente.php");
require_once("Vendedor.php");
require_once("ItemPedido.php");
class Pedido
{

    private Data $data;
    private array $listasItens = [];

    private Cliente $cliente;

    private Vendedor $vendedor;

    private float $valorTotal;


    public function __construct(Cliente $cliente, Vendedor $vendedor, ItemPedido $itemPedido)
    {
        $this->cliente = $cliente;
        $this->vendedor = $vendedor;

        $diaAtual = (int) date('d');
        $mesAtual = (int) date('m');
        $anoAtual = (int) date('Y');
        $this->data = new Data($diaAtual, $mesAtual, $anoAtual);

        $this->adicionarItem($itemPedido);
    }

    public function adicionarItem(ItemPedido $item): void
    {

        $this->listasItens[] = $item;

        $this->calcularValorTotal();

    }

    private function calcularValorTotal(): float
    {

        $this->valorTotal = 0.0;

        foreach ($this->listasItens as $item) {

            $this->valorTotal += $item->getValor();
        }

        return $this->valorTotal;


    }
    private function adicionarComissao(): float
    {

        $comissao = $this->valorTotal * 0.05;
        $this->vendedor->setComissao($this->vendedor->getComissao() + $comissao);
        return $comissao;

    }



    public function fecharPedido(): void
    {

        $this->calcularValorTotal();
        $this->adicionarComissao();
        echo "Pedido fechado com sucesso!\n";

    }

    public function imprimirPedidoCompleto(): void
    {
        echo "\n====================================\n";
        echo "          DETALHES DO PEDIDO        \n";
        echo "====================================\n";
        echo "Data: " . $this->data . "\n";
        echo "Cliente: " . $this->cliente->getNome() . "\n";
        echo "Vendedor: " . $this->vendedor->getNome() . "\n";
        echo "------------------------------------\n";
        echo "ITENS:\n";
        foreach ($this->listasItens as $item) {
            echo "- " . $item->getItem()->getNome() .
                " | Qtd: " . $item->getQuantidade() .
                " | Subtotal: R$ " . number_format($item->getValor(), 2, ',', '.') . "\n";
        }
        echo "------------------------------------\n";
        echo "TOTAL: R$ " . number_format($this->valorTotal, 2, ',', '.') . "\n";
        echo "====================================\n";
    }


}


?>