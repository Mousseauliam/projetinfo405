<?php
// Paramètres de connexion à la base de données
$host = "localhost"; // Nom d'hôte ou adresse IP du serveur MySQL
$user = "utilisateur"; // Nom d'utilisateur pour se connecter à MySQL
$password = "motdepasse"; // Mot de passe pour se connecter à MySQL
$database = "basededonnees"; // Nom de la base de données

// Connexion à la base de données
$conn = new mysqli($host, $user, $password, $database);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Échec de la connexion à la base de données : " . $conn->connect_error);
}

// Fonction pour récupérer les noms et prénoms des étudiants depuis la table "Etu"
function recupererNomsPrenomsEtudiants() {
    global $conn; // Utilisation de la connexion globale à la base de données

    // Exécution de la requête SQL pour récupérer les noms et prénoms des étudiants
    $result = $conn->query("SELECT nom, prenom FROM Etu");

    // Vérification du résultat de la requête
    if ($result->num_rows > 0) {
        $etudiants = array();
        while ($row = $result->fetch_assoc()) {
            $etudiants[] = $row;
        }
        return $etudiants;
    } else {
        return array();
    }
}

// Fonction pour récupérer les numéros d'étudiant depuis la table "Etu"
function recupererNumerosEtudiants() {
    global $conn; // Utilisation de la connexion globale à la base de données

    // Exécution de la requête SQL pour récupérer les numéros d'étudiant
    $result = $conn->query("SELECT numero_etudiant FROM Etu");

    // Vérification du résultat de la requête
    if ($result->num_rows > 0) {
        $numerosEtudiants = array();
        while ($row = $result->fetch_assoc()) {
            $numerosEtudiants[] = $row['numero_etudiant'];
        }
        return $numerosEtudiants;
    } else {
        return array();
    }
}

// Utilisation des fonctions pour récupérer les noms, prénoms et numéros d'étudiant
$nomsPrenomsEtudiants = recupererNomsPrenomsEtudiants();
$numerosEtudiants = recupererNumerosEtudiants();

// Affichage des résultats
echo "Noms et prénoms des étudiants :<br>";
foreach ($nomsPrenomsEtudiants as $etudiant) {
    echo "Nom : " . $etudiant['nom'] . ", Prénom : " . $etudiant['prenom'] . "<br>";
}

echo "<br>Numéros d'étudiant :<br>";
foreach ($numerosEtudiants as $numeroEtudiant) {
    echo "Numéro d'étudiant : " . $numeroEtudiant . "<br>";
}

// Fermeture de la connexion à la base de données
$conn->close();
?>
