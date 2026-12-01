<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["tipo"] !== "entregador") {
    header("Location: index.php");
    exit;
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["concluir_id"])) {
    $idEntrega = (int) $_POST["concluir_id"];

    $sql = "UPDATE entregas
            SET status = 'entregue'
            WHERE id = :id AND id_entregador = :id_entregador AND status = 'em_rota'";
    $stm = $conexao->prepare($sql);
    $stm->execute([
        ":id" => $idEntrega,
        ":id_entregador" => $_SESSION["id_usuario"]
    ]);

    if ($stm->rowCount() > 0) {
        $mensagem = "Entrega #$idEntrega marcada como entregue!";
    }
}

$sql = "SELECT e.*, u.nome AS nome_consumidor
        FROM entregas e
        INNER JOIN usuarios u ON e.id_consumidor = u.id
        WHERE e.id_entregador = :id_entregador
        ORDER BY e.id DESC";
$stm = $conexao->prepare($sql);
$stm->execute([":id_entregador" => $_SESSION["id_usuario"]]);
$entregas = $stm->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Entregas - Entregador</title>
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

        <h1>Minhas Entregas</h1>

        <?php if ($mensagem !== ""): ?>
            <div class="msg-ok"><?php echo htmlspecialchars($mensagem); ?></div>
        <?php endif; ?>

        <?php if (count($entregas) === 0): ?>
            <p>Você ainda não aceitou nenhuma entrega.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Consumidor</th>
                        <th>Dimensões (L x A x P)</th>
                        <th>Peso</th>
                        <th>Alerta</th>
                        <th>Status</th>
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
                                <span class="status status-<?php echo htmlspecialchars($entrega["status"]); ?>">
                                    <?php echo htmlspecialchars($entrega["status"]); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($entrega["status"] === "em_rota"): ?>
                                    <form method="POST" action="entregador_minhas.php">
                                        <input type="hidden" name="concluir_id" value="<?php echo $entrega["id"]; ?>">
                                        <button type="submit" class="btn-sucesso">Marcar como Entregue</button>
                                    </form>
                                <?php else: ?>
                                    —
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
