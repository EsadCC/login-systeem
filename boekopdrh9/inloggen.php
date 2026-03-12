<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Verbind met de database 'studenten_login' in plaats van 'fietsenmaker'
        $db = new PDO("mysql:host=localhost;dbname=studenten_login", "root", "");

        // regels 5 en 6: waarden uit tekstvakken
        $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_STRING);
        $password = $_POST["password"];

        // regels 7 t/m 9: query voorbereiden en uitvoeren, nu tegen de tabel 'users'
        $query = $db->prepare("SELECT * FROM users
                               WHERE username = :user");
        $query->bindParam("user", $username);
        $query->execute();

        // regel 10: aantal gevonden rijen
        if ($query->rowCount() == 1) {
            $result = $query->fetch(PDO::FETCH_ASSOC);

            // password_verify zoals in de tekst
            if (password_verify($password, $result["password"])) {
                // LOGIN SUCCESVOL (opdracht 5)
                $_SESSION["login_succesvol"] = true;          // boolean
                $_SESSION["login_gebruiker"]  = $username;    // gebruikersnaam

                // niet op de inlogpagina blijven:
                header("Location: beveiligdepagina.php");
                exit;
            } else {
                $_SESSION["login_succesvol"] = false;
                echo "Onjuiste gegevens!";
            }
        } else {
            $_SESSION["login_succesvol"] = false;
            echo "Onjuiste gegevens!";
        }

        echo "<br>";
    } catch (PDOException $e) {
        die("Error!: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Inloggen</title>
</head>
<body>
    <form method="post" action="">
        <label>Username</label><br>
        <input type="text" name="username"><br>

        <label>Password</label><br>
        <input type="password" name="password"><br>

        <input type="submit" name="inloggen" value="Inloggen"><br>
    </form>
</body>
</html>