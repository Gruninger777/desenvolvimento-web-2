<?php
session_start();
require_once "conexao.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";
    $senhaHash = hash("sha256", $senha);

    $sql = "SELECT id, nome, tipo FROM usuarios WHERE email = :email AND senha = :senha";
    $stm = $conexao->prepare($sql);
    $stm->execute([
        ":email" => $email,
        ":senha" => $senhaHash
    ]);

    $usuario = $stm->fetch(PDO::FETCH_ASSOC);

    if ($usuario) {
        $_SESSION["id_usuario"] = $usuario["id"];
        $_SESSION["nome"] = $usuario["nome"];
        $_SESSION["tipo"] = $usuario["tipo"];

        if ($usuario["tipo"] === "consumidor") {
            header("Location: consumidor_nova_entrega.php");
            exit;
        } elseif ($usuario["tipo"] === "entregador") {
            header("Location: entregador_disponiveis.php");
            exit;
        } elseif ($usuario["tipo"] === "gerente") {
            header("Location: gerente_painel.php");
            exit;
        }
    } else {
        $erro = "E-mail ou senha incorretos.";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema de Entregas</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Sistema de Entregas — Login</h1>

        <?php if ($erro !== ""): ?>
            <div class="msg-erro"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <form class="formulario" method="POST" action="index.php">
            <div>
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div>
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>

            <div>
                <input type="submit" value="Entrar">
            </div>
        </form>

        <p>Ainda não tem conta? <a href="cadastro.php">Cadastre-se aqui</a>.</p>
    </div>
</body>
</html>
