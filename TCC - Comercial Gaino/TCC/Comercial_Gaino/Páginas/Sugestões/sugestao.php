<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Comercial Gaino - Feedbeck </title>
    <link rel="stylesheet" href="sugestao.css">

    <link rel="shortcut icon" href="Imagens/icone.png" type="image/x-icon">

    <!-- Biblioteca SweetAlert 2 para Pop'ups animados -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- carrega a biblioteca Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Importa a Fonte diretamente do Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;700&display=swap" rel="stylesheet">

</head>

<body>
    <header> <!-- HEADER: Ele representa o Cabeçalho de uma página -->
        <div class="logo"><a href="../index.php"><img src="../../Imagens/Logo/logo.png"></a></div>
        <nav>
            <ul>
                <!-- &nbsp; = Serve para separar o icone da palavra -->
                <li><a href="../index.php"><i class="fa-solid fa-house" style="color: #ffffff;"></i>&nbsp; Início </a></li>
                <li><a href="../Produtos/produtos.php"><i class="fa-solid fa-cart-shopping" style="color: #ffffff;"></i>&nbsp; Produtos </a></li>
                <li><a href="../Sobre/sobre.php"><i class="fa-solid fa-circle-info" style="color: #ffffff;"></i>&nbsp; Sobre </a></li>
                <li><a href="#"><i class="fa-solid fa-phone" style="color: #ffffff;"></i>&nbsp; Contato </a></li>
            </ul>
        </nav>
    </header>

    <section class="banner">
        <!-- LAMPADA: Simboliza ideias e sugestões criativas -->
        <!-- CARTA: Indica o envio de mensagens de forma discreta -->
        <h1><i class="fa-solid fa-envelope" style="color: #FF7F00;"></i>&nbsp;&nbsp; Sugestões e Opiniões &nbsp;&nbsp;<i
                class="fa-solid fa-lightbulb" style="color: #FFD700;"></i></h1>

        <h3>Compartilhe suas ideias de forma anônima e nos ajude a melhorar!</h3>

        <!-- &nbsp; : Afastamento do Icone e da Palavra -->

        <div class="line-separator">
            <!-- Linha da biblioteca Font Awesome -->
            <i class="fa-solid fa-minus"></i>
        </div>
    </section>

    <main>
        <section class="form-section">
            <div class="form-box">
                <h2>Envie seu Feedback</h2>
                <form action="sugestao.php" method="post">
                    <label for="opinion">Opinião:</label>
                    <textarea id="opinion" name="mensagem" placeholder="Escreva uma Mensagem" required></textarea>

                    <button type="submit" id="BtnGravar" name="Enviar">Enviar</button>
                </form>
            </div>
        </section>
    </main>

    <?php
    require_once "Banco/conexao.php";

    if (isset($_REQUEST["Enviar"])) {
        $mensagem = $_REQUEST["mensagem"];

        try {
            $sqlInsert = $conn->prepare("INSERT INTO sugestoes(sugestoes_id, mensagem) VALUES (NULL, :mensagem)");
            $sqlInsert->bindValue(':mensagem', $mensagem);

            $sqlInsert->execute();

            echo "
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <script>
                Swal.fire({
                    title: 'Sucesso!',
                    text: 'Mensagem Anônima enviada com sucesso!',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href='../index.php'; // Redireciona depois de confirmar
                    }
                });
            </script>
            ";

        } catch (PDOException $erro) {
            echo $erro->getMessage();
        }
    }
    ?>

</body>

</html>