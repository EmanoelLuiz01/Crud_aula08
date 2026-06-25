<?php
// delete.php - Excluir um paciente
require_once 'conexao_pdo.php';

// Verificar se o ID foi passado
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php?erro=ID do medico não informado');
    exit;
}

$id = $_GET['id'];

try {
    // Buscar o paciente para confirmar que existe
    $sql = "SELECT nome FROM medico WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    $medico = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$medico) {
        header('Location: Read_medico.php?erro=Medico não encontrado');
        exit;
    }
    
    // Excluir o paciente
    $sql = "DELETE FROM medico WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);
    
    // Redirecionar com mensagem de sucesso
    header('Location: Read_medico.php?mensagem=Medico "' . $medico['nome'] . '" foi excluído com sucesso!');
    
} catch(PDOException $e) {
    header('Location: Read_medico.php?erro=Erro ao excluir: ' . $e->getMessage());
}
?>