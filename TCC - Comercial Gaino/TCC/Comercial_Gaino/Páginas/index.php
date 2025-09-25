<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comercial Gaino</title>
    <link rel="stylesheet" href="../CSS/index.css">

    <!-- carrega a biblioteca Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Importa a Fonte diretamente do Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;700&display=swap" rel="stylesheet">

    <!-- Link do Ícone do site -->
    <link rel="shortcut icon" href="../Imagens/Logo/icone.png" type="image/x-icon">

</head>

<body>
    <header> <!-- HEADER: Ele representa o Cabeçalho de uma página -->
        <div class="logo"><a href="index.php"><img src="../Imagens/Logo/logo.png"></a></div>
        <nav>
            <ul>
                <!-- &nbsp; = Serve para separar o icone a palavra -->
                <li><a href="index.php" class="ativo"><i class="fa-solid fa-house" style="color: #ffffff;"></i>&nbsp;
                        Início </a></li>
                <li><a href="Produtos/produtos.php?pagina=1"><i class="fa-solid fa-cart-shopping"
                            style="color: #ffffff;"></i>&nbsp; Produtos </a></li>
                <li><a href="Sobre/sobre.php"><i class="fa-solid fa-circle-info" style="color: #ffffff;"></i>&nbsp;
                        Sobre </a></li>
                <li><a href="Contato/contato.php"><i class="fa-solid fa-phone" style="color: #ffffff;"></i>&nbsp;
                        Contato </a></li>
            </ul>
        </nav>
    </header>

    <main> <!-- MAIN: É o que indica o conteúdo principal de uma Página Web-->
        <section class="banner">
            <h1>Os melhores produtos para você!</h1>
            <p>Rações, Produtos Veterinários, Sementes e Ferramentas em Geral.</p>
            <div class="search-container">
                <input type="text" placeholder="Buscar produtos...">
                <!-- Lupa da biblioteca Font Awesome -->
                <button><i class="fa-solid fa-magnifying-glass" style="color: #EBBC3B;"></i></button>
            </div>

            <div class="line-separator">
                <!-- Linha da biblioteca Font Awesome -->
                <i class="fa-solid fa-minus"></i>
            </div>

            <div class="register-message">
                <h4>Encontre aqui tudo o que seu pet e sua casa precisam, com qualidade e confiança!</h4>
            </div>

        </section>

        <section class="mais-vendidos"> <!-- SECTION : Utilizado para grupar elementos relacionados em uma página web-->
            <h2><i class="fa-solid fa-star" style="color: #FFD43B;"></i> Mais Vendidos do Momento <i
                    class="fa-solid fa-star" style="color: #FFD43B;"></i></h2>
            <div class="produtos-grid">
                <div class="produto">
                    <img src="../Imagens/Proporções/250 X 250.png" alt="Ração Premium">
                    <h3>Street Hunter</h3>
                    <p>Alimento balanceado para cães e gatos.</p>
                    <span class="preco">R$ 579,90</span>
                </div>
                <div class="produto">
                    <img src="../Imagens/Proporções/250 X 250.png" alt="Semente de Milho">
                    <h3>Espada</h3>
                    <p>Alta produtividade para sua leitura.</p>
                    <span class="preco">R$ 555,00</span>
                </div>
                <div class="produto">
                    <img src="../Imagens/Proporções/250 X 250.png" alt="Ferramenta Multiuso">
                    <h3>Negão</h3>
                    <p>Praticidade para diversas tarefas.</p>
                    <span class="preco">R$ 759,90</span>
                </div>
                <div class="produto">
                    <img src="../Imagens/Proporções/250 X 250.png" alt="Carrinho de Mão">
                    <h3>Fábio Hermano</h3>
                    <p>Ideal para transporte pesado e para o dia a dia.</p>
                    <span class="preco">R$ 0,90</span>
                </div>
            </div>
        </section>

        <section class="depoimento-clientes">
            <h2>
                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                Avaliações de Clientes
                <i class="fa-solid fa-star" style="color: #FFD43B;"></i>
                
                <!-- Elfsight Google Reviews | Untitled Google Reviews -->
                <script src="https://elfsightcdn.com/platform.js" async></script>
                <div class="elfsight-app-f1d56a5c-3a25-40c0-932e-b8f6f2131be2" data-elfsight-app-lazy></div>
                </div>
        </section>

    </main>

    <a href="Sugestões/sugestao.php" class="feedback-btn" title="Sugestões">
        <!-- Botão para sugestões/dicas Anônimas -->
        <i class="fa-solid fa-comments" style="color: #FFD43B;"></i>
        <!-- Balão de Comentarios da biblioteca Font Awesome -->
    </a>

</body>

</html>