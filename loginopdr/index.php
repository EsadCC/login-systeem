<?php
    include_once "config.php";

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Beveiligde pagina</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .card {
            background: #fff;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }
        h1 {
            margin-top: 0;
            margin-bottom: 0.5rem;
            font-size: 1.8rem;
            color: #222;
        }
        p {
            margin-top: 0.25rem;
            margin-bottom: 1rem;
            color: #555;
        }
        a.button {
            display: inline-block;
            padding: 0.6rem 1rem;
            background: #ff4c4c;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.95rem;
        }
        a.button:hover {
            background: #e03d3d;
        }
    </style>
</head>
<body>
<div class="card">
    <h1>Welkom, <?php echo e($_SESSION['username'] ?? 'gebruiker'); ?>!</h1> <!-- Als de user geen username heeft krijgt degene automatisch de naam "gebruiker". -->
    <p>Je bent succesvol ingelogd op de beveiligde pagina.</p>
    <a href="logout.php" class="button">Uitloggen</a>
</div>
</body>
</html>

