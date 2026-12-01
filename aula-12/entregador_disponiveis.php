<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["tipo"] !== "entregador") {
    header("Location: index.php");
    exit;
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["aceitar_id"])) {
    $idEntrega = (int) $_POST["aceitar_id"];

    $sql = "UPDATE entregas
            SET id_entregador = :id_entregador, status = 'em_rota'
            WHERE id = :id AND status = 'disponivel'";
    $stm = $conexao->prepare($sql);
    $stm->execute([
        ":id_entregador" => $_SESSION["id_usuario"],
        ":id" => $idEntrega
    ]);

    if ($stm->rowCount() > 0) {
        $mensagem = "Entrega #$idEntrega aceita! Ela agora está em 'Minhas Entregas'.";
    }
}

$sql = "SELECT e.*, u.nome AS nome_consumidor
        FROM entregas e
        INNER JOIN usuarios u ON e.id_consumidor = u.id
        WHERE e.status = 'disponivel'
        ORDER BY e.id DESC";
$stm = $conexao->prepare($sql);
$stm->execute();
$entregas = $stm->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entregas Disponíveis - Entregador</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <div class="topo">
            <div>
                <strong>Entregador:</strong> <?php echo htmlspecialchars($_SESSION["nome"]); ?>
            </div>
            <div class="menu">
                <a href="entregador_disponiveis.php">Entregas Disponíveis</a>
                <a href="entregador_minhas.php">Minhas Entregas</a>
                <a href="sair.php">Sair</a>
            </div>
        </div>

        <h1>Entregas Disponíveis</h1>

        <?php if ($mensagem !== ""): ?>
            <div class="msg-ok"><?php echo htmlspecialchars($mensagem); ?></div>
        <?php endif; ?>

        <?php if (count($entregas) === 0): ?>
            <p>Não há entregas disponíveis no momento.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Consumidor</th>
                        <th>Dimensões (L x A x P)</th>
                        <th>Peso</th>
                        <th>Alerta</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($entregas as $entrega): ?>
                        <tr>
                            <td>#<?php echo $entrega["id"]; ?></td>
                            <td><?php echo htmlspecialchars($entrega["nome_consumidor"]); ?></td>
                            <td>
                                <?php
                                    echo $entrega["largura"] . " x " . $entrega["altura"] . " x " . $entrega["profundidade"] . " cm";
                                ?>
                            </td>
                            <td><?php echo $entrega["peso"]; ?> kg</td>
                            <td>
                                <?php if ($entrega["sensivel"] === "sim"): ?>
                                    <span class="alerta-sensivel">⚠ CONTEÚDO SENSÍVEL</span>
                                <?php else: ?>
                                    <span class="badge-normal">Normal</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="POST" action="entregador_disponiveis.php">
                                    <input type="hidden" name="aceitar_id" value="<?php echo $entrega["id"]; ?>">
                                    <button type="submit" class="btn-sucesso">Aceitar Entrega</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
