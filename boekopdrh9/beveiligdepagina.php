<?php
session_start();

// controleren of gebruiker is ingelogd aan de hand van sessievariabelen
if (!isset($_SESSION["login_succesvol"]) || $_SESSION["login_succesvol"] !== true) {
    echo "U bent niet ingelogd. U hebt geen toegang tot deze pagina.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Beveiligde pagina</title>
</head>
<body>
    <h1>Beveiligde pagina</h1>
    <p>Welkom, <?php echo htmlspecialchars($_SESSION["login_gebruiker"]); ?>.</p>
    <p>Je bent succesvol ingelogd.</p>
</body>
</html>