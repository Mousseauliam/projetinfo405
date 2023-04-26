<?php
  include_once("DataGestion.php");
  include_once("LienBD.php");

class FonctionPHP
{
    public function __construct ()
	{
    }
    
    function NomsPrenomsEtudiants() {
        $connexionBD = new LienBD();
        $sql = "SELECT Nom,Prenom FROM etudiant ORDER BY Nom,Prenom;"; 
        $result = $connexionBD->requeterMaBD($sql); 
        echo "<ul>";
                while ($row = $result->fetch_assoc()) {
                    //var_dump($row);
                    echo "<li> ". $row['Nom'] ." ". $row['Prenom']. "</li>";
                }
                echo "</ul>";
                $connexionBD->close();
    }

    function EtudiantsAvecMoyenne() {
        $connexionBD = new LienBD();
        $sql = "SELECT Nom,Prenom,Moyenne FROM (SELECT CASE WHEN moyenne>=10 THEN Nom END as nom,CASE WHEN moyenne>=10 THEN Prenom END as prenom,CASE WHEN moyenne>=10 THEN moyenne END as Moyenne FROM etudiant as etu JOIN (SELECT Numero_etudiant, AVG(Note) as moyenne FROM liaisonEtuCC GROUP BY Numero_etudiant) as test WHERE etu.Numero_etudiant=test.Numero_etudiant) a WHERE nom IS NOT NULL ORDER BY nom,prenom;"; 
        $result = $connexionBD->requeterMaBD($sql); 
        echo "<ul>";
                while ($row = $result->fetch_assoc()) {
                    //var_dump($row);
                    echo "<li> ". $row['Nom'] ." ". $row['Prenom']." ". $row['Moyenne'] ."</li>";
                }
                echo "</ul>";
                $connexionBD->close();
    }

    function TableauRecherche($recherhce) {
        $connexionBD = new LienBD();
        $sql = "SELECT t1.nom, t1.prenom, AVG(t2.Note) as moyenne, MAX(CASE WHEN t2.idControle = 1 THEN t2.note END) AS note1, MAX(CASE WHEN t2.idControle = 2 THEN t2.note END) AS note2, MAX(CASE WHEN t2.idControle = 3 THEN t2.note END) AS note3 FROM (SELECT nom,prenom,Numero_etudiant FROM etudiant WHERE prenom LIKE '$recherhce%' OR nom LIKE '$recherhce%') t1 JOIN liaisonEtuCC t2 ON t1.Numero_etudiant = t2.Numero_etudiant GROUP BY t1.nom, t1.prenom;"; 
        $result = $connexionBD->requeterMaBD($sql); 
        if ($result->num_rows > 0 and $result->num_rows < 60) { // Vérification qu'au moins une ligne de résultat a été retournée
            // Affichage des résultats sous forme de tableau HTML
            echo "<table><tr><th>Nom</th><th>Prénom</th><th>Moyenne</th><th>Note CC1</th><th>Note CC2</th><th>Note CC3</th></tr>";
            while($row = $result->fetch_assoc()) { // Boucle pour parcourir tous les résultats un par un
                echo "<tr><td>".$row["nom"]."</td><td>".$row["prenom"]."</td><td>".$row["moyenne"]."</td><td>".$row["note1"]."</td><td>".$row["note2"]."</td><td>".$row["note3"]."</td></tr>"; // Affichage des résultats dans une ligne de tableau HTML
            }
            echo "</table>"; // Fermeture du tableau HTML
        }elseif ($result->num_rows == 0) {
            echo "<p>Aucun résultat trouvé.</p>";
        }
    }
    
    function TableauTousEtudiants() {
        $connexionBD = new LienBD();
        $sql = "SELECT t1.nom, t1.prenom, AVG(t2.Note) as moyenne, MAX(CASE WHEN t2.idControle = 1 THEN t2.note END) AS note1, MAX(CASE WHEN t2.idControle = 2 THEN t2.note END) AS note2, MAX(CASE WHEN t2.idControle = 3 THEN t2.note END) AS note3 FROM (SELECT nom,prenom,Numero_etudiant FROM etudiant) t1 JOIN liaisonEtuCC t2 ON t1.Numero_etudiant = t2.Numero_etudiant GROUP BY t1.nom, t1.prenom;"; 
        $result = $connexionBD->requeterMaBD($sql); 
        if ($result->num_rows > 0 and $result->num_rows <= 60) { // Vérification qu'au moins une ligne de résultat a été retournée
            // Affichage des résultats sous forme de tableau HTML
            echo "<table><tr><th>Nom</th><th>Prénom</th><th>Moyenne</th><th>Note CC1</th><th>Note CC2</th><th>Note CC3</th></tr>";
            while($row = $result->fetch_assoc()) { // Boucle pour parcourir tous les résultats un par un
                echo "<tr><td>".$row["nom"]."</td><td>".$row["prenom"]."</td><td>".$row["moyenne"]."</td><td>".$row["note1"]."</td><td>".$row["note2"]."</td><td>".$row["note3"]."</td></tr>"; // Affichage des résultats dans une ligne de tableau HTML
            }
            echo "</table>"; // Fermeture du tableau HTML
        }elseif ($result->num_rows == 0) {
            echo "<p>Aucun résultat trouvé.</p>";
        }
    }
    
    function TableauFilliere($filliere) {
        $connexionBD = new LienBD();
        $sql = "SELECT t1.nom, t1.prenom, AVG(t2.Note) as moyenne, MAX(CASE WHEN t2.idControle = 1 THEN t2.note END) AS note1, MAX(CASE WHEN t2.idControle = 2 THEN t2.note END) AS note2, MAX(CASE WHEN t2.idControle = 3 THEN t2.note END) AS note3 FROM (SELECT nom,prenom,Numero_etudiant FROM etudiant WHERE Specialite='$filliere') t1 JOIN liaisonEtuCC t2 ON t1.Numero_etudiant = t2.Numero_etudiant GROUP BY t1.nom, t1.prenom;"; 
        $result = $connexionBD->requeterMaBD($sql); 
        if ($result->num_rows > 0) { // Vérification qu'au moins une ligne de résultat a été retournée
            // Affichage des résultats sous forme de tableau HTML
            echo "<table><tr><th>Nom</th><th>Prénom</th><th>Moyenne</th><th>Note CC1</th><th>Note CC2</th><th>Note CC3</th></tr>";
            while($row = $result->fetch_assoc()) { // Boucle pour parcourir tous les résultats un par un
                echo "<tr><td>".$row["nom"]."</td><td>".$row["prenom"]."</td><td>".$row["moyenne"]."</td><td>".$row["note1"]."</td><td>".$row["note2"]."</td><td>".$row["note3"]."</td></tr>"; // Affichage des résultats dans une ligne de tableau HTML
            }
            echo "</table>"; // Fermeture du tableau HTML
        }elseif ($result->num_rows == 0) {
            echo "<p>Aucun résultat trouvé.</p>";
        }
    }
    
    function TableauTP($TP) {
        $connexionBD = new LienBD();
        $sql = "SELECT t1.nom, t1.prenom, AVG(t2.Note) as moyenne, MAX(CASE WHEN t2.idControle = 1 THEN t2.note END) AS note1, MAX(CASE WHEN t2.idControle = 2 THEN t2.note END) AS note2, MAX(CASE WHEN t2.idControle = 3 THEN t2.note END) AS note3 FROM (SELECT nom,prenom,Numero_etudiant FROM etudiant WHERE Groupe_de_TP='$TP') t1 JOIN liaisonEtuCC t2 ON t1.Numero_etudiant = t2.Numero_etudiant GROUP BY t1.nom, t1.prenom;"; 
        $result = $connexionBD->requeterMaBD($sql); 
        if ($result->num_rows > 0 and $result->num_rows < 70) { // Vérification qu'au moins une ligne de résultat a été retournée
            // Affichage des résultats sous forme de tableau HTML
            echo "<table><tr><th>Nom</th><th>Prénom</th><th>Moyenne</th><th>Note CC1</th><th>Note CC2</th><th>Note CC3</th></tr>";
            while($row = $result->fetch_assoc()) { // Boucle pour parcourir tous les résultats un par un
                echo "<tr><td>".$row["nom"]."</td><td>".$row["prenom"]."</td><td>".$row["moyenne"]."</td><td>".$row["note1"]."</td><td>".$row["note2"]."</td><td>".$row["note3"]."</td></tr>"; // Affichage des résultats dans une ligne de tableau HTML
            }
            echo "</table>"; // Fermeture du tableau HTML
        }elseif ($result->num_rows == 0) {
            echo "<p>Aucun résultat trouvé.</p>";
        }
    }

    function TableauTD($TD) {
        $connexionBD = new LienBD();
        $sql = "SELECT t1.nom, t1.prenom, AVG(t2.Note) as moyenne, MAX(CASE WHEN t2.idControle = 1 THEN t2.note END) AS note1, MAX(CASE WHEN t2.idControle = 2 THEN t2.note END) AS note2, MAX(CASE WHEN t2.idControle = 3 THEN t2.note END) AS note3 FROM (SELECT nom,prenom,Numero_etudiant FROM etudiant WHERE Groupe_de_TD='$TD') t1 JOIN liaisonEtuCC t2 ON t1.Numero_etudiant = t2.Numero_etudiant GROUP BY t1.nom, t1.prenom;"; 
        $result = $connexionBD->requeterMaBD($sql); 
        if ($result->num_rows > 0 and $result->num_rows < 70) { // Vérification qu'au moins une ligne de résultat a été retournée
            // Affichage des résultats sous forme de tableau HTML
            echo "<table><tr><th>Nom</th><th>Prénom</th><th>Moyenne</th><th>Note CC1</th><th>Note CC2</th><th>Note CC3</th></tr>";
            while($row = $result->fetch_assoc()) { // Boucle pour parcourir tous les résultats un par un
                echo "<tr><td>".$row["nom"]."</td><td>".$row["prenom"]."</td><td>".$row["moyenne"]."</td><td>".$row["note1"]."</td><td>".$row["note2"]."</td><td>".$row["note3"]."</td></tr>"; // Affichage des résultats dans une ligne de tableau HTML
            }
            echo "</table>"; // Fermeture du tableau HTML
        }elseif ($result->num_rows == 0) {
            echo "<p>Aucun résultat trouvé.</p>";
        }
    }

    function TableauInfoEleve($recherche){
        $connexionBD = new LienBD();
        $sql = "SELECT * FROM etudiant WHERE prenom LIKE '$recherche%' OR nom LIKE '$recherche%' ORDER BY nom,prenom";
        
		$result = $connexionBD->requeterMaBD($sql); // Exécution de la requête
		if ($result->num_rows > 0 and $result->num_rows < 60) { // Vérification qu'au moins une ligne de résultat a été retournée
			// Affichage des résultats sous forme de tableau HTML
			echo "<table><tr><th>Nom</th><th>Prénom</th><th>Num etudiant</th><th>Genre</th><th>Groupe TD</th><th>Groupe TD</th><th>Adresse mail</th><th>Specialité</th></tr>";
			while($row = $result->fetch_assoc()) { // Boucle pour parcourir tous les résultats un par un
				echo "<tr><td>".$row["Nom"]."</td><td>".$row["Prenom"]."</td><td>".$row["Numero_etudiant"]."</td><td>".$row["Genre"]."</td><td>".$row["Groupe_de_TD"]."</td><td>".$row["Groupe_de_TP"]."</td><td>".$row["Adresse_de_courriel"]."</td><td>".$row["Specialite"]."</td></tr>"; // Affichage des résultats dans une ligne de tableau HTML
			 }
			echo "</table>"; // Fermeture du tableau HTML
		}elseif ($result->num_rows == 0) {
			echo "<p>Aucun résultat trouvé.</p>";
		}
    }

    function TableauInfoFilliere($filliere){
        $connexionBD = new LienBD();
        $sql = "SELECT * FROM etudiant WHERE Specialite='$filliere' ORDER BY nom,prenom";
		$result = $connexionBD->requeterMaBD($sql); // Exécution de la requête
		if ($result->num_rows > 0) { // Vérification qu'au moins une ligne de résultat a été retournée
			// Affichage des résultats sous forme de tableau HTML
			echo "<table><tr><th>Nom</th><th>Prénom</th><th>Num etudiant</th><th>Genre</th><th>Groupe TD</th><th>Groupe TD</th><th>Adresse mail</th><th>Specialité</th></tr>";
			while($row = $result->fetch_assoc()) { // Boucle pour parcourir tous les résultats un par un
				echo "<tr><td>".$row["Nom"]."</td><td>".$row["Prenom"]."</td><td>".$row["Numero_etudiant"]."</td><td>".$row["Genre"]."</td><td>".$row["Groupe_de_TD"]."</td><td>".$row["Groupe_de_TP"]."</td><td>".$row["Adresse_de_courriel"]."</td><td>".$row["Specialite"]."</td></tr>"; // Affichage des résultats dans une ligne de tableau HTML
			 }
			echo "</table>"; // Fermeture du tableau HTML
		}elseif ($result->num_rows == 0) {
			echo "<p>Aucun résultat trouvé.</p>";
		}
    }

    function TableauInfoTD($TD){
        $connexionBD = new LienBD();
        $sql = "SELECT * FROM etudiant WHERE Groupe_de_TD='$TD' ORDER BY nom,prenom";
		$result = $connexionBD->requeterMaBD($sql); // Exécution de la requête
		if ($result->num_rows > 0) { // Vérification qu'au moins une ligne de résultat a été retournée
			// Affichage des résultats sous forme de tableau HTML
			echo "<table><tr><th>Nom</th><th>Prénom</th><th>Num etudiant</th><th>Genre</th><th>Groupe TD</th><th>Groupe TD</th><th>Adresse mail</th><th>Specialité</th></tr>";
			while($row = $result->fetch_assoc()) { // Boucle pour parcourir tous les résultats un par un
				echo "<tr><td>".$row["Nom"]."</td><td>".$row["Prenom"]."</td><td>".$row["Numero_etudiant"]."</td><td>".$row["Genre"]."</td><td>".$row["Groupe_de_TD"]."</td><td>".$row["Groupe_de_TP"]."</td><td>".$row["Adresse_de_courriel"]."</td><td>".$row["Specialite"]."</td></tr>"; // Affichage des résultats dans une ligne de tableau HTML
			 }
			echo "</table>"; // Fermeture du tableau HTML
		}elseif ($result->num_rows == 0) {
			echo "<p>Aucun résultat trouvé.</p>";
		}
    }

    function TableauInfoTP($TP){
        $connexionBD = new LienBD();
        $sql = "SELECT * FROM etudiant WHERE Groupe_de_TP='$TP' ORDER BY nom,prenom";
		$result = $connexionBD->requeterMaBD($sql); // Exécution de la requête
		if ($result->num_rows > 0) { // Vérification qu'au moins une ligne de résultat a été retournée
			// Affichage des résultats sous forme de tableau HTML
			echo "<table><tr><th>Nom</th><th>Prénom</th><th>Num etudiant</th><th>Genre</th><th>Groupe TD</th><th>Groupe TD</th><th>Adresse mail</th><th>Specialité</th></tr>";
			while($row = $result->fetch_assoc()) { // Boucle pour parcourir tous les résultats un par un
				echo "<tr><td>".$row["Nom"]."</td><td>".$row["Prenom"]."</td><td>".$row["Numero_etudiant"]."</td><td>".$row["Genre"]."</td><td>".$row["Groupe_de_TD"]."</td><td>".$row["Groupe_de_TP"]."</td><td>".$row["Adresse_de_courriel"]."</td><td>".$row["Specialite"]."</td></tr>"; // Affichage des résultats dans une ligne de tableau HTML
			 }
			echo "</table>"; // Fermeture du tableau HTML
		}elseif ($result->num_rows == 0) {
			echo "<p>Aucun résultat trouvé.</p>";
		}
    }

    function TableauInfoTousEtudiants(){
        $connexionBD = new LienBD();
        $sql = "SELECT * FROM etudiant ORDER BY nom,prenom";
		$result = $connexionBD->requeterMaBD($sql); // Exécution de la requête
		if ($result->num_rows > 0) { // Vérification qu'au moins une ligne de résultat a été retournée
			// Affichage des résultats sous forme de tableau HTML
			echo "<table><tr><th>Nom</th><th>Prénom</th><th>Num etudiant</th><th>Genre</th><th>Groupe TD</th><th>Groupe TD</th><th>Adresse mail</th><th>Specialité</th></tr>";
			while($row = $result->fetch_assoc()) { // Boucle pour parcourir tous les résultats un par un
				echo "<tr><td>".$row["Nom"]."</td><td>".$row["Prenom"]."</td><td>".$row["Numero_etudiant"]."</td><td>".$row["Genre"]."</td><td>".$row["Groupe_de_TD"]."</td><td>".$row["Groupe_de_TP"]."</td><td>".$row["Adresse_de_courriel"]."</td><td>".$row["Specialite"]."</td></tr>"; // Affichage des résultats dans une ligne de tableau HTML
			 }
			echo "</table>"; // Fermeture du tableau HTML
		}elseif ($result->num_rows == 0) {
			echo "<p>Aucun résultat trouvé.</p>";
		}
    }
}







