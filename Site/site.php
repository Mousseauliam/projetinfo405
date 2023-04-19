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
<body>

    <div class="logo">
        
    </div>


    <div class="search-box2">
              <input type="text" name="" class="search-txt2" placeholder="Tapez pour rechercher" />
              <a class="search-btn2" href="#">
                <i class="fa fa-search" aria-hidden="true"></i>
              </a>
            </div>
                            <DEUXIEME barre recherche sous les filieres>

    <div class="search-box2">
      <input type="text" name="" class="search-txt2" placeholder="Rechercher un élève" />
      <a class="search-btn2" href="#">
        <i class="fa fa-search" aria-hidden="true"></i>
      </a>
    </div>
   

    <div class="logo">

      <boutons qui vont aller au dessus graphique >
        <button class="button button1">Rendus des activités </button>
        <button class="button button2">Notes</button>
        
    </div>


  
    <div class="colone1">
        
        <div class="rechercheTab">

          <insertion des menus deroulants>

          <nav>
            <ul>
              <li><a href="#">Tous les élèves</a></li>
              <li class="deroulant"><a href="#">Filières &ensp;</a>
                  <ul class="sous">
                    <li><a href="#">SNI</a></li>
                    <li><a href="#">IDU</a></li>
                  </ul>
                </li>
              <li class="deroulant"><a href="#">Groupes de TD &ensp;</a>
                <ul class="sous">
                  <li><a href="#"> SNI E</a></li>
                  <li><a href="#"> SNI D</a></li>
                  <li><a href="#"> IDU G</a></li>
                </ul>
              </li>
              <li class="deroulant"><a href="#">Groupes de TP &ensp;</a>
                <ul class="sous">
                  <li><a href="#"> SNI E1</a></li>
                  <li><a href="#"> SNI E2</a></li>
                  <li><a href="#"> SNI D1</a></li>
                  <li><a href="#"> SNI D2</a></li>
                  <li><a href="#"> IDU G1</a></li>
                  <li><a href="#"> IDU G2</a></li>
                </ul>
              </li>
            </ul>
          </nav>

          <insertion de la barre de reherche>

            <div class="search-box1">
              <input type="text" name="" class="search-txt1" placeholder="Rechercher" />
              <a class="search-btn1" href="#">
                <i class="fa fa-search" aria-hidden="true"></i>
              </a>
            </div>
          
        </div>


    </div>
    
    
    </div>
   <!-- zone de teste-->
  <div class="conteneur-flexible ligne dim">
    <div class="element-flexible">
        <div class="rechercheTab">

                <insertion des menus deroulants>
                <nav>
                  <ul>
                    <li><a href="#">Tous les élèves</a></li>
                   <li class="deroulant"><a href="#">Filières &ensp;</a>
                        <ul class="sous">
                          <li><a href="#">SNI</a></li>
                          <li><a href="#">IDU</a></li>
                        </ul>
                      </li>
                    <li class="deroulant"><a href="#">Groupes de TD &ensp;</a>
                      <ul class="sous">
                        <li><a href="#"> SNI E</a></li>
                        <li><a href="#"> SNI D</a></li>
                        <li><a href="#"> IDU G</a></li>
                      </ul>
                    </li>
                    <li class="deroulant"><a href="#">Groupes de TP &ensp;</a>
                      <ul class="sous">
                        <li><a href="#"> SNI E1</a></li>
                        <li><a href="#"> SNI E2</a></li>
                        <li><a href="#"> SNI D1</a></li>
                        <li><a href="#"> SNI D2</a></li>
                        <li><a href="#"> IDU G1</a></li>
                        <li><a href="#"> IDU G2</a></li>
                      </ul>
                    </li>
                  </ul>
                </nav>
      
                <insertion de la barre de reherche>
      
                  <div class="search-box1">
                    <input type="text" name="" class="search-txt1" placeholder="Rechercher un élève, un groupe..." />
                    <a class="search-btn1" href="#">
                      <i class="fa fa-search" aria-hidden="true"></i>
                    </a>
                  </div>
                
          </div>

           
    
        <div class="tableau">
            <table>
            <tr>
                <th>Nom de l'élève</th>
                <th>Age</th>                    <th>Num Etudiant</th>
  
            </tr>
            <tr>
                <td>Ann</td>
                <td>19</td>                    <td>63589</td>
            </tr>
            <tr>
                <td>Susie</td>
                <td>22</td>                    <td>58704</td>
            </tr>
          </table>
        <?php
            
         $connexionBD = new LienBD(); /* création d'une connexion avec la BD*/

         $sql = "SELECT Nom,Prenom FROM etudiant ORDER BY Nom,Prenom;"; /* Préparation d'une requète*/
         $resultat = $connexionBD->requeterMaBD($sql); /*lancement de la requête sur la BD et récupération du résultat*/
          echo"$resultat";
            /* affichage dans la page html des lignes contenus dans le résultat*/
         echo "<ul>";
         while ($row = $resultat->fetch_assoc()) {
            //var_dump($row);
            echo "<li> ". $row['nom'] ." ". $row['prenom']. "</li>";
          }
           echo "</ul>";
        ?>
            </table>
  
        </div>
        <div class="repertoireNote">

        </div>
    </div>
         
    <div class="element-flexible ef30">
        <div class="graphique">

        </div>
        <div class="legende">
            
        </div>

    </div>
    <div class="element-flexible">
        <div class="agenda">
            
        </div>
        <div class="calendrier">
            
        </div>
        <div class="resultateleve">
            
        </div>
    </div>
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
