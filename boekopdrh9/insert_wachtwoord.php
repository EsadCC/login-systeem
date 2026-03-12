<?php
try {
    $db = new PDO("mysql:host=localhost;dbname=fietsenmaker", "root", "");

    // vaste voorbeeldgegevens uit het boek
    $username = "ik";
    $wachtwoord_plat = "geheim";

    // wachtwoord hashen
    $password = password_hash($wachtwoord_plat, PASSWORD_DEFAULT);

    // invoegen in tabel gebruikers (id, username, password)
    $query = $db->prepare("INSERT INTO gebruikers(username, password)
                           VALUES(:user, :password)");
    $query->bindParam("user", $username);
    $query->bindParam("password", $password);

    if ($query->execute()) {
        echo "De nieuwe gegevens zijn toegevoegd.";
    } else {
        echo "Er is een fout opgetreden!";
    }
} catch (PDOException $e) {
    die("Error!: " . $e->getMessage());
}
?>