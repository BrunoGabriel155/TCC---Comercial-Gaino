<?php
session_start();

if ($_SESSION["id"] != 1) {
    echo "<script languag=javasctipt> 
    location.href='index.php?erro=1'
    </script>";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comercial Gaino - Produtos</title>

    <link rel="shortcut icon" href="Imagens/icone.png" type="image/x-icon">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- Fonte -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <link rel="stylesheet" href="style/produtos.css">
</head>

<body>

    <?php
    require_once "Banco/conexao.php";

    // --- Criar produto ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'criar') {
        $nome = trim($_POST['nome']);
        $preco = floatval($_POST['preco']);
        $estoque = intval($_POST['estoque']);

        if ($nome && $preco >= 0 && $estoque >= 0) {
            try {
                $sqlInsert = $conn->prepare("INSERT INTO estoque (nome, preco, estoque) VALUES (:nome, :preco, :estoque)");
                $sqlInsert->execute([':nome' => $nome, ':preco' => $preco, ':estoque' => $estoque]);
                header("Location: produtos.php");
                exit;
            } catch (PDOException $erro) {
                echo "Erro ao salvar: " . $erro->getMessage();
            }
        }
    }

    // --- Editar produto ---
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao']) && $_POST['acao'] === 'editar') {
        $id = intval($_POST['id']);
        $nome = trim($_POST['nome']);
        $preco = floatval($_POST['preco']);
        $estoque = intval($_POST['estoque']);

        try {
            $sqlUpdate = $conn->prepare("UPDATE estoque SET nome = :nome, preco = :preco, estoque = :estoque WHERE id = :id");
            $sqlUpdate->execute([':nome' => $nome, ':preco' => $preco, ':estoque' => $estoque, ':id' => $id]);
            header("Location: produtos.php");
            exit;
        } catch (PDOException $erro) {
            echo "Erro ao editar: " . $erro->getMessage();
        }
    }

    // --- Excluir produto ---
    if (isset($_GET['excluir'])) {
        $id = intval($_GET['excluir']);
        try {
            $sqlDelete = $conn->prepare("DELETE FROM estoque WHERE id = :id");
            $sqlDelete->execute([':id' => $id]);
            header("Location: produtos.php");
            exit;
        } catch (PDOException $erro) {
            echo "Erro ao excluir: " . $erro->getMessage();
        }
    }

    // --- Pesquisa + Paginação ---
    $pesquisa = isset($_GET['q']) ? trim($_GET['q']) : '';
    $limite = 50;
    $pagina = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
    $offset = ($pagina - 1) * $limite;

    try {
        // Contar
        if ($pesquisa) {
            $sqlCount = $conn->prepare("SELECT COUNT(*) FROM estoque WHERE nome LIKE :nome");
            $sqlCount->bindValue(':nome', "%$pesquisa%", PDO::PARAM_STR);
        } else {
            $sqlCount = $conn->prepare("SELECT COUNT(*) FROM estoque");
        }
        $sqlCount->execute();
        $totalProdutos = $sqlCount->fetchColumn();

        // Buscar
        if ($pesquisa) {
            $sqlSelect = $conn->prepare("SELECT * FROM estoque WHERE nome LIKE :nome ORDER BY id ASC LIMIT :limite OFFSET :offset");
            $sqlSelect->bindValue(':nome', "%$pesquisa%", PDO::PARAM_STR);
        } else {
            $sqlSelect = $conn->prepare("SELECT * FROM estoque ORDER BY id ASC LIMIT :limite OFFSET :offset");
        }
        $sqlSelect->bindValue(':limite', $limite, PDO::PARAM_INT);
        $sqlSelect->bindValue(':offset', $offset, PDO::PARAM_INT);
        $sqlSelect->execute();
        $produtos = $sqlSelect->fetchAll(PDO::FETCH_ASSOC);

        $totalPaginas = ceil($totalProdutos / $limite);
    } catch (PDOException $erro) {
        echo $erro->getMessage();
    }
    ?>

    <div class="container-css">
        <aside class="sidebar">
            <div class="logo">
                <img src="Imagens/logo.png" alt="Logo Gaino">
                <h2>Administrador</h2>
            </div>
            <ul class="menu">
                <li><a href="home.php"><i class="fa-solid fa-home"></i>&nbsp; Início</a></li>
                <li><a href="pedidos.php"><i class="fa-solid fa-box"></i>&nbsp; Pedidos</a></li>
                <li class="ativo"><a href="produtos.php"><i class="fa-solid fa-cart-shopping"></i>&nbsp; Produtos</a>
                </li>
                <li><a href="mensagens.php"><i class="fa-solid fa-envelope"></i>&nbsp; Mensagens</a></li>
                <li><a href="index.php"><i class="fa-solid fa-right-from-bracket"></i>&nbsp; Sair</a></li>
            </ul>
        </aside>

        <main class="conteudo">
            <h1>Gerenciamento de Produtos</h1>
            <p>Visualize e gerencie os produtos cadastrados no sistema.</p>

            <section class="produtos">
                <h2>Lista de Produtos</h2>

                <!-- Barra de pesquisa -->
                <form method="get" action="produtos.php" class="barra-pesquisa">
                    <input type="text" name="q" placeholder="Buscar produto..."
                        value="<?php echo htmlspecialchars($pesquisa); ?>">
                    <button type="submit"><i class="fa-solid fa-search"></i></button>
                </form>

                <table class="table table-striped mt-3">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Estoque</th>
                            <th>Preço (R$)</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($produtos) > 0): ?>
                            <?php foreach ($produtos as $produto): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($produto['id']); ?></td>
                                    <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                                    <td><?php echo htmlspecialchars($produto['estoque']); ?></td>
                                    <td><?php echo number_format($produto['preco'], 2, ',', '.'); ?></td>
                                    <td>
                                        <!-- Botão editar -->
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#editarModal<?php echo $produto['id']; ?>">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <!-- Botão excluir -->
                                        <a href="produtos.php?excluir=<?php echo $produto['id']; ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Tem certeza que deseja excluir?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>

                                <!-- Modal Editar -->
                                <div class="modal fade" id="editarModal<?php echo $produto['id']; ?>" tabindex="-1"
                                    aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <form method="post" action="produtos.php">
                                                <input type="hidden" name="acao" value="editar">
                                                <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Editar Produto</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <label>Nome:</label>
                                                    <input class="form-control" type="text" name="nome"
                                                        value="<?php echo htmlspecialchars($produto['nome']); ?>" required>
                                                    <label>Preço:</label>
                                                    <input class="form-control" type="number" step="0.01" name="preco"
                                                        value="<?php echo $produto['preco']; ?>" required>
                                                    <label>Estoque:</label>
                                                    <input class="form-control" type="number" name="estoque"
                                                        value="<?php echo $produto['estoque']; ?>" required>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancelar</button>
                                                    <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">Nenhum produto encontrado.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <!-- Paginação -->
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
        </main>
    </div>

    <div class="feedback-btn" title="Adicionar Produto">
        <button type="button" data-bs-toggle="modal" data-bs-target="#criarModal">
            <i class="fa-solid fa-plus"></i>
        </button>
    </div>

    <!-- Modal Criar -->
    <div class="modal fade" id="criarModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="post" action="produtos.php">
                    <input type="hidden" name="acao" value="criar">
                    <div class="modal-header">
                        <h5 class="modal-title">Adicionar Produto</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label>Nome:</label>
                        <input class="form-control" type="text" name="nome" required>
                        <label>Preço:</label>
                        <input class="form-control" type="number" step="0.01" name="preco" required>
                        <label>Estoque:</label>
                        <input class="form-control" type="number" name="estoque" required>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Salvar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</body>

</html>