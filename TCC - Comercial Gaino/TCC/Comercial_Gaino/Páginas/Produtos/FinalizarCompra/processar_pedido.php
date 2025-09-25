<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: finalizar.php");
    exit;
}

// Conexão
$host = "localhost";
$user = "root";
$pass = "";
$db = "comercialgaino";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro: " . $conn->connect_error);
}

// Garante que existe carrinho
if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])) {
    die("<h2>⚠️ Carrinho vazio. Volte e adicione produtos.</h2>");
}

// Dados do cliente
// Escapa caracteres especiais em uma string para uso em uma instrução SQL, levando em consideração o conjunto de caracteres atual da conexão
$nome = mysqli_real_escape_string($conn, $_POST['nome']);
$telefone = mysqli_real_escape_string($conn, $_POST['telefone']);
$forma_pagamento = mysqli_real_escape_string($conn, $_POST['forma_pagamento']);
$tipo_entrega = mysqli_real_escape_string($conn, $_POST['tipo_entrega']);

// Endereço separado (só se for entrega)
$rua = isset($_POST['rua']) ? mysqli_real_escape_string($conn, $_POST['rua']) : '';
$numero = isset($_POST['numero']) ? mysqli_real_escape_string($conn, $_POST['numero']) : '';
$bairro = isset($_POST['bairro']) ? mysqli_real_escape_string($conn, $_POST['bairro']) : '';
$complemento = isset($_POST['complemento']) ? mysqli_real_escape_string($conn, $_POST['complemento']) : '';

// Junta endereço em um campo único (se for entrega)
$endereco = ($tipo_entrega === "Entrega") ? "$rua, Nº $numero - $bairro ($complemento)" : "";

// Observações
$observacoes = isset($_POST['observacoes']) ? mysqli_real_escape_string($conn, $_POST['observacoes']) : '';

$carrinho = $_SESSION['carrinho'];

// Calcula total
$totalGeral = 0;
foreach ($carrinho as $item) {
    $totalGeral += $item['preco'] * $item['quantidade'];
}

// Salva pedido
$sqlPedido = "INSERT INTO pedidos 
    (nome, telefone, endereco, forma_pagamento, tipo_entrega, observacoes, valor_total, data_pedido) 
    VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

$stmt = $conn->prepare($sqlPedido);
$stmt->bind_param("ssssssd", $nome, $telefone, $endereco, $forma_pagamento, $tipo_entrega, $observacoes, $totalGeral);
$stmt->execute();

$pedido_id = $stmt->insert_id;
$stmt->close();

// Salva itens
$sqlItem = "INSERT INTO pedido_itens (pedido_id, produto, quantidade, preco) VALUES (?, ?, ?, ?)";
$stmtItem = $conn->prepare($sqlItem);

foreach ($carrinho as $id => $item) {
    $produto = $item['nome'];
    $quantidade = (int) $item['quantidade'];
    $preco = (float) $item['preco'];
    $stmtItem->bind_param("isid", $pedido_id, $produto, $quantidade, $preco);
    $stmtItem->execute();
}

$stmtItem->close();

// Limpa carrinho
unset($_SESSION['carrinho']);
$conn->close();
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Pedido Concluído</title>
</head>

<body>
    <h1>🎉 Pedido realizado com sucesso!</h1>
    <p>Obrigado, <strong><?= htmlspecialchars($nome) ?></strong>. Seu pedido foi registrado.</p>
    <p><b>Forma de pagamento:</b> <?= htmlspecialchars($forma_pagamento) ?></p>
    <p><b>Tipo de entrega:</b> <?= htmlspecialchars($tipo_entrega) ?></p>
    <?php if ($tipo_entrega === "Entrega"): ?>
        <p><b>Endereço:</b> <?= htmlspecialchars($endereco) ?></p>
    <?php endif; ?>
    <?php if (!empty($observacoes)): ?>
        <p><b>Observações:</b> <?= nl2br(htmlspecialchars($observacoes)) ?></p>
    <?php endif; ?>
    <p><b>Total do pedido:</b> R$ <?= number_format($totalGeral, 2, ',', '.') ?></p>
    <a href="../produtos.php">Voltar para Produtos</a>
</body>

</html>