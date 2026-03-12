<?php
include_once "config.php";

$errors = "";
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($username === '' || $password === '' || $password_confirm === '') {
        $errors .= 'Alle velden zijn verplicht.<br>';
    }

    if (strlen($username) < 3) {
        $errors .= 'Gebruikersnaam moet minimaal 3 tekens lang zijn.<br>';
    }

    if ($password !== $password_confirm) {
        $errors .= 'Wachtwoorden komen niet overeen.<br>';
    }

    if (strlen($password) < 6) {
        $errors .= 'Wachtwoord moet minimaal 6 tekens lang zijn.<br>';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = :username');
        $stmt->execute([':username' => $username]);
        if ($stmt->fetch()) {
            $errors .= 'Gebruikersnaam bestaat al, kies een andere.<br>';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password) VALUES (:username, :password)');
            $stmt->execute([
                ':username' => $username,
                ':password' => $hashedPassword,
            ]);

            $success = 'Registratie geslaagd! U kunt nu inloggen.';
        }
    }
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
    <title>Registreren</title>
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
            max-width: 400px;
        }
        h1 {
            margin-top: 0;
            margin-bottom: 1rem;
            font-size: 1.5rem;
            text-align: center;
            color: #222;
        }
        .messages {
            margin-bottom: 1rem;
        }
        .error {
            background: #ffe5e5;
            color: #a70000;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        .success {
            background: #e5ffe9;
            color: #007a24;
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        label {
            display: block;
            margin-bottom: 0.25rem;
            font-weight: bold;
            font-size: 0.9rem;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 0.5rem 0.75rem;
            margin-bottom: 0.75rem;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 0.95rem;
        }
        button {
            width: 100%;
            padding: 0.6rem 0.75rem;
            background: #4c6fff;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
        }
        button:hover {
            background: #3f5ae0;
        }
        .link {
            text-align: center;
            margin-top: 0.75rem;
            font-size: 0.9rem;
        }
        .link a {
            color: #4c6fff;
            text-decoration: none;
        }
        .link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="card">
    <h1>Registreren</h1>

    <div class="messages">
        <?php if ($errors !== ''): ?>
            <div class="error"><?php echo $errors; ?></div>
        <?php endif; ?>

        <?php if ($success !== ''): ?>
            <div class="success"><?php echo e($success); ?></div>
        <?php endif; ?>
    </div>

    <form method="post" action="register.php" autocomplete="off">
        <label for="username">Gebruikersnaam</label>
        <input type="text" id="username" name="username" required value="<?php echo e($username ?? ''); ?>">

        <label for="password">Wachtwoord</label>
        <input type="password" id="password" name="password" required>

        <label for="password_confirm">Herhaal wachtwoord</label>
        <input type="password" id="password_confirm" name="password_confirm" required>

        <button type="submit">Account aanmaken</button>
    </form>

    <div class="link">
        <span>Heb je al een account?</span>
        <a href="login.php">Inloggen</a>
    </div>
</div>
</body>
</html>

