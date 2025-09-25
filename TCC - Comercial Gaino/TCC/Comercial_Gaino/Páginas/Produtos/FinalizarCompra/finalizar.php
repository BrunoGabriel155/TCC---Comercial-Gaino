<?php
session_start();

if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])) {
    header("Location: produtos.php");
    exit;
}

$carrinho = $_SESSION['carrinho'];
$totalGeral = 0;
foreach ($carrinho as $item) {
    $totalGeral += $item['preco'] * $item['quantidade'];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Finalizar Compra</title>
    <link rel="stylesheet" href="finalizar.css">
    <script>
        function toggleEndereco() {
            const tipoEntrega = document.getElementById("tipo_entrega").value;
            const enderecoFields = document.getElementById("endereco-fields");

            if (tipoEntrega === "Entrega") {
                enderecoFields.style.display = "block";
                enderecoFields.querySelectorAll("input").forEach(el => el.required = true);
            } else {
                enderecoFields.style.display = "none";
                enderecoFields.querySelectorAll("input").forEach(el => {
                    el.required = false;
                    el.value = "";
                });
            }
        }
    </script>
</head>

<body onload="toggleEndereco()">

    <form method="post" action="processar_pedido.php">
        <label>Nome Completo:</label>
        <input type="text" name="nome" required><br><br>

        <label>Telefone:</label>
        <input type="text" name="telefone" required><br><br>

        <!-- Endereço (só aparece se for entrega) -->
        <div id="endereco-fields" style="display:none;">
            <h3>Endereço para Entrega</h3>
            <label>Rua:</label>
            <input type="text" name="rua"><br><br>

            <label>Número:</label>
            <input type="text" name="numero"><br><br>

            <label>Bairro:</label>
            <input type="text" name="bairro"><br><br>

            <label>Complemento (opcional):</label>
            <input type="text" name="complemento"><br><br>
        </div>

        <label>Forma de Pagamento:</label>
        <select name="forma_pagamento" required>
            <option value="Pix">Pix</option>
            <option value="Cartão Débito ou Crédito">Cartão Débito ou Crédito</option>
            <option value="Dinheiro">Dinheiro</option>
        </select><br><br>

        <label>Tipo de Entrega:</label>
        <select name="tipo_entrega" id="tipo_entrega" required onchange="toggleEndereco()">
            <option value="Retirada">Retirada no Estabelecimento</option>
            <option value="Entrega">Entrega</option>
        </select><br><br>

        <!-- Observações -->
        <label>Observações (opcional):</label><br>
        <textarea name="observacoes" rows="3" cols="40"
            placeholder="Ex: Deixar na portaria, trocar dinheiro, etc."></textarea><br><br>

        <!-- Lista de Produtos -->
        <h3>Itens do Pedido</h3>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Produto</th>
                <th>Qtd</th>
                <th>Preço Unit.</th>
                <th>Total</th>
            </tr>
            <?php foreach ($carrinho as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['nome']) ?></td>
                    <td><?= $item['quantidade'] ?></td>
                    <td>R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
                    <td>R$ <?= number_format($item['preco'] * $item['quantidade'], 2, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <h3>Total: R$ <?= number_format($totalGeral, 2, ',', '.') ?></h3>

        <button type="submit">✅ Confirmar Pedido</button>
    </form>
</body>

</html>