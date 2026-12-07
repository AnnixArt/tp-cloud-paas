<?php
// Connexion à la base de données via les variables d'environnement
$servername = getenv('DB_HOST');
$username   = getenv('DB_USER');
$password   = getenv('DB_PASSWORD');
$dbname     = getenv('DB_NAME');
$port       = getenv('DB_PORT');

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}

// Création de la table si elle n'existe pas (preuve d'exécution)
$sql_create = "CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL
)";
$conn->query($sql_create);

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $email = $_POST['email'];

    $sql = "INSERT INTO utilisateurs (nom, email) VALUES ('$nom', '$email')";
    if ($conn->query($sql) === TRUE) {
        $message = "Nouvel utilisateur ajouté avec succès !";
    } else {
        $message = "Erreur : " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>TP Cloud PaaS</title>
</head>
<body>
    <h2>Ajouter un utilisateur dans la base de données</h2>
    <p style="color: green;"><strong><?php echo $message; ?></strong></p>
    <form method="POST" action="">
        <label>Nom :</label><br>
        <input type="text" name="nom" required><br><br>
        <label>Email :</label><br>
        <input type="email" name="email" required><br><br>
        <input type="submit" value="Envoyer">
    </form>
</body>
</html>
