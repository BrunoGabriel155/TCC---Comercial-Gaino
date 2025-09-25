<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "comercialgaino";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro: " . $conn->connect_error);
}

$id = intval($_GET['id']);

// Primeiro: busca os dados do pedido, incluindo observações
$sqlPedido = "SELECT nome, telefone, endereco, forma_pagamento, tipo_entrega, valor_total, data_pedido, observacoes 
              FROM pedidos 
              WHERE id = $id";
$pedido = $conn->query($sqlPedido)->fetch_assoc();

// Só mostra endereço se for entrega
if ($pedido['tipo_entrega'] === "Entrega") {
    echo "<p><strong>Endereço:</strong> " . nl2br(htmlspecialchars($pedido['endereco'])) . "</p>";
}

echo "<hr style='margin: 20px 0; border: none; border-top: 2px solid #ccc;'>";

// Depois: busca os itens do pedido
$sqlItens = "SELECT produto, quantidade, preco 
             FROM pedido_itens 
             WHERE pedido_id = $id";
$result = $conn->query($sqlItens);

if ($result->num_rows > 0) {
    echo "<h3>Itens do Pedido</h3>";
    echo "<table border='1' cellspacing='0' cellpadding='5'>
            <tr>
                <th>Produto</th>
                <th>Quantidade</th>
                <th>Preço Unit.</th>
                <th>Total</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        $total = $row['quantidade'] * $row['preco'];
        echo "<tr>
                <td>" . htmlspecialchars($row['produto']) . "</td>
                <td>" . $row['quantidade'] . "</td>
                <td>R$ " . number_format($row['preco'], 2, ',', '.') . "</td>
                <td>R$ " . number_format($total, 2, ',', '.') . "</td>
              </tr>";
    }
    echo "</table>";

    // total geral do pedido
    echo "<p><strong>Total do Pedido:</strong> R$ " . number_format($pedido['valor_total'], 2, ',', '.') . "</p>";
} else {
    echo "<p>Nenhum item encontrado neste pedido.</p>";
}

// Mostra observações separadas se existirem
if (!empty($pedido['observacoes'])) {
    echo "<hr style='margin: 20px 0; border: none; border-top: 2px solid #ccc;'>";
    echo "<h3>Observações do Cliente</h3>";
    echo "<p>" . nl2br(htmlspecialchars($pedido['observacoes'])) . "</p>";
}

$conn->close();
?>