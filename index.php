<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital - Menu</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; }
        .container { max-width: 900px; margin: 20px auto; padding: 20px; }
        h1 { text-align: center; margin-bottom: 30px; color: #333; }
        .menu { display: flex; gap: 15px; justify-content: center; }
        button { padding: 12px 30px; font-size: 1em; border: none; background: #007bff; color: white; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Menu Principal</h1>
        <div class="menu">
            <button onclick="window.location.href='Read_paciente.php'">Pacientes</button>
            <button onclick="window.location.href='Read_medico.php'">Médicos</button>
            <button onclick="window.location.href='Read_consulta.php'">Consultas</button>
        </div>
    </div>
</body>
</html>
</body>
</html>