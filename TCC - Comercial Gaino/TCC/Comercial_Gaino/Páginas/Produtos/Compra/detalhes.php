<?php
// =================== CONEXÃO COM BANCO ===================
$host = "localhost";
$user = "root";
$pass = "";
$db = "comercialgaino";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// =================== VERIFICA ID DO PRODUTO ===================
if (!isset($_GET['add']) || !is_numeric($_GET['add'])) {
    die("Produto inválido!");
}

$id = (int) $_GET['add'];

// =================== BUSCA PRODUTO ===================
$sql = "SELECT * FROM estoque WHERE id = $id";
$result = $conn->query($sql);

if (!$result || $result->num_rows == 0) {
    die("Produto não encontrado!");
}

$produto = $result->fetch_assoc();

// =================== ADICIONAR AO CARRINHO ===================
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $quantidade = (int) $_POST['quantidade'];

    if ($quantidade <= 0 || $quantidade > $produto['estoque']) {
        echo "<p style='color:red;text-align:center;'>Quantidade inválida!</p>";
    } else {
        if (!isset($_SESSION['carrinho'])) {
            $_SESSION['carrinho'] = [];
        }

        $_SESSION['carrinho'][$id] = [

            'nome' => $produto['nome'],
            'preco' => $produto['preco'],
            'quantidade' => $quantidade

        ];

        header("Location: ../produtos.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comercial Gaino</title>
    <link rel="stylesheet" href="detalhes.css">

    <!-- carrega a biblioteca Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Importa a Fonte diretamente do Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;700&display=swap" rel="stylesheet">

    <!-- Link do Ícone do site -->
    <link rel="shortcut icon" href="../Imagens/Logo/icone.png" type="image/x-icon">
</head>

<body>
    <header>
        <div class="logo"><a href="../../index.php"><img src="Logo/logo.png"></a></div>
        <nav>
            <ul>
                <li><a href="../../index.php"><i class="fa-solid fa-house" style="color: #ffffff;"></i>&nbsp;
                        Início </a></li>
                <li><a href="../../Produtos/produtos.php?pagina=1"><i class="fa-solid fa-cart-shopping"
                            style="color: #ffffff;"></i>&nbsp; Produtos </a></li>
                <li><a href="../../Sobre/sobre.php"><i class="fa-solid fa-circle-info"
                            style="color: #ffffff;"></i>&nbsp;
                        Sobre </a></li>
                <li><a href="../../Contato/contato.php"><i class="fa-solid fa-phone" style="color: #ffffff;"></i>&nbsp;
                        Contato </a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <div class="produtos">
            <div class="produto">
                <!-- imagem vinculada ao id do produto -->
                <img src="imagens/<?= $produto['id'] ?>.jpg" alt="<?= htmlspecialchars($produto['nome']) ?>">

                <h3><?= htmlspecialchars($produto['nome']) ?></h3>

                <!-- preço unitário escondido -->
                <p>
                    <span id="preco-unitario" data-preco="<?= $produto['preco'] ?>">
                        R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                    </span>
                </p>

                <!-- preço total (vai mudar no JS) -->
                <p><strong>Total: <span id="preco-total">R$
                            <?= number_format($produto['preco'], 2, ',', '.') ?></span></strong></p>

                <small>Estoque: <?= $produto['estoque'] ?></small>

                <form method="post">
                    <label for="qtd">Quantidade:</label>
                    <div class="quantidade-container">
                        <button type="button" class="btn-quantidade" id="menos">−</button>
                        <input type="number" name="quantidade" id="qtd" min="1" max="<?= $produto['estoque'] ?>"
                            value="1" required>
                        <button type="button" class="btn-quantidade" id="mais">+</button>
                    </div>
                    <button type="submit">Adicionar ao Carrinho</button>
                </form>

                <a href="../produtos.php" style="display:block;margin-top:15px;color:#880606;"><i class="fa-solid fa-arrow-left" style="color: #820000;"></i>&nbsp; Voltar para produtos</a>
            </div>
        </div>
    </div>

    <!-- ATUALIZAR PREÇO -->
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const precoUnitario = parseFloat(document.getElementById("preco-unitario").dataset.preco);
            const qtdInput = document.getElementById("qtd");
            const precoTotal = document.getElementById("preco-total");

            function atualizarPreco() {
                let qtd = parseInt(qtdInput.value) || 1;
                let total = precoUnitario * qtd;
                precoTotal.textContent = "R$ " + total.toLocaleString("pt-BR", { minimumFractionDigits: 2 });
            }

            qtdInput.addEventListener("input", atualizarPreco);
        });

        document.addEventListener("DOMContentLoaded", function () {
            const precoUnitario = parseFloat(document.getElementById("preco-unitario").dataset.preco);
            const qtdInput = document.getElementById("qtd");
            const precoTotal = document.getElementById("preco-total");
            const btnMais = document.getElementById("mais");
            const btnMenos = document.getElementById("menos");

            function atualizarPreco() {
                let qtd = parseInt(qtdInput.value) || 1;
                let total = precoUnitario * qtd;
                precoTotal.textContent = "R$ " + total.toLocaleString("pt-BR", { minimumFractionDigits: 2 });
            }

            // Eventos
            qtdInput.addEventListener("input", atualizarPreco);

            btnMais.addEventListener("click", function () {
                if (parseInt(qtdInput.value) < parseInt(qtdInput.max)) {
                    qtdInput.value = parseInt(qtdInput.value) + 1;
                    atualizarPreco();
                }
            });

            btnMenos.addEventListener("click", function () {
                if (parseInt(qtdInput.value) > parseInt(qtdInput.min)) {
                    qtdInput.value = parseInt(qtdInput.value) - 1;
                    atualizarPreco();
                }
            });
        });
    </script>

</html>

<?php
// =================== FECHA CONEXÃO ===================
if (isset($conn) && $conn instanceof mysqli) {
    $conn->close();
}
?>