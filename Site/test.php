<?php
  include_once("DataGestion.php");
  include_once("LienBD.php");
  include_once("FonctionPHP.php")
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
        <!-- <div class="search-box2">
            <input type="text" name="" class="search-txt2" placeholder="Tapez pour rechercher" id="search" onkeydown="searchFunction(event)" autofocus/>
            <a class="search-btn2" href="#">
              <i class="fa fa-search" aria-hidden="true"></i>
            </a>
          </div>
        </div> -->
            
        <div class="search-box2">
            <form method="GET" action="test.php">
            <input type="text" name="" class="search-txt2" placeholder="Tapez pour rechercher" />
                <input type="text" id="test" name="search" autofocus>
            </form>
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
            <div class="tableau" id="tableau">
                <?php
                    $rech = new FonctionPHP();
                    $searchTerm = $_GET['search'];
                    $res = $rech->RechercheNotes($searchTerm);
                ?>
            </div>
            <div class="infoeleve">
                <div class="search-box2">
                    <input type="text" name="" class="search-txt2" placeholder="Tapez pour rechercher" />
                    <a class="search-btn2" href="#">
                      <i class="fa fa-search" aria-hidden="true"></i>
                    </a>
                  </div>
            </div>
        </div>
        <div class="graphique">
            <button class="button button1">Rendus des activités </button>
            <button class="button button2">Note </button>
        </div>

    </div>
    </div>
</body>
