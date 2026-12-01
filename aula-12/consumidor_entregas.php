<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["tipo"] !== "consumidor") {
    header("Location: index.php");
    exit;
}

$sql = "SELECT e.*, u.nome AS nome_entregador
        FROM entregas e
        LEFT JOIN usuarios u ON e.id_entregador = u.id
        WHERE e.id_consumidor = :id_consumidor
        ORDER BY e.id DESC";
$stm = $conexao->prepare($sql);
$stm->execute([":id_consumidor" => $_SESSION["id_usuario"]]);
$entregas = $stm->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Solicitações - Consumidor</title>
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

        <h1>Minhas Solicitações de Entrega</h1>

        <?php if (count($entregas) === 0): ?>
            <p>Você ainda não solicitou nenhuma entrega.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Dimensões (L x A x P)</th>
                        <th>Peso</th>
                        <th>Conteúdo</th>
                        <th>Status</th>
                        <th>Entregador</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($entregas as $entrega): ?>
                        <tr>
                            <td>#<?php echo $entrega["id"]; ?></td>
                            <td>
                                <?php
                                    echo $entrega["largura"] . " x " . $entrega["altura"] . " x " . $entrega["profundidade"] . " cm";
                                ?>
                            </td>
                            <td><?php echo $entrega["peso"]; ?> kg</td>
                            <td>
                                <?php if ($entrega["sensivel"] === "sim"): ?>
                                    <span class="alerta-sensivel">SENSÍVEL</span>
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
                                <?php echo $entrega["nome_entregador"] ? htmlspecialchars($entrega["nome_entregador"]) : "Aguardando entregador"; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
