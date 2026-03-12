<?php
    include_once "config.php";

$errors = [];

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Vul zowel gebruikersnaam als wachtwoord in.';
    } else {
        $stmt = $pdo->prepare('SELECT id, username, password FROM users WHERE username = :username');
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'Onjuiste gebruikersnaam of wachtwoord.';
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
    <title>Inloggen</title>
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
    <h1>Inloggen</h1>

    <div class="messages">
        <?php foreach ($errors as $error): ?>
            <div class="error"><?php echo e($error); ?></div>
        <?php endforeach; ?>
    </div>

    <form method="post" action="login.php" autocomplete="off">
        <label for="username">Gebruikersnaam</label>
        <input type="text" id="username" name="username" required value="<?php echo e($username ?? ''); ?>">

        <label for="password">Wachtwoord</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Inloggen</button>
    </form>

    <div class="link">
        <span>Nog geen account?</span>
        <a href="register.php">Registreren</a>
    </div>
</div>
</body>
</html>

