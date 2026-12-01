<?php
require_once "conexao.php";

$mensagem = "";
$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";
    $tipo = $_POST["tipo"] ?? "";

    if ($nome === "" || $email === "" || $senha === "") {
        $erro = "Preencha todos os campos.";
    } elseif ($tipo !== "consumidor" && $tipo !== "entregador") {
        $erro = "Perfil inválido. Escolha consumidor ou entregador.";
    } else {
        $senhaHash = hash("sha256", $senha);

        try {
            $sql = "INSERT INTO usuarios (nome, email, senha, tipo) VALUES (:nome, :email, :senha, :tipo)";
            $stm = $conexao->prepare($sql);
            $stm->execute([
                ":nome" => $nome,
                ":email" => $email,
                ":senha" => $senhaHash,
                ":tipo" => $tipo
            ]);
            $mensagem = "Usuário cadastrado com sucesso! Agora você pode fazer login.";
        } catch (PDOException $e) {
            $erro = "Erro ao cadastrar: verifique se o e-mail já está em uso.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Sistema de Entregas</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Cadastro de Usuário</h1>

        <?php if ($mensagem !== ""): ?>
            <div class="msg-ok"><?php echo htmlspecialchars($mensagem); ?></div>
        <?php endif; ?>

        <?php if ($erro !== ""): ?>
            <div class="msg-erro"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <form class="formulario" method="POST" action="cadastro.php">
            <div>
                <label for="nome">Nome:</label>
                <input type="text" id="nome" name="nome" required>
            </div>

            <div>
                <label for="email">E-mail:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div>
                <label for="senha">Senha:</label>
                <input type="password" id="senha" name="senha" required>
            </div>

            <div>
                <label for="tipo">Perfil:</label>
                <select id="tipo" name="tipo" required>
                    <option value="consumidor">Consumidor</option>
                    <option value="entregador">Entregador</option>
                </select>
            </div>

            <div>
                <input type="submit" value="Cadastrar">
            </div>
        </form>

        <p>Já possui conta? <a href="index.php">Voltar ao login</a>.</p>
    </div>
</body>
</html>
