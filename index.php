<?php
// index.php
// Pagina principale con il form per generare la password

session_start();
require 'functions.php';

if (isset($_GET['lunghezza']) && $_GET['lunghezza'] > 0) {
    $lunghezza = (int) $_GET['lunghezza'];

    // Raccogliamo le opzioni scelte dall'utente tramite checkbox
    $opzioni = isset($_GET['opzioni']) ? $_GET['opzioni'] : [];

    // Generiamo la password e la salviamo in sessione
    $password = generaPassword($lunghezza, $opzioni);
    $_SESSION['password'] = $password;

    // Redirect alla pagina del risultato
    header("Location: Result.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Generatore di Password</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 100px auto; }
        input[type="number"] { padding: 8px; font-size: 16px; width: 80px; }
        button { padding: 8px 16px; font-size: 16px; cursor: pointer; margin-top: 12px; }
        .checkbox-group { margin: 16px 0; display: flex; flex-direction: column; gap: 8px; }
        label { font-size: 15px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Generatore di Password</h1>

    <form method="GET">

        <label for="lunghezza"><strong>Lunghezza della password:</strong></label><br><br>
        <input type="number" name="lunghezza" id="lunghezza" min="4" max="12">

        <br><br>
        <strong>Includi nella password:</strong>
        <div class="checkbox-group">
            <label>
                <input type="checkbox" name="opzioni[]" value="minuscole" checked>
                Lettere minuscole (a-z)
            </label>
            <label>
                <input type="checkbox" name="opzioni[]" value="maiuscole" checked>
                Lettere maiuscole (A-Z)
            </label>
            <label>
                <input type="checkbox" name="opzioni[]" value="numeri" checked>
                Numeri (0-9)
            </label>
            <label>
                <input type="checkbox" name="opzioni[]" value="simboli" checked>
                Simboli (!@#$%...)
            </label>
        </div>

        <button type="submit">Genera Password</button>
    </form>

</body>
</html>