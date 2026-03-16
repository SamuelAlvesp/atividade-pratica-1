<?php

// Cardápio (matriz associativa)
$cardapio = [
    1 => ["produto" => "X-Burguer", "preco" => 18.00],
    2 => ["produto" => "X-Salada", "preco" => 20.00],
    3 => ["produto" => "Batata Frita", "preco" => 15.00],
    4 => ["produto" => "Refrigerante", "preco" => 8.00],
    5 => ["produto" => "Suco Natural", "preco" => 10.00]
];

// Nome do cliente
echo "Digite o nome do cliente: ";
$cliente = trim(fgets(STDIN));

// Mostrar cardápio
echo "\n=== CARDÁPIO ===\n";
foreach ($cardapio as $codigo => $item) {
    echo "$codigo - {$item['produto']} (R$ {$item['preco']})\n";
}

// Escolha do produto
do {
    echo "\nDigite o código do produto: ";
    $codigo = intval(trim(fgets(STDIN)));

    if (!array_key_exists($codigo, $cardapio)) {
        echo "Código inválido. Tente novamente.\n";
    }

} while (!array_key_exists($codigo, $cardapio));

// Quantidade
do {
    echo "Digite a quantidade: ";
    $quantidade = intval(trim(fgets(STDIN)));

    if ($quantidade <= 0) {
        echo "Quantidade inválida. Digite um número maior que zero.\n";
    }

} while ($quantidade <= 0);

// Cálculo do total
$produto = $cardapio[$codigo]["produto"];
$preco = $cardapio[$codigo]["preco"];
$total = $preco * $quantidade;

// Valor pago
do {
    echo "Digite o valor pago: ";
    $valorPago = floatval(trim(fgets(STDIN)));

    if ($valorPago < $total) {
        echo "Valor insuficiente. O total é R$ $total\n";
    }

} while ($valorPago < $total);

// Troco
$troco = $valorPago - $total;

// Resumo final
echo "\n=== RESUMO DO PEDIDO ===\n";
echo "Cliente: $cliente\n";
echo "Produto: $produto\n";
echo "Quantidade: $quantidade\n";
echo "Total: R$ " . number_format($total, 2) . "\n";
echo "Valor pago: R$ " . number_format($valorPago, 2) . "\n";
echo "Troco: R$ " . number_format($troco, 2) . "\n";

?>