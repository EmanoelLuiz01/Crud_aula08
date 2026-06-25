<?php
// update.php - Atualizar os dados do paciente

require_once 'conexao_pdo.php';

$erro = '';
$medico = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $nome = trim($_POST['nome'] ?? '');
    $especialidade = trim($_POST['especialidade'] ?? '');
  

    if ($id === '') {
        header('Location: Read_medico.php?erro=ID do medico não informado');
        exit;
    }

    if ($nome === '' || $especialidade === '' ) {
        $erro = 'Preencha todos os campos obrigatórios.';
    } else {
        try {
            $sql = "UPDATE medico SET 
                    nome = :nome,
                    especialidade = :especialidade
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nome' => $nome,
                ':especialidade' => $especialidade,
                ':id' => $id,
            ]);

            header('Location: Read_medico.php?mensagem=' . urlencode('Medico atualizado com sucesso!'));
            exit;
        } catch (PDOException $e) {
            $erro = 'Erro ao atualizar: ' . $e->getMessage();
        }
    }

    $medico = [
        'id' => $id,
        'nome' => $nome,
        'especialidade' => $especialidade,
    ];

} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = $_GET['id'] ?? '';

    if ($id === '') {
        header('Location: Read_medico.php?erro=' . urlencode('ID do medico não informado'));
        exit;
    }

    try {
        $stmt = $pdo->prepare('SELECT * FROM medico WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $medico = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$medico) {
            header('Location: Read_medico.php?erro=' . urlencode('Medico não encontrado'));
            exit;
        }
    } catch (PDOException $e) {
        header('Location: Read_medico.php?erro=' . urlencode('Erro ao buscar medico: ' . $e->getMessage()));
        exit;
    }
} else {
    header('Location: Read_medico.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Medico</title>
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
    <h1>Editar medico</h1>

    <?php if ($erro !== ''): ?>
        <div class="msg"><?php echo htmlspecialchars($erro); ?></div>
    <?php endif; ?>

    <form action="Update_medico.php" method="POST">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($medico['id']); ?>">

        <div class="form-group">
            <label for="nome">Nome *</label>
            <input type="text" id="nome" name="nome" required maxlength="100" value="<?php echo htmlspecialchars($medico['nome']); ?>">
        </div>

        <div class="form-group">
            <label for="especialidade">Especialidade *</label>
            <input type="text" id="especialidade" name="especialidade" required maxlength="100" value="<?php echo htmlspecialchars($medico['especialidade']); ?>">
        </div>

        <button type="submit">Salvar alterações</button>
    </form>

    <a href="Read_medico.php" class="btn-voltar">Voltar para lista</a>
</body>
</html>

 