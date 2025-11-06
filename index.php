<?php
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Inclui a configuração do banco de dados
    require_once 'config.php';

    $nome = trim($_POST['nome']);
    $cpf = trim($_POST['cpf']);

    if (!preg_match("/^[0-9]{11}$/", $cpf)) {
        $error_message = "⚠️ CPF inválido. Deve conter exatamente 11 números.";
    } else {
        // Usando Prepared Statements para prevenir SQL Injection
        $stmt = $conn->prepare("SELECT cpf FROM usuarios WHERE cpf = ?");
        $stmt->bind_param("s", $cpf);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            // Usuário já existe, redireciona para a segunda página
            $stmt->close();
            $conn->close();
            header("Location: segundapagina.php?cpf=$cpf&nome=" . urlencode($nome));
            exit();
        } else {
            // Usuário não existe, insere no banco de dados
            $stmt_insert = $conn->prepare("INSERT INTO usuarios (cpf, nome) VALUES (?, ?)");
            $stmt_insert->bind_param("ss", $cpf, $nome);
            
            if ($stmt_insert->execute()) {
                // Redireciona para a segunda página após o cadastro
                $stmt_insert->close();
                $conn->close();
                header("Location: segundapagina.php?cpf=$cpf&nome=" . urlencode($nome));
                exit();
            } else {
                $error_message = "❌ Erro ao cadastrar: " . $stmt_insert->error;
            }
            $stmt_insert->close();
        }
        $stmt->close();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistema de Login</title>
<style>
/* Reset básico e fontes */
body {
    margin: 0;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    background-color: #121829; /* Fundo azul escuro */
    color: #e0e0e0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Contêiner do formulário */
.container {
    background: #1e293b; /* Tom mais claro de azul */
    padding: 2.5rem;
    border-radius: 8px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
    width: 100%;
    max-width: 380px;
    text-align: center;
}

/* Título */
h2 {
    color: #ffffff;
    margin-top: 0;
    margin-bottom: 1.5rem;
    font-size: 1.8rem;
}

/* Rótulos dos campos */
label {
    display: block;
    text-align: left;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: #a0aec0; /* Cinza azulado claro */
}

/* Campos de input */
input {
    width: 100%;
    padding: 12px;
    margin-bottom: 1.5rem; /* Espaçamento entre os inputs */
    background: #2d3748; /* Fundo do input */
    border: 1px solid #4a5568;
    border-radius: 6px;
    color: #e2e8f0;
    font-size: 1rem;
    box-sizing: border-box; /* Garante que padding não afete a largura total */
    transition: border-color 0.3s;
}
input:focus {
    outline: none;
    border-color: #38bdf8; /* Azul vibrante no foco */
}

/* Botão de envio */
button {
    width: 100%;
    padding: 14px;
    background-color: #0ea5e9; /* Azul principal */
    border: none;
    color: #fff;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s;
}
button:hover, button:focus {
    background-color: #38bdf8; /* Azul mais claro no hover/focus */
    outline: none;
}
</style>
</head>
<body>
<div class="container">
    <h2>Sistema de Login com CPF</h2>
    <form method="POST" novalidate>
        <?php if (!empty($error_message)): ?>
            <p style='color:red;'><?php echo $error_message; ?></p>
        <?php endif; ?>
        <label>Nome:</label><br>
        <input type="text" name="nome" required>
        <label>CPF (apenas números):</label><br>
        <input type="text" name="cpf" minlength="11" maxlength="11" required>
        <button type="submit">Entrar</button>
    </form>
</div>
</body>
</html>
