<?php
// update.php - Atualizar os dados do paciente

require_once 'conexao_pdo.php';

$erro = '';
$paciente = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $nome = trim($_POST['nome'] ?? '');
    $tipo_sanguineo = trim($_POST['tipo_sanguineo'] ?? '');
    $data_nascimento = $_POST['data_nascimento'] ?? '';

    if ($id === '') {
        header('Location: Read_paciente.php?erro=ID do paciente não informado');
        exit;
    }

    if ($nome === '' || $tipo_sanguineo === '' || $data_nascimento === '') {
        $erro = 'Preencha todos os campos obrigatórios.';
    } else {
        try {
            $sql = "UPDATE paciente SET 
                    nome = :nome,
                    tipo_sanguineo = :tipo_sanguineo,
                    data_nascimento = :data_nascimento
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome' => $nome,
                ':tipo_sanguineo' => $tipo_sanguineo,
                ':data_nascimento' => $data_nascimento,
                ':id' => $id,
            ]);

            header('Location: Read_paciente.php?mensagem=' . urlencode('Paciente atualizado com sucesso!'));
            exit;
        } catch (PDOException $e) {
            $erro = 'Erro ao atualizar: ' . $e->getMessage();
        }
    }

    $paciente = [
        'id' => $id,
        'nome' => $nome,
        'tipo_sanguineo' => $tipo_sanguineo,
        'data_nascimento' => $data_nascimento,
    ];

} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = $_GET['id'] ?? '';

    if ($id === '') {
        header('Location: Read_paciente.php?erro=' . urlencode('ID do paciente não informado'));
        exit;
    }

    try {
        $stmt = $pdo->prepare('SELECT * FROM paciente WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $paciente = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$paciente) {
            header('Location: Read_paciente.php?erro=' . urlencode('Paciente não encontrado'));
            exit;
        }
    } catch (PDOException $e) {
        header('Location: Read_paciente.php?erro=' . urlencode('Erro ao buscar paciente: ' . $e->getMessage()));
        exit;
    }
} else {
    header('Location: Read_paciente.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Paciente</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .msg {
            padding: 10px;
            background: #fee;
            border: 1px solid #f5c2c7;
            margin-bottom: 15px;
            border-radius: 4px;
            color: #842029;
        }
        .btn-voltar {
            display: inline-block;
            margin-top: 10px;
            text-decoration: none;
            color: #fff;
            background-color: #6c757d;
            padding: 10px 20px;
            border-radius: 4px;
        }
        .btn-voltar:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <h1>Editar Paciente</h1>

    <?php if ($erro !== ''): ?>
        <div class="msg"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <form action="Update_paciente.php" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($paciente['id']); ?>">

        <div class="form-group">
            <label for="nome">Nome *</label>
            <input type="text" id="nome" name="nome" required maxlength="100" value="<?php echo htmlspecialchars($paciente['nome']); ?>">
        </div>

        <div class="form-group">
            <label for="tipo_sanguineo">Tipo Sanguíneo *</label>
            <input type="text" id="tipo_sanguineo" name="tipo_sanguineo" required maxlength="50" value="<?php echo htmlspecialchars($paciente['tipo_sanguineo']); ?>">
        </div>

        <div class="form-group">
            <label for="data_nascimento">Data de Nascimento *</label>
            <input type="date" id="data_nascimento" name="data_nascimento" required value="<?php echo htmlspecialchars($paciente['data_nascimento']); ?>">
        </div>

        <button type="submit">Salvar alterações</button>
    </form>

    <a href="Read_paciente.php" class="btn-voltar">Voltar para lista</a>
</body>
</html>

 