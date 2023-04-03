<?php
  include_once("DataGestion.php");
  include_once("LienBD.php");
?>


<!DOCTYPE HTML>

<html>

    <head>
        <title>Web et PHP</title>
        <meta charset="UTF-8"> 
        <link rel="stylesheet" href="style.css" />
    </head>


    <body>
        <h1>Une page web en PHP</h1>
        
        <h2> Exemple d'utilisation d'une classe écrite en PHP </h2>
        <?php
            $dg = new DataGestion();
            $dg->toHTML();
        ?>
        <div class="search-box2">
            <input type="text" id="test" name="" class="search-txt2" placeholder="Tapez pour rechercher" onkeydown="searchFunction(event)" />
            <a class="search-btn2" href="#">
                <i class="fa fa-search" aria-hidden="true"></i>
            </a>
        </div>

        <h2> Lien avec la BD test </h2>
        <?php
            
            $connexionBD = new LienBD(); /* création d'une connexion avec la BD*/

            $sql = "SELECT Nom,Prenom FROM etudiant where Nom=searchTerm  OR Prenom =searchTerm  ;"; /* Préparation d'une requète*/
            $resultat = $connexionBD->requeterMaBD($sql); /*lancement de la requête sur la BD et récupération du résultat*/

            /* affichage dans la page html des lignes contenus dans le résultat*/
            echo "<ul>";
            while ($row = $resultat->fetch_assoc()) {
                //var_dump($row);
                echo "<li> ". $row['Nom'] ." ". $row['Prenom']. "</li>";
            }
            echo "</ul>";
        ?>
        <script>
        function searchFunction(event) {
            if (event.keyCode === 13) { // Vérifie si la touche Entrée est pressée
            var searchTerm = document.getElementById("test").value;
            alert("Vous avez recherché : " + searchTerm);
            event.preventDefault(); // Empêche la soumission du formulaire
            }
        }
        </script>

    </body>

</html>