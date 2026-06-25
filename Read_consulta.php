
<?php
require_once 'conexao_pdo.php';

$mensagem = '';
$filtro_medico = isset($_GET['medico']) ? (int)$_GET['medico'] : 0;

// Buscar todos os médicos para o select
try {
    $stmt_medicos = $pdo->query('SELECT id, nome FROM medico ORDER BY nome');
    $medicos = $stmt_medicos->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $medicos = [];
}

// Buscar consultas com dados do médico e paciente
try {
    $sql = "SELECT c.id, c.data_consulta, c.observacoes, c.id_medico,
                    m.nome as medico, p.nome as paciente
            FROM consulta c
            JOIN medico m ON c.id_medico = m.id
            JOIN paciente p ON c.id_paciente = p.id";
    
    if ($filtro_medico > 0) {
        $sql .= " WHERE c.id_medico = :medico_id";
    }
    
    $sql .= " ORDER BY c.data_consulta DESC";
    
    $stmt = $pdo->prepare($sql);
    
    if ($filtro_medico > 0) {
        $stmt->execute([':medico_id' => $filtro_medico]);
    } else {
        $stmt->execute();
    }
    
    $consultas = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $mensagem = 'Erro ao buscar consultas: ' . $e->getMessage();
    $consultas = [];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Consultas</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 1000px; margin: 20px auto; padding: 0 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 8px 10px; border: 1px solid #ddd; text-align: left; }
        th { background: #f4f4f4; }
        .actions a { margin-right: 8px; }
        .msg { padding: 10px; background: #eef; border: 1px solid #ccd; }
        .top { display:flex; justify-content:space-between; align-items:center }
    </style>
</head>
<body>
    <div class="top">
        <button onclick="window.location.href='index.php'">Voltar</button>
        <h1>Consultas</h1>
        <div>
            <a href="Create_consulta.php">Nova consulta</a>
        </div>
    </div>

    <div style="margin: 20px 0; padding: 15px; background: #f9f9f9; border-radius: 4px;">
        <form method="GET" action="Read_consulta.php" style="display: flex; gap: 10px; align-items: center;">
            <label for="medico" style="margin: 0; font-weight: bold;">Filtrar por médico:</label>
            <select id="medico" name="medico" style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="">Todos os médicos</option>
                <?php foreach ($medicos as $m): ?>
                    <option value="<?php echo $m['id']; ?>" <?php echo $filtro_medico == $m['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($m['nome']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" style="padding: 8px 15px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer;">Filtrar</button>
            <?php if ($filtro_medico > 0): ?>
                <a href="Read_consulta.php" style="padding: 8px 15px; background-color: #6c757d; color: white; text-decoration: none; border-radius: 4px;">Limpar</a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (!empty($_GET['mensagem'])): ?>
        <div class="msg"><?php echo htmlspecialchars($_GET['mensagem']); ?></div>
    <?php elseif ($mensagem !== ''): ?>
        <div class="msg"><?php echo htmlspecialchars($mensagem); ?></div>
    <?php endif; ?>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Paciente</th>
                <th>Médico</th>
                <th>Data/Hora</th>
                <th>Observações</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($consultas) === 0): ?>
                <tr><td colspan="6">Nenhuma consulta cadastrada.</td></tr>
            <?php else: ?>
                <?php foreach ($consultas as $c): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($c['id']); ?></td>
                        <td><?php echo htmlspecialchars($c['paciente']); ?></td>
                        <td><?php echo htmlspecialchars($c['medico']); ?></td>
                        <td><?php echo htmlspecialchars(date('d/m/Y H:i', strtotime($c['data_consulta']))); ?></td>
                        <td><?php echo htmlspecialchars($c['observacoes']); ?></td>
                        <td class="actions">
                            <a href="Deletar_consulta.php?id=<?php echo urlencode($c['id']); ?>" onclick="return confirm('Excluir esta consulta?')">Excluir</a>
                            <a href="Update_consulta.php?id=<?php echo urlencode($c['id']); ?>">Editar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>