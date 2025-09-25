<!-- =================== CARRINHO =================== -->

<?php
session_start();

if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}

// Remover item do carrinho
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remover'])) {
    $id = $_POST['remover'];
    if (isset($_SESSION['carrinho'][$id])) {
        unset($_SESSION['carrinho'][$id]);
    }
}
$carrinho = $_SESSION['carrinho'];
?>

<!-- =================== CARRINHO =================== -->

<?php
// Conexão com o banco de dados
$host = "localhost";
$user = "root";       // altere se necessário
$pass = "";           // altere se tiver senha
$db = "comercialgaino";

$conn = new mysqli($host, $user, $pass, $db);

// Testa conexão
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$limite = 32; // qtd de produtos por página
$pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
$inicio = ($pagina - 1) * $limite;

// ---------------------- NOVO ----------------------
$busca = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : "";

if ($busca != "") {
    $sql = "SELECT id, nome, estoque, preco 
            FROM estoque 
            WHERE nome LIKE '%$busca%' 
            LIMIT $inicio, $limite";

    $totalRes = $conn->query("SELECT COUNT(*) AS total 
                              FROM estoque 
                              WHERE nome LIKE '%$busca%'")->fetch_assoc()['total'];
} else {
    $sql = "SELECT id, nome, estoque, preco 
            FROM estoque 
            LIMIT $inicio, $limite";

    $totalRes = $conn->query("SELECT COUNT(*) AS total FROM estoque")->fetch_assoc()['total'];
}

$result = $conn->query($sql);
$totalPaginas = ceil($totalRes / $limite);
// --------------------------------------------------
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comercial Gaino - Produtos</title>
    <link rel="stylesheet" href="produtos.css">
    <link rel="shortcut icon" href="Imagens/icone.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;700&display=swap" rel="stylesheet">
</head>

<body>
    <header>
        <div class="logo"><a href="../index.php"><img src="../../Imagens/Logo/logo.png"></a></div>
        <nav>
            <ul>
                <li><a href="../index.php"><i class="fa-solid fa-house" style="color: #ffffff;"></i>&nbsp; Início </a>
                </li>
                <li><a href="produtos.php" class="ativo"><i class="fa-solid fa-cart-shopping"
                            style="color: #ffffff;"></i>&nbsp; Produtos </a></li>
                <li><a href="../Sobre/sobre.php"><i class="fa-solid fa-circle-info" style="color: #ffffff;"></i>&nbsp;
                        Sobre </a></li>
                <li><a href="../Contato/contato.php"><i class="fa-solid fa-phone" style="color: #ffffff;"></i>&nbsp;
                        Contato </a></li>
            </ul>
        </nav>
    </header>

    <section class="banner">
        <h1>Encontre Tudo o Que Precisa em Um Só Lugar!</h1>
        <p>Rações, produtos veterinários, sementes e ferramentas – qualidade e variedade para você!</p>
        <div class="line-separator"><i class="fa-solid fa-minus"></i></div>

        <!-- ------------------ FORM DE BUSCA ------------------ -->
        <div class="search-container">
            <form method="GET" action="" style="width:100%;">
                <input type="hidden" name="pagina" value="1">
                <input type="text" name="q" placeholder="Buscar produtos..." value="<?= htmlspecialchars($busca) ?>">
                <button type="submit"> <i class="fa-solid fa-magnifying-glass" style="color: #EBBC3B;"></i> </button>
            </form>
        </div>
        <!-- --------------------------------------------------- -->
    </section>

    <main>
        <div class="container">
            <div class="bg-produtos">
                <!-- Produtos -->
                <section class="produtos">
                    <!-- Paginação com busca preservada -->
                    <div class="line-separator-produto"></div>
                    <div class="lista-produtos">
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <div class="produto">
                                    <!-- <img src="../../Imagens/Produtos/<?= $row['id'] ?>.jpg" alt="<?= $row['nome'] ?>"> -->
                                    <h3><?= $row['nome'] ?></h3>
                                    <p>R$ <?= number_format($row['preco'], 2, ',', '.') ?></p>
                                    <small>Disponível: <?= $row['estoque'] ?></small>

                                    <button onclick="window.location.href='Compra/detalhes.php?add=<?= $row['id'] ?>'">
                                        Ver Detalhes
                                    </button>
                                </div>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <p>Nenhum produto encontrado.</p>
                        <?php endif; ?>
                    </div>

                    <div class="line-separator-produto"></div>

                    <!-- Paginação com busca preservada -->
                    <div class="paginacao">
                        <?php
                        $pg = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
                        $pesquisa = isset($_GET['q']) ? urlencode($_GET['q']) : "";

                        if ($pg > 1) {
                            echo "<a href='?pagina=1&q=$pesquisa'> << </a>";
                            echo "<a href='?pagina=" . ($pg - 1) . "&q=$pesquisa'> < </a>";
                        }

                        if ($pg >= 3) {
                            echo "<a href='?pagina=" . ($pg - 2) . "&q=$pesquisa'>" . ($pg - 2) . "</a>";
                        }

                        if ($pg >= 2) {
                            echo "<a href='?pagina=" . ($pg - 1) . "&q=$pesquisa'>" . ($pg - 1) . "</a>";
                        }

                        echo "<a class='ativo' href='?pagina=$pg&q=$pesquisa'>$pg</a>";

                        if ($pg <= $totalPaginas - 1) {
                            echo "<a href='?pagina=" . ($pg + 1) . "&q=$pesquisa'>" . ($pg + 1) . "</a>";
                        }
                        if ($pg <= $totalPaginas - 2) {
                            echo "<a href='?pagina=" . ($pg + 2) . "&q=$pesquisa'>" . ($pg + 2) . "</a>";
                        }

                        if ($pg < $totalPaginas) {
                            echo "<a href='?pagina=" . ($pg + 1) . "&q=$pesquisa'> > </a>";
                            echo "<a href='?pagina=$totalPaginas&q=$pesquisa'> >> </a>";
                        }
                        ?>

                    </div>
                </section>
            </div>
        </div>
    </main>

    <div class="carrinho-btn" onclick="document.getElementById('modalCarrinho').style.display='block'">
        <i class="fas fa-shopping-cart"></i>
    </div>

    <!-- Modal do Carrinho -->
    <div id="modalCarrinho" class="modal">
        <div class="modal-content">
            <span class="fechar">&times;</span>
            <h2>🛒 Meu Carrinho</h2>

            <?php if (empty($carrinho)): ?>
                <p>Seu carrinho está vazio!</p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Qtd</th>
                            <th>Preço</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $totalGeral = 0;
                        foreach ($carrinho as $id => $item):
                            $total = $item['preco'] * $item['quantidade'];
                            $totalGeral += $total;
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($item['nome']) ?></td>
                                <td><?= $item['quantidade'] ?></td>
                                <td>R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
                                <td>R$ <?= number_format($total, 2, ',', '.') ?></td>
                                <td>
                                    <form method="post" action="">
                                        <button type="submit" name="remover" value="<?= $id ?>" class="btn-remover">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <h3>Total Geral: R$ <?= number_format($totalGeral, 2, ',', '.') ?></h3>
                <a href="FinalizarCompra/finalizar.php" class="btn-finalizar"><i class="fa-solid fa-store" style="color: #820000;"></i>&nbsp; Finalizar Compra</a>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const modal = document.getElementById("modalCarrinho");
            const span = document.querySelector(".fechar");

            if (!modal || !span) {
                console.error("Erro: elementos do carrinho não encontrados");
                return;
            }

            // Fecha ao clicar no X
            span.onclick = () => modal.style.display = "none";

            // Fecha ao clicar fora do modal
            window.onclick = (event) => {
                if (event.target === modal) {
                    modal.style.display = "none";
                }
            }
        });
    </script>
</body>

</html>
<?php $conn->close(); ?>