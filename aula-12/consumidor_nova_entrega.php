<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["tipo"] !== "consumidor") {
    header("Location: index.php");
    exit;
}

$mensagem = "";
$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $largura = (float) ($_POST["largura"] ?? 0);
    $altura = (float) ($_POST["altura"] ?? 0);
    $profundidade = (float) ($_POST["profundidade"] ?? 0);
    $peso = (float) ($_POST["peso"] ?? 0);
    $sensivel = ($_POST["sensivel"] ?? "nao") === "sim" ? "sim" : "nao";

    if ($largura <= 0 || $altura <= 0 || $profundidade <= 0 || $peso <= 0) {
        $erro = "Informe valores maiores que zero para dimensões e peso.";
    } else {
        $sql = "INSERT INTO entregas (id_consumidor, id_entregador, largura, altura, profundidade, peso, sensivel, status)
                VALUES (:id_consumidor, NULL, :largura, :altura, :profundidade, :peso, :sensivel, 'disponivel')";
        $stm = $conexao->prepare($sql);
        $stm->execute([
            ":id_consumidor" => $_SESSION["id_usuario"],
            ":largura" => $largura,
            ":altura" => $altura,
            ":profundidade" => $profundidade,
            ":peso" => $peso,
            ":sensivel" => $sensivel
        ]);

        $mensagem = "Solicitação de entrega registrada com sucesso!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Entrega - Consumidor</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <div class="topo">
            <div>
                <strong>Consumidor:</strong> <?php echo htmlspecialchars($_SESSION["nome"]); ?>
            </div>
            <div class="menu">
                <a href="consumidor_nova_entrega.php">Solicitar Entrega</a>
                <a href="consumidor_entregas.php">Minhas Solicitações</a>
                <a href="sair.php">Sair</a>
            </div>
        </div>

        <h1>Solicitar Nova Entrega</h1>

        <?php if ($mensagem !== ""): ?>
            <div class="msg-ok"><?php echo htmlspecialchars($mensagem); ?></div>
        <?php endif; ?>

        <?php if ($erro !== ""): ?>
            <div class="msg-erro"><?php echo htmlspecialchars($erro); ?></div>
        <?php endif; ?>

        <form class="formulario" method="POST" action="consumidor_nova_entrega.php">
            <div>
                <label for="largura">Largura (cm):</label>
                <input type="number" id="largura" name="largura" step="0.01" min="0.01" required>
            </div>

            <div>
                <label for="altura">Altura (cm):</label>
                <input type="number" id="altura" name="altura" step="0.01" min="0.01" required>
            </div>

            <div>
                <label for="profundidade">Profundidade (cm):</label>
                <input type="number" id="profundidade" name="profundidade" step="0.01" min="0.01" required>
            </div>

            <div>
                <label for="peso">Peso (kg):</label>
                <input type="number" id="peso" name="peso" step="0.01" min="0.01" required>
            </div>

            <div>
                <label>Conteúdo sensível?</label>
                <label style="font-weight: normal; display: inline-block; margin-right: 12px;">
                    <input type="radio" name="sensivel" value="sim"> Sim
                </label>
                <label style="font-weight: normal; display: inline-block;">
                    <input type="radio" name="sensivel" value="nao" checked> Não
                </label>
            </div>

            <div>
                <input type="submit" value="Solicitar Entrega">
            </div>
        </form>
    </div>
</body>
</html>
