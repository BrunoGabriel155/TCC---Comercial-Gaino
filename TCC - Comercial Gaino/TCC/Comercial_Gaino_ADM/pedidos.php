<?php
session_start();

if ($_SESSION["id"] != 1) {
    echo "<script>location.href='index.php?erro=1'</script>";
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

// Busca pedidos
$sql = "SELECT id, nome, forma_pagamento, tipo_entrega, valor_total, data_pedido 
        FROM pedidos 
        ORDER BY data_pedido DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comercial Gaino - Pedidos</title>
    <link rel="stylesheet" href="style/pedidos.css">
    <link rel="shortcut icon" href="Imagens/icone.png" type="image/x-icon">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Fonte -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="container">
        <!-- MENU LATERAL -->
        <aside class="sidebar">
            <div class="logo">
                <img src="Imagens/logo.png" alt="Logo Gaino">
                <h2>Administrador</h2>
            </div>
            <ul class="menu">
                <li><a href="home.php"><i class="fa-solid fa-home"></i>&nbsp; Início</li></a>
                <li class="ativo"><a href="#"><i class="fa-solid fa-box"></i>&nbsp; Pedidos</li></a>
                <li><a href="produtos.php"><i class="fa-solid fa-cart-shopping"></i>&nbsp; Produtos</li></a>
                <li><a href="mensagens.php"><i class="fa-solid fa-envelope"></i>&nbsp; Mensagens</li></a>
                <li><a href="index.php"><i class="fa-solid fa-right-from-bracket"></i>&nbsp; Sair</li></a>
            </ul>
        </aside>

        <!-- CONTEÚDO PRINCIPAL -->
        <main class="conteudo">
            <h1>Bem-vindo, Administrador!</h1>
            <p>Todos os pedidos chegaram diretamente a essa página.</p>

            <section class="pedidos">
                <h2>Últimos Pedidos</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Pagamento</th>
                            <th>Entrega</th>
                            <th>Valor Total</th>
                            <th>Data</th>
                            <th>Compra</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>#<?= $row['id'] ?></td>
                                    <td><?= htmlspecialchars($row['nome']) ?></td>
                                    <td><?= htmlspecialchars($row['forma_pagamento']) ?></td>
                                    <td><?= htmlspecialchars($row['tipo_entrega']) ?></td>
                                    <td>R$ <?= number_format($row['valor_total'], 2, ',', '.') ?></td>
                                    <td><?= date("d/m/Y H:i", strtotime($row['data_pedido'])) ?></td>
                                    <td><a href="#" class="verPedido" data-id="<?= $row['id'] ?>">Visualizar</a></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7">Nenhum pedido encontrado.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

    <div id="pedidoModal" class="modal">
        <div class="modal-content">
            <span id="closeModal">&times;</span>
            <div id="modalBody">
                <p>Carregando...</p>
            </div>
        </div>
    </div>

    <script>
        // abrir modal ao clicar
        document.querySelectorAll('.verPedido').forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                let id = this.dataset.id;

                // mostra modal
                document.getElementById('pedidoModal').style.display = 'block';

                // carrega os itens via AJAX
                fetch('Pedidos/get_pedido.php?id=' + id)
                    .then(res => res.text())
                    .then(html => {
                        document.getElementById('modalBody').innerHTML = html;
                    });
            });
        });

        // fechar modal
        document.getElementById('closeModal').onclick = function () {
            document.getElementById('pedidoModal').style.display = 'none';
        };

        // fechar clicando fora
        window.onclick = function (event) {
            if (event.target == document.getElementById('pedidoModal')) {
                document.getElementById('pedidoModal').style.display = 'none';
            }
        };
    </script>

</body>

</html>
<?php $conn->close(); ?>