<?php
require_once 'conexao_pdo.php';

$mensagem = '';

// Buscar todos os médicos para o select
$sql_medicos = "SELECT id, nome, especialidade FROM medico ORDER BY nome";
$stmt_medicos = $pdo->query($sql_medicos);
$medicos = $stmt_medicos->fetchAll(PDO::FETCH_ASSOC);

$sql_pacientes = "SELECT id, nome FROM paciente ORDER BY nome";
$stmt_pacientes = $pdo->query($sql_pacientes);
$pacientes = $stmt_pacientes->fetchAll(PDO::FETCH_ASSOC);

// Criar consulta
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_medico = $_POST['medico_id'] ?? '';
    $data_consulta = $_POST['data_consulta'] ?? '';
    $id_paciente = $_POST['paciente_id'] ?? '';
    $observacoes = $_POST['observacoes'] ?? '';
    
    if ($id_medico && $data_consulta && $id_paciente) {
        try {
            $sql = "INSERT INTO consulta (id_paciente, id_medico, data_consulta, observacoes) 
                    VALUES (:id_paciente, :id_medico, :data_consulta, :observacoes)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':id_paciente' => $id_paciente,
                ':id_medico' => $id_medico,
                ':data_consulta' => $data_consulta,
                ':observacoes' => $observacoes
            ]);
            header('Location: Read_consulta.php?mensagem=Consulta agendada com sucesso');
            exit;
        } catch (PDOException $e) {
            $mensagem = 'Erro ao agendar: ' . $e->getMessage();
        }
    } else {
        $mensagem = 'Preencha todos os campos obrigatórios.';
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar consulta</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 20px auto; padding: 0 10px; }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        select, input, textarea {
            padding: 8px;
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        textarea { resize: vertical; min-height: 80px; }
        button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        .btn-voltar {
            background-color: #6c757d;
            padding: 10px 20px;
            margin-left: 10px;
            text-decoration: none;
            color: white;
        }
        .mensagem {
            padding: 10px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .sucesso {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .erro {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <h1>Marcar Consulta</h1>

    <?php if ($mensagem !== ''): ?>
        <div class="mensagem <?php echo strpos($mensagem, 'Erro') !== false ? 'erro' : 'sucesso'; ?>">
            <?php echo htmlspecialchars($mensagem); ?>
        </div>
    <?php endif; ?>

    <form action="Create_consulta.php" method="POST">
        <div class="form-group">
            <label for="paciente_id">Paciente *</label>
            <select id="paciente_id" name="paciente_id" required>
                <option value="">Selecione um paciente...</option>
                <?php foreach ($pacientes as $paciente): ?>
                    <option value="<?php echo $paciente['id']; ?>">
                        <?php echo htmlspecialchars($paciente['nome']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="medico_id">Médico *</label>
            <select id="medico_id" name="medico_id" required>
                <option value="">Selecione um médico...</option>
                <?php foreach ($medicos as $medico): ?>
                    <option value="<?php echo $medico['id']; ?>">
                        <?php echo htmlspecialchars($medico['nome']); ?> 
                        - <?php echo htmlspecialchars($medico['especialidade']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="data_consulta">Data e Hora *</label>
            <input type="datetime-local" id="data_consulta" name="data_consulta" required>
        </div>

        <div class="form-group">
            <label for="observacoes">Observações</label>
            <textarea id="observacoes" name="observacoes"></textarea>
        </div>

        <div>
            <button type="submit">Salvar Consulta</button>
            <a href="Read_consulta.php" class="btn-voltar">Voltar</a>
        </div>
    </form>
</body>
</html>