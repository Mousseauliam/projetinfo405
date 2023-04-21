<?php
  include_once("LienBD.php");
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<title>Recherche en PHP</title>
</head>
<body>
	<!-- Crée une zone pour la recherche et afficher les résultats -->
	<div id="resultats">
		<input type="text" id="search" onkeydown="searchFunction(event)" autofocus>
	</div>
	
	<!-- Inclut la bibliothèque AJAX -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	<script>
		// Fonction qui est appelée lorsqu'une touche est pressée dans la zone de recherche
		function searchFunction(event) {
			if (event.keyCode === 13) { // Vérifie si la touche Entrée est pressée
				var searchTerm = document.getElementById("search").value; // Récupère le texte de la zone de recherche
				
				// Effectue une requête AJAX pour récupérer les résultats de la recherche en PHP
				$.ajax({
					url: "recherche.php", // Le fichier PHP qui effectue la recherche
					method: "POST", // La méthode HTTP utilisée pour la requête
					data: {searchTerm: searchTerm}, // Les données envoyées au serveur (le terme de recherche)
					success: function(resultat) { // La fonction appelée lorsque la requête est terminée avec succès
						if (resultat) { // Vérifie si le résultat de la recherche n'est pas vide
							document.getElementById("resultats").innerHTML = resultat; // Affiche les résultats dans la zone prévue
						}
					}
				});
			}
		}
	</script>

    <?php
		$conn = new LienBD(); // Création d'une nouvelle connexion mysqli

		// Récupération du terme de recherche soumis via la méthode POST
		if(isset($_POST['searchTerm'])) { // Vérification que la variable POST 'searchTerm' existe
			$searchTerm = $_POST['searchTerm']; // Assignation de la valeur de 'searchTerm' à la variable $searchTerm
		} else {
			$searchTerm = ''; 
		}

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
