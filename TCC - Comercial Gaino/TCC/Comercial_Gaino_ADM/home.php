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
    <title>Comercial Gaino - Home</title>
    <link rel="stylesheet" href="style/comercial-gaino.css">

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
                <li class="ativo"><a href="#"><i class="fa-solid fa-home"></i>&nbsp; Início</li></a>
                <li><a href="pedidos.php"><i class="fa-solid fa-box"></i>&nbsp; Pedidos</li></a>
                <li><a href="produtos.php"><i class="fa-solid fa-cart-shopping"></i>&nbsp; Produtos</li></a>
                <li><a href="mensagens.php"><i class="fa-solid fa-envelope"></i></i>&nbsp; Mensagens</li></a>
                <li><a href="index.php"><i class="fa-solid fa-right-from-bracket"></i>&nbsp; Sair</li></a>
            </ul>
        </aside>

        <!-- CONTEÚDO PRINCIPAL -->
        <main class="conteudo">
            <h1>Bem-vindo, Administrador Denisson!</h1>
            <p>Selecione uma das opções no menu lateral para gerenciar o sistema.</p>
        </main>
    </div>
</body>

</html>