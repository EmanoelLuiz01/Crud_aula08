<?php
require_once 'conexao_pdo.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$nome = trim($_POST['nome'] ?? '');
	$tipo_sanguineo = trim($_POST['tipo_sanguineo'] ?? '');
	$data_nascimento = $_POST['data_nascimento'] ?? '';

	if ($nome === '' || $tipo_sanguineo === '' || $data_nascimento === '') {
		$mensagem = 'Preencha todos os campos.';
	} else {
		try {
			$sql = "INSERT INTO paciente (nome, tipo_sanguineo, data_nascimento) VALUES (:nome, :tipo, :data)";
			$stmt = $pdo->prepare($sql);
			$stmt->execute([
				':nome' => $nome,
				':tipo' => $tipo_sanguineo,
				':data' => $data_nascimento
			]);

			header('Location: Read_paciente.php?mensagem=Paciente cadastrado com sucesso');
			exit;
		} catch (PDOException $e) {
			$mensagem = 'Erro ao cadastrar: ' . $e->getMessage();
		}
	}
}

// Buscar todos os pacientes
try {
	$stmt = $pdo->query('SELECT * FROM paciente ORDER BY id DESC');
	$pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
	$mensagem = 'Erro ao buscar pacientes: ' . $e->getMessage();
	$pacientes = [];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="UTF-8">
	<title>Lista de Pacientes</title>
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
		<h1>Pacientes</h1>
		<div>
			<a href="Create_paciente.php">Novo paciente</a>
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
				<th>Tipo Sanguíneo</th>
				<th>Data de Nascimento</th>
				<th>Ações</th>
			</tr>
		</thead>
		<tbody>
			<?php if (count($pacientes) === 0): ?>
				<tr><td colspan="5">Nenhum paciente cadastrado.</td></tr>
			<?php else: ?>
				<?php foreach ($pacientes as $p): ?>
					<tr>
						<td><?php echo htmlspecialchars($p['id']); ?></td>
						<td><?php echo htmlspecialchars($p['nome']); ?></td>
						<td><?php echo htmlspecialchars($p['tipo_sanguineo']); ?></td>
						<td><?php echo htmlspecialchars($p['data_nascimento']); ?></td>
						<td class="actions">
							<a href="Deletar_paciente.php?id=<?php echo urlencode($p['id']); ?>" onclick="return confirm('Excluir este paciente?')">Excluir</a>
							<a href="Update_paciente.php?id=<?php echo urlencode($p['id']); ?>">Editar</a>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>
</body>
</html>
