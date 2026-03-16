<?php
// Informations de connexion à la base de données (à remplacer par les vôtres)
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "IAI_base";

// Récupération des données du formulaire
$matricule = $_POST['matricules'];
$password = $_POST['password'];

// Connexion à la base de données
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Préparation de la requête SQL pour vérifier les informations
$sql = "SELECT * FROM etudiants WHERE matricules = '$matricule' AND password = '$password' AND statut = 0
        UNION ALL
        SELECT * FROM enseignants WHERE matricules = '$matricule' AND password = '$password' AND statut = 1";

$result = $conn->query($sql);

// Vérification si un utilisateur a été trouvé
if ($result->num_rows > 0) {
    // L'utilisateur est authentifié
    echo "Connexion réussie !";
    // Vous pouvez ici rediriger l'utilisateur vers une autre page
    header("Location: ../index.php");
} else {
    // L'utilisateur n'est pas autorisé
    echo "Nom d'utilisateur ou mot de passe incorrect.";
}

$conn->close();
?>
