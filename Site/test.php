<?php
  include_once("DataGestion.php");
  include_once("LienBD.php");
?>


<!DOCTYPE HTML>

<html>

    <head>
        <title>Web et PHP</title>
        <meta charset="UTF-8"> 
        <!-- <link rel="stylesheet" href="style.css" /> -->
    </head>


    <body>
        <h1>Une page web en PHP</h1>
        
        <h2> Exemple d'utilisation d'une classe écrite en PHP </h2>
        <?php
            $dg = new DataGestion();
            $dg->toHTML();
        ?>

        <h2> Lien avec la BD test </h2>
        <?php
            
            $connexionBD = new LienBD(); /* création d'une connexion avec la BD*/

            $sql = "SELECT Nom,Prenom FROM etudiant ORDER BY Nom,Prenom;"; /* Préparation d'une requète*/
            $resultat = $connexionBD->requeterMaBD($sql); /*lancement de la requête sur la BD et récupération du résultat*/

            /* affichage dans la page html des lignes contenus dans le résultat*/
            echo "<ul>";
            while ($row = $resultat->fetch_assoc()) {
                //var_dump($row);
                echo "<li> ". $row['Nom'] ." ". $row['Prenom']. "</li>";
            }
            echo "</ul>";
        ?>

    </body>

</html>