<?php
session_start();
require_once "conexao.php";

if (!isset($_SESSION["id_usuario"]) || $_SESSION["tipo"] !== "gerente") {
    header("Location: index.php");
    exit;
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $acao = $_POST["acao"] ?? "";
    $idEntrega = (int) ($_POST["id_entrega"] ?? 0);

    if ($acao === "cancelar" && $idEntrega > 0) {
        $sql = "UPDATE entregas SET status = 'cancelada' WHERE id = :id";
        $stm = $conexao->prepare($sql);
        $stm->execute([":id" => $idEntrega]);
        $mensagem = "Entrega #$idEntrega cancelada.";
    } elseif ($acao === "excluir" && $idEntrega > 0) {
        $sql = "DELETE FROM entregas WHERE id = :id";
        $stm = $conexao->prepare($sql);
        $stm->execute([":id" => $idEntrega]);
        $mensagem = "Entrega #$idEntrega excluída permanentemente.";
    }
}

$filtroStatus = $_GET["status"] ?? "todos";
$statusValidos = ["disponivel", "em_rota", "entregue", "cancelada"];

if (in_array($filtroStatus, $statusValidos, true)) {
    $sql = "SELECT e.*, c.nome AS nome_consumidor, en.nome AS nome_entregador
            FROM entregas e
            INNER JOIN usuarios c ON e.id_consumidor = c.id
            LEFT JOIN usuarios en ON e.id_entregador = en.id
            WHERE e.status = :status
            ORDER BY e.id DESC";
    $stm = $conexao->prepare($sql);
    $stm->execute([":status" => $filtroStatus]);
} else {
    $filtroStatus = "todos";
    $sql = "SELECT e.*, c.nome AS nome_consumidor, en.nome AS nome_entregador
            FROM entregas e
            INNER JOIN usuarios c ON e.id_consumidor = c.id
            LEFT JOIN usuarios en ON e.id_entregador = en.id
            ORDER BY e.id DESC";
    $stm = $conexao->prepare($sql);
    $stm->execute();
}

$entregas = $stm->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Gerente - Sistema de Entregas</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <div class="topo">
            <div>
                <strong>Gerente:</strong> <?php echo htmlspecialchars($_SESSION["nome"]); ?>
            </div>
            <div class="menu">
                <a href="gerente_painel.php">Todas as Entregas</a>
                <a href="sair.php">Sair</a>
            </div>
        </div>

        <h1>Painel Administrativo — Entregas</h1>

        <?php if ($mensagem !== ""): ?>
            <div class="msg-ok"><?php echo htmlspecialchars($mensagem); ?></div>
        <?php endif; ?>

        <form method="GET" action="gerente_painel.php" style="display: flex; gap: 10px; align-items: end; max-width: 400px; margin-bottom: 16px;">
            <div style="flex: 1;">
                <label for="status">Filtrar por status:</label>
                <select id="status" name="status">
                    <option value="todos" <?php echo $filtroStatus === "todos" ? "selected" : ""; ?>>Todos</option>
                    <option value="disponivel" <?php echo $filtroStatus === "disponivel" ? "selected" : ""; ?>>Disponível</option>
                    <option value="em_rota" <?php echo $filtroStatus === "em_rota" ? "selected" : ""; ?>>Em rota</option>
                    <option value="entregue" <?php echo $filtroStatus === "entregue" ? "selected" : ""; ?>>Entregue</option>
                    <option value="cancelada" <?php echo $filtroStatus === "cancelada" ? "selected" : ""; ?>>Cancelada</option>
                </select>
            </div>
            <button type="submit">Filtrar</button>
        </form>

        <?php if (count($entregas) === 0): ?>
            <p>Nenhuma entrega encontrada para o filtro selecionado.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Consumidor</th>
                        <th>Entregador</th>
                        <th>Dimensões (L x A x P)</th>
                        <th>Peso</th>
                        <th>Conteúdo</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($entregas as $entrega): ?>
                        <tr>
                            <td>#<?php echo $entrega["id"]; ?></td>
                            <td><?php echo htmlspecialchars($entrega["nome_consumidor"]); ?></td>
                            <td><?php echo $entrega["nome_entregador"] ? htmlspecialchars($entrega["nome_entregador"]) : "—"; ?></td>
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
                                <div class="acoes-inline">
                                    <?php if ($entrega["status"] !== "cancelada" && $entrega["status"] !== "entregue"): ?>
                                        <form method="POST" action="gerente_painel.php?status=<?php echo urlencode($filtroStatus); ?>">
                                            <input type="hidden" name="acao" value="cancelar">
                                            <input type="hidden" name="id_entrega" value="<?php echo $entrega["id"]; ?>">
                                            <button type="submit" class="btn-aviso">Cancelar</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="POST" action="gerente_painel.php?status=<?php echo urlencode($filtroStatus); ?>" onsubmit="return confirm('Tem certeza que deseja excluir esta entrega?');">
                                        <input type="hidden" name="acao" value="excluir">
                                        <input type="hidden" name="id_entrega" value="<?php echo $entrega["id"]; ?>">
                                        <button type="submit" class="btn-perigo">Excluir</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
