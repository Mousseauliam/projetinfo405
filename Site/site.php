<?php
  include_once("LienBD.php");
?>
<!-- ficher pour l'html du site -->
<!DOCTYPE html>
<html lang="fr">
<head>
    <head>
        <meta charset ="UTF-8">
        <meta http-equiv = "X-UA-Compatible" content ="IE=edge">
        <meta name ="viewport" content = "width=device-with, initial-scale =1.0">
        <title> Site des eleves </title>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans&display=swap" rel="stylesheet"> <import de la police d ecriture>
        <link rel = "stylesheet" href ="style.css"   />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" /> <import du dessin de la loupe>
            <html lang ="fr">
</head>
<!-- ficher pour l'html du site -->

<body>
<?php
            
    $connexionBD = new LienBD(); /* création d'une connexion avec la BD*/
?>
    <div class="conteneur-flexible "> <!--detremine la place que va prendre la barre de recherche et le logo-->
        <div class="nuage"> <!--place du logo ne pas toucher pour le java script-->

        </div>
    
    <div class="barrederecherche">
        <button class="buttonn button3">IDU </button>
        <button class="buttonn button3">SNI </button>
        <button class="buttonn button3">tous les eleves </button>
        <button class="buttonn button3">G1 </button>
        <button class="buttonn button3">G2 </button>
        <button class="buttonn button3">E1 </button>
        <button class="buttonn button3">E2 </button>
        <div class="search-box2">
            <input type="text" name="" class="search-txt2" placeholder="Tapez pour rechercher" />
            <a class="search-btn2" href="#">
              <i class="fa fa-search" aria-hidden="true"></i>
            </a>
          </div>
        </div>
    </div>

    <div class="conteneur-flexible2"><!--determine la place que va prendre le reste des element de la page -->
        <div class="agendacalendrier">
            <div class="agenda">

            </div>




            <div class="calendrier">
            <h2 align="left"> 
                Avril 2023
            </h2>
             
            <table  align="left"
                cellspacing="21" cellpadding="21">
        
        
                <thead>
                    <tr>
                        <th>Dim</th>
                        <th>Lun</th>
                        <th>Mar</th>
                        <th>Mer</th>
                        <th>Jeu</th>
                        <th>Ven</th>
                        <th>Sam</th>
                    </tr>
                </thead>
          
                <tbody>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td>1</td>
                    </tr>
                    <tr></tr>
                    <tr>
                        <td>2</td>
                        <td>3</td>
                        <td>4</td>
                        <td>5</td>
                        <td>6</td>
                        <td>7</td>
                        <td>8</td>
                    </tr>
                    <tr>
                        <td>9</td>
                        <td>10</td>
                        <td>11</td>
                        <td>12</td>
                        <td>13</td>
                        <td>14</td>
                        <td>15</td>
                    </tr>
                    <tr>
                        <td>16</td>
                        <td>17</td>
                        <td>18</td>
                        <td>19</td>
                        <td>20</td>
                        <td>21</td>
                        <td>22</td>
                    </tr>
                    <tr>
                        <td>23</td>
                        <td>24</td>
                        <td>25</td>
                        <td>26</td>
                        <td>27</td>
                        <td>28</td>
                        <td>29</td>
                    </tr>
                    <tr>
                        <td>30</td>
                        <td>31</td>
                        
                    </tr>
                </tbody>
            </table>
        </div>
        





        </div>
        <div class="tableauinfo">
            <div class="tableau">
                <table>
                    <tr>
                        <th>Nom        </th>
                        <th>Prenom     </th>                    <th>moyenne      </th>
                        <th>CC1        </th>
                        <th>CC2        </th>
                        <th>CC3        </th>
                        <th>Nombre d'activiter rendu</th>

          
                    </tr>
                    <tr>
                        <td>chanudet       </td>
                        <td>charlotte  </td>                    <td>10      </td>
                        <td>10 </td>
                        <td>10 </td>
                        <td>10        </td>
                        <td>10</td>
          
                    </tr>

                    <!--<tr>Ann
                        <td></td>
                        <td>19</td>                    <td>63589</td>
                    </tr>
                    <tr>
                        <td>Susie</td>
                        <td>22</td>                    <td>58704</td>
                    </tr>-->
                  </table>
        
                    </table>
          

            </div>
            <div class="infoeleve" id="infoeleve">
                <div class="search-box2">
                    <input type="text" name="" class="search-txt2" id="search2" placeholder="Tapez pour rechercher" onkeydown="searchFunction(event)" />
                    <a class="search-btn2" href="#">
                      <i class="fa fa-search" aria-hidden="true"></i>
                    </a>
                </div>
                    <!-- Inclut la bibliothèque AJAX -->
	            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	            <script>
		        // Fonction qui est appelée lorsqu'une touche est pressée dans la zone de recherche
		        function searchFunction(event) {
			    if (event.keyCode === 13) { // Vérifie si la touche Entrée est pressée
				    var searchTerm = document.getElementById("search2").value; // Récupère le texte de la zone de recherche
				    // Effectue une requête AJAX pour récupérer les résultats de la recherche en PHP
				    $.ajax({
					    url: "site.php", // Le fichier PHP qui effectue la recherche
					    method: "POST", // La méthode HTTP utilisée pour la requête
					    data: {searchTerm: searchTerm}, // Les données envoyées au serveur (le terme de recherche)
					    success: function(resultat) { // La fonction appelée lorsque la requête est terminée avec succès
						    if (resultat) { // Vérifie si le résultat de la recherche n'est pas vide
							    document.getElementById("infoeleve").innerHTML = resultat; // Affiche les résultats dans la zone prévue
						    }
					    }
				    });
                    //alert("Jusqu'ici tout va bien");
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
		        $sql = "SELECT * FROM etudiant WHERE prenom LIKE '$searchTerm%' OR nom LIKE '$searchTerm%' ORDER BY nom,prenom";
                
		        $result = $conn->requeterMaBD($sql); // Exécution de la requête
                //var_dump($result);
		        if ($result->num_rows > 0 and $result->num_rows < 60) { // Vérification qu'au moins une ligne de résultat a été retournée
			        // Affichage des résultats sous forme de tableau HTML
			        echo "<table><tr><th>Nom</th><th>Prénom</th><th>Num etudiant</th><th>Genre</th><th>Groupe TD</th><th>Groupe TD</th><th>Adresse mail</th><th>Specialité</th></tr>";
			        while($row = $result->fetch_assoc()) { // Boucle pour parcourir tous les résultats un par un
				        echo "<tr><td>".$row["Nom"]."</td><td>".$row["Prenom"]."</td><td>".$row["Numero_etudiant"]."</td><td>".$row["Genre"]."</td><td>".$row["Groupe_de_TD"]."</td><td>".$row["Groupe_de_TP"]."</td><td>".$row["Adresse_de_courriel"]."</td><td>".$row["Specialite"]."</td></tr>"; // Affichage des résultats dans une ligne de tableau HTML
			        }
			        echo "</table>"; // Fermeture du tableau HTML
		        }elseif ($result->num_rows == 0) {
			        echo "Aucun résultat trouvé.";
		        }
	            ?>
            </div>
        </div>
        <div class="graphique">
            <button class="button button1">Rendus des activités </button>
            <button class="button button2">Note </button>
        </div>

    </div>
    </div>
</body>
