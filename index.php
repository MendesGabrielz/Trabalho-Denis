<?php


require_once("Pessoa.php"); 

require_once("Data.php");
require_once("Cliente.php");
require_once("Vendedor.php");
require_once("Produto.php");
require_once("ItemPedido.php");
require_once("Pedido.php");

$dataNascCliente = new Data(10, 5, 1995);
$dataNascVendedor = new Data(20, 11, 1988);

$cliente = new Cliente("Ana Souza", "111.222.333-44", "F", $dataNascCliente);
$vendedor = new Vendedor("Carlos Lima", "555.666.777-88", "M", $dataNascVendedor, 2000.00, 50.00);

$p1 = new Produto(1, "Notebook", 3500.00);
$p2 = new Produto(2, "Mouse Sem Fio", 120.00);

$item1 = new ItemPedido($p1, 1); 
$item2 = new ItemPedido($p2, 2); 

$pedido = new Pedido($cliente, $vendedor, $item1);
$pedido->adicionarItem($item2); 

$pedido->fecharPedido();
$pedido->imprimirPedidoCompleto();