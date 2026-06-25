<?php
require_once 'conexao_pdo.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$nome = trim($_POST['nome'] ?? '');
	$especialidade = trim($_POST['especialidade'] ?? '');

	if ($nome === '' || $especialidade === '') {
		$mensagem = 'Preencha todos os campos.';
	} else {
		try {
			$sql = "INSERT INTO medico (nome, especialidade) VALUES (:nome, :especialidade)";
			$stmt = $pdo->prepare($sql);
			$stmt->execute([
				':nome' => $nome,
				':especialidade' => $especialidade
			]);

			header('Location: Read_medico.php?mensagem=Médico cadastrado com sucesso');
			exit;
		} catch (PDOException $e) {
			$mensagem = 'Erro ao cadastrar: ' . $e->getMessage();
		}
	}
}

// Buscar todos os médicos
try {
	$stmt = $pdo->query('SELECT * FROM medico ORDER BY id DESC');
	$medicos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
	$mensagem = 'Erro ao buscar médicos: ' . $e->getMessage();
	$medicos = [];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="UTF-8">
	<title>Lista de medicos</title>
	<style>
		body { font-family: Arial, sans-serif; max-width: 900px; margin: 20px auto; padding: 0 10px; }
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
		<h1>Médicos</h1>
		<div>
			<a href="Create_medico.php">Novo médico</a>
		</div>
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
				<th>Nome</th>
				<th>Especialidade</th>
                <th>Ações</th>
				<th>Consultas do dia</th>
			</tr>
		</thead>
		<tbody>
			<?php if (count($medicos) === 0): ?>
				<tr><td colspan="3">Nenhum médico cadastrado.</td></tr>
			<?php else: ?>
				<?php foreach ($medicos as $m): ?>
					<tr>
						<td><?php echo htmlspecialchars($m['id']); ?></td>
						<td><?php echo htmlspecialchars($m['nome']); ?></td>
						<td><?php echo htmlspecialchars($m['especialidade']); ?></td>
						<td class="actions">
							<a href="Deletar_medico.php?id=<?php echo urlencode($m['id']); ?>" onclick="return confirm('Excluir este médico?')">Excluir</a>
							<a href="Update_medico.php?id=<?php echo urlencode($m['id']); ?>">Editar</a>
						</td>
						<td>
							<a href="Read_consulta.php?medico_id=<?php echo urlencode($m['id']); ?>">Ver consultas</a>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>
</body>
</html>
