<?php
// result.php
// Legge la password dalla sessione e la mostra all'utente

session_start();

// Se non c'è nessuna password in sessione, torna al form
if (!isset($_SESSION['password'])) {
    header("Location: index.php");
    exit;
}

$password = $_SESSION['password'];

// Cancelliamo la password dalla sessione dopo averla letta
unset($_SESSION['password']);
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>La tua Password</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 100px auto; }
        .result { padding: 20px; background: #e8f5e9; border-radius: 8px; border: 1px solid #a5d6a7; }
        .password { font-size: 24px; font-family: monospace; letter-spacing: 2px; }
        a { display: inline-block; margin-top: 20px; color: #1976d2; }
    </style>
</head>
<body>
    <h1>✅ Password Generata!</h1>

    <div class="result">
        <p>La tua nuova password sicura è:</p>
        <p class="password"><?= htmlspecialchars($password) ?></p>
    </div>

    <a href="index.php">← Genera un'altra password</a>

</body>
</html>