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
    <title>Comercial Gaino - Mensagens</title>
    <link rel="stylesheet" href="style/mensagens.css">

    <link rel="shortcut icon" href="Imagens/icone.png" type="image/x-icon">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Fonte -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;700&display=swap" rel="stylesheet">
</head>

<body>
    <?php
    require_once "Banco/conexao.php";

    try {
        $sqlSelect = $conn->prepare("SELECT * FROM sugestoes ORDER BY sugestoes_id DESC");

        $sqlSelect->execute();

        $sugestoes = $sqlSelect->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $erro) {
        echo $erro->getMessage();
    }
    ?>

    <div class="container">
        <aside class="sidebar">
            <div class="logo">
                <img src="Imagens/logo.png" alt="Logo Gaino">
                <h2>Administrador</h2>
            </div>
            <ul class="menu">
                <li><a href="home.php"><i class="fa-solid fa-home"></i>&nbsp; Início</li></a>
                <li><a href="pedidos.php"><i class="fa-solid fa-box"></i>&nbsp; Pedidos</a></li>
                <li><a href="produtos.php"><i class="fa-solid fa-cart-shopping"></i>&nbsp; Produtos</a></li>
                <li class="ativo"><a href="#"><i class="fa-solid fa-envelope"></i>&nbsp; Mensagens</a></li>
                <li><a href="index.php"><i class="fa-solid fa-right-from-bracket"></i>&nbsp; Sair</a></li>
            </ul>
        </aside>

        <main class="conteudo">
            <h1>Bem-vindo, Administrador Denisson!</h1>
            <p>Selecione uma das opções no menu lateral para gerenciar o sistema.</p>

            <section class="mensagens">
                <h2>Mensagens Anônimas</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Sugestões</th>
                            <th>Visualizar Tudo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sugestoes as $sugestao): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($sugestao['mensagem']); ?></td>
                                <td><a href="#">Selecionar</a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>
</body>

</html>