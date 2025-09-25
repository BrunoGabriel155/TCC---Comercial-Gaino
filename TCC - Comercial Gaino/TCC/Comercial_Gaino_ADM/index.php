<?php
session_start();

// Usuário e senha válidos
$usuario_correto = 'admin';
$senha_correta = '12345';

// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if ($usuario === $usuario_correto && $senha === $senha_correta) {
        $_SESSION['id'] = 1;
        header(header: 'Location: home.php');
        exit();
    } else {
        $erro = 'Usuário ou senha incorretos!';
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
    
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comercial Gaino - ADM</title>

    <link rel="stylesheet" href="style/index.css">
    <link rel="shortcut icon" href="Imagens/icone.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>
    <div class="login-box position-absolute top-50 start-50 translate-middle">
        <h2>Login</h2>
        <?php
        if (isset($_GET['erro']) && $_GET['erro'] == 1)
            echo "<h2 style='color:red !important;'>Descrepancia detectada</h2><h2>Errou foi muleke</h2>
        <div style='display:flex; flex-direction:row;'>
        </div>";
                ?>
            <form action="" method="post">
                <input type="text" name="email" placeholder="Usuário" required>
                <input type="password" name="senha" placeholder="Senha" required>
                <button type="submit" id="BtnGravar">Entrar</button>
            </form>

        <?php if (!empty($erro)) { ?>
            <div style="color: red; margin-bottom: 10px;"><?php echo $erro; ?></div>
        <?php } ?>
    </div>
</body>

</html>