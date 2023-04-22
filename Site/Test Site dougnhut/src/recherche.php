<?php
  include_once("ConnBD.php");
?>

<!DOCTYPE html>
<html>
<head>
	<title>Recherche</title>
</head>
<body>
	<h1>Recherche d'étudiants</h1>
	<form method="GET" action="recherche.php">
		<label for="search">Rechercher :</label>
		<input type="text" id="search" name="search">
		<input type="submit" value="Rechercher">
	</form>
	<div id="search-results">
		<!-- Les résultats de la recherche seront affichés ici -->
	</div>

    <?php
		$conn = new ConnBD(); // Création d'une nouvelle connexion mysqli

		// Récupération du terme de recherche soumis
		$searchTerm = $_GET['search'];

		// Requête SQL 
		$sql = "SELECT nom, prenom FROM etudiant WHERE prenom LIKE '$searchTerm%' OR nom LIKE '$searchTerm%' ORDER BY nom,prenom";

		$result = $conn->requeterMaBD($sql); // Exécution de la requête

		if ($result->num_rows > 0 and $result->num_rows < 60) { // Vérification qu'au moins une ligne de résultat a été retournée
			// Affichage des résultats sous forme de tableau HTML
			echo "<table><tr><th>Nom</th><th>Prénom</th></tr>";
			while($row = $result->fetch_assoc()) { // Boucle pour parcourir tous les résultats un par un
				echo "<tr><td>".$row["nom"]."</td><td>".$row["prenom"]."</td></tr>"; // Affichage des résultats dans une ligne de tableau HTML
			}
			echo "</table>"; // Fermeture du tableau HTML
		}elseif ($result->num_rows == 0) {
			echo "Aucun résultat trouvé.";
		}
	?>
</body>
</html>
