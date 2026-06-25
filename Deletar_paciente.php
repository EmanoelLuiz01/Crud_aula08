<?php
// delete.php - Excluir um paciente
require_once 'conexao_pdo.php';

// Verificar se o ID foi passado
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php?erro=ID do paciente não informado');
    exit;
}

$id = $_GET['id'];

try {
    // Buscar o paciente para confirmar que existe
    $sql = "SELECT nome FROM paciente WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $paciente = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$paciente) {
        header('Location: Read_paciente.php?erro=Paciente não encontrado');
        exit;
    }
    
    // Excluir o paciente
    $sql = "DELETE FROM paciente WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    
    // Redirecionar com mensagem de sucesso
    header('Location: Read_paciente.php?mensagem=Paciente "' . $paciente['nome'] . '" foi excluído com sucesso!');
    
} catch(PDOException $e) {
    header('Location: Read_paciente.php?erro=Erro ao excluir: ' . $e->getMessage());
}
?>