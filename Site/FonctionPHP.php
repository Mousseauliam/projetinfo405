<?php
<<<<<<< HEAD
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
=======
  include_once("DataGestion.php");
  include_once("LienBD.php");

function NomsPrenomsEtudiants() {
    $connexionBD = new LienBD();
    $sql = "SELECT Nom,Prenom FROM etudiant ORDER BY Nom,Prenom;"; 
    $resultat = $connexionBD->requeterMaBD($sql); 
    echo "<ul>";
            while ($row = $resultat->fetch_assoc()) {
                //var_dump($row);
                echo "<li> ". $row['Nom'] ." ". $row['Prenom']. "</li>";
            }
            echo "</ul>";
}

function EtudiantsAvecMoyenne() {
    $connexionBD = new LienBD();
    $sql = "SELECT Nom,Prenom,Moyenne FROM (SELECT CASE WHEN moyenne>=10 THEN Nom END as nom,CASE WHEN moyenne>=10 THEN Prenom END as prenom,CASE WHEN moyenne>=10 THEN moyenne END as Moyenne FROM etudiant as etu JOIN (SELECT Numero_etudiant, AVG(Note) as moyenne FROM liaisonEtuCC GROUP BY Numero_etudiant) as test WHERE etu.Numero_etudiant=test.Numero_etudiant) a WHERE nom IS NOT NULL ORDER BY nom,prenom;"; 
    $resultat = $connexionBD->requeterMaBD($sql); 
    echo "<ul>";
            while ($row = $resultat->fetch_assoc()) {
                //var_dump($row);
                echo "<li> ". $row['Nom'] ." ". $row['Prenom']." ". $row['Moyenne'] ."</li>";
            }
            echo "</ul>";
}

function RecherhceNotes($recherhce) {
    $connexionBD = new LienBD();
    $sql = "SELECT t1.nom, t1.prenom, AVG(t2.Note) as moyenne, MAX(CASE WHEN t2.idControle = 1 THEN t2.note END) AS note1, MAX(CASE WHEN t2.idControle = 2 THEN t2.note END) AS note2, MAX(CASE WHEN t2.idControle = 3 THEN t2.note END) AS note3 FROM (SELECT nom,prenom,Numero_etudiant FROM etudiant WHERE prenom LIKE '$recherhce%' OR nom LIKE '$recherhce%') t1 JOIN liaisonEtuCC t2 ON t1.Numero_etudiant = t2.Numero_etudiant GROUP BY t1.nom, t1.prenom;"; 
    $resultat = $connexionBD->requeterMaBD($sql); 
    if ($result->num_rows > 0 and $result->num_rows < 60) { // Vérification qu'au moins une ligne de résultat a été retournée
        // Affichage des résultats sous forme de tableau HTML
        echo "<table><tr><th>Nom</th><th>Prénom</th></tr>";
        while($row = $result->fetch_assoc()) { // Boucle pour parcourir tous les résultats un par un
            echo "<tr><td>".$row["nom"]."</td><td>".$row["prenom"]."</td><td>".$row["moyenne"]."</td><td>".$row["note1"]."</td><td>".$row["note2"]."</td><td>".$row["note3"]."</td></tr>"; // Affichage des résultats dans une ligne de tableau HTML
        }
        echo "</table>"; // Fermeture du tableau HTML
    }elseif ($result->num_rows == 0) {
        echo "Aucun résultat trouvé.";
    }
}

$connexionBD->close();
?>


SELECT nom, prenom, Note FROM (SELECT nom,prenom,Numero_etudiant FROM etudiant WHERE prenom LIKE "a%" OR nom LIKE "a%") as etu JOIN liaisonEtuCC as cc WHERE cc.Numero_etudiant=etu.Numero_etudiant AND cc.idControle=1 ORDER BY etu.nom,etu.prenom

SELECT t1.nom, t1.prenom, AVG(t2.Note) as moyenne, MAX(CASE WHEN t2.idControle = 1 THEN t2.note END) AS note1, MAX(CASE WHEN t2.idControle = 2 THEN t2.note END) AS note2, MAX(CASE WHEN t2.idControle = 3 THEN t2.note END) AS note3, COUNT(t3.Date_rendu) AS NbAct FROM (SELECT nom,prenom,Numero_etudiant FROM etudiant WHERE prenom LIKE "a%" OR nom LIKE "a%") t1 JOIN liaisonEtuCC t2 ON t1.Numero_etudiant = t2.Numero_etudiant JOIN liaison_etu_act t3 ON t2.Numero_etudiant = t3.Numero_etudiant GROUP BY t1.nom, t1.prenom







>>>>>>> 9119b606f5ee6a25994c454b9ee8f349f805d9ce
