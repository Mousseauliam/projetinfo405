<?php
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
        <title> Néphos </title>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans&display=swap" rel="stylesheet"> <import de la police d ecriture>
        <link rel = "stylesheet" href ="style.css"   />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" /> <import du dessin de la loupe>
           
        <html lang ="fr">
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<!-- ficher pour l'html du site -->

<body>
    <div class="conteneur-flexible "> <!--detremine la place que va prendre la barre de recherche et le logo-->
        
            <img class ="nuage" src="images/logoSite.jpg"/>  <!--place du logo ne pas toucher pour le java script--> 
    
    <div class="barrederecherche">
        <div>
            <form action="site.php" method="POST">
                <button type="submit" name="action" value="Tous" class="buttonn button5">Tous les élèves </button> 
                <button type="submit" name="action" value="SNI" class="buttonn button3">SNI </button>
                <button type="submit" name="action" value="E" class="buttonn button3">E </button>
                <button type="submit" name="action" value="E1" class="buttonn button3">E1 </button>
                <button type="submit" name="action" value="E2" class="buttonn button3">E2 </button>
                <button type="submit" name="action" value="D" class="buttonn button3">D </button>
                <button type="submit" name="action" value="D1" class="buttonn button3">D1 </button>
                <button type="submit" name="action" value="D2" class="buttonn button3">D2 </button>
                </form>
        </div>
        
         <form action="site.php" method="POST">
            <button type="submit" name="action" value="IDU" class="buttonn button4">IDU </button>
            <button type="submit" name="action" value="G" class="buttonn button4">G </button>
            <button type="submit" name="action" value="G1" class="buttonn button4">G1 </button>
            <button type="submit" name="action" value="G2" class="buttonn button4">G2 </button>
         </form>
        <div >
            <form method="GET" action="site.php">
                <input class="buttonn search-box3 " type="text" id="search3" name="search" onkeydown="searchFunction(event, 'search3')" placeholder="Rechercher un élève...">
            </form>
            
        </div>
         
    </div>

    <div class="conteneur-flexible2"><!--determine la place que va prendre le reste des element de la page -->
        <div class="agendacalendrier">
            <div class="agenda">
            <h2 align="left"> Agenda </h2>
            <h1 align="left">- Aucun devoir enregistré </h1>
            <form action="pageerr.html"> 
            <button type="submit" name="action" value="G2" class="buttonn button6">Ajouter une activité</button>
            </form>
 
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
                <h2 align= "left"> Tableau de notes </h2>
                <?php
                    $rech = new FonctionPHP();
                    if (isset($_GET['search'])) {
                        $searchTerm = $_GET['search'];
                    }else{
                        $searchTerm = "";
                    }
                    $res = $rech->TableauRecherche($searchTerm);
                
                    if (isset($_POST['action'])) {
                        $valeurBouton = $_POST['action'];
                        if ($valeurBouton == 'SNI' || $valeurBouton == 'IDU') {
                            $res = $rech->TableauFilliere($valeurBouton);
                        } elseif ($valeurBouton == 'E' || $valeurBouton == 'D' || $valeurBouton == 'G') {
                            $res = $rech->TableauTD($valeurBouton);
                        } elseif ($valeurBouton == 'E1' || $valeurBouton == 'E2' || $valeurBouton == 'D1' || $valeurBouton == 'D2' || $valeurBouton == 'G1' || $valeurBouton == 'G2') {
                            $res = $rech->TableauTP($valeurBouton);
                        } elseif ($valeurBouton == 'Tous') {
                            $res = $rech->TableauTousEtudiants($valeurBouton);
                        }
                    }
                ?>
            </div>
            <div class="infoeleve" id="infoeleve">
            <h2 align="left"> Informations des éleves</h2>
                <?php
                    $rech = new FonctionPHP();
                    if (isset($_GET['search'])) {
                        $searchTerm = $_GET['search'];
                    }else{
                        $searchTerm = "";
                    }
                    $res = $rech->TableauInfoEleve($searchTerm);

                    if (isset($_POST['action'])) {
                        $valeurBouton = $_POST['action'];
                        if ($valeurBouton == 'SNI' || $valeurBouton == 'IDU') {
                            $res = $rech->TableauInfoFilliere($valeurBouton);
                        } elseif ($valeurBouton == 'E' || $valeurBouton == 'D' || $valeurBouton == 'G') {
                            $res = $rech->TableauInfoTD($valeurBouton);
                        } elseif ($valeurBouton == 'E1' || $valeurBouton == 'E2' || $valeurBouton == 'D1' || $valeurBouton == 'D2' || $valeurBouton == 'G1' || $valeurBouton == 'G2') {
                            $res = $rech->TableauInfoTP($valeurBouton);
                        } elseif ($valeurBouton == 'Tous') {
                            $res = $rech->TableauInfoTousEtudiants();
                        }
                    }
                ?>
            </div>
        </div>


        <div class="graphique">
        <div class="posgraphique">
            <canvas id="myChart" width="350" height="350" style="margin-left:20%" ></canvas>
            <button class="button button1" onclick="Act()">Rendues des activités </button>
            <button class="button button1" onclick="Note()">Notes </button>
            
            <script>
                var data = {
                    labels: ["Note(s) au dessus de la moyenne", "Note(s) en dessous de la moyenne", "Note(s) non rendue(s)"],
                    datasets: [{
                        label: "Graph",
                        data: [1, 1, 3  ],
                        backgroundColor: [
                            "rgb( 119, 32, 166 )",
                            "rgb(176, 91, 235)",
                            "rgb(204,102,255 )"
                        ],
                        hoverOffset: 4
                    }]
                };

                var options = {
                    cutoutPercentage: 50,
	                responsive: false
                };

                var ctx = document.getElementById("myChart").getContext("2d");
                var myDoughnutChart = new Chart(ctx, {
                    type: 'doughnut',
                    data: data,
                    options: options
                });


                function Note() {
                    <?php
		                $conn = new LienBD();
                        $sql = "SELECT
                        COUNT(CASE WHEN Note >= 10 THEN 1 END) AS sup,
                        COUNT(CASE WHEN Note < 10 AND note IS NOT NULL THEN 1 END) AS inf,
                        COUNT(CASE WHEN Note IS NULL THEN 1 END) AS nul
                      FROM
                        liaisonEtuCC;";
		                $result = $conn->requeterMaBD($sql);
                        if ($result->num_rows > 0 and $result->num_rows < 60) { 
                            while($row = $result->fetch_assoc()) {
                                $sup = $row['sup'];
                                $inf = $row['inf'];
                                $nul = $row['nul'];
                            }
                            echo"myDoughnutChart.data.datasets[0].data = [$sup,$inf,$nul];";
                        echo"myDoughnutChart.data.labels = ['Note(s) au dessus de la moyenne', 'Note(s) en dessous de la moyenne', 'Note(s) non rendue(s)'];";
                        echo"myDoughnutChart.update();";
                        }elseif ($result->num_rows == 0) {
                            echo "Aucun résultat trouvé.";
                        }
                    ?>
                }
                
                function Act() {
                    <?php
		                $conn = new LienBD();
                        $sql = "SELECT 
                        COUNT(CASE WHEN liai.Date_rendu<seq.Date_limite AND liai.Date_rendu != 0000-00-00 THEN 1 END) as ok,
                        COUNT(CASE WHEN liai.Date_rendu>seq.Date_limite THEN 1 END) as retard, 
                        COUNT(CASE WHEN liai.Date_rendu = 0000-00-00 THEN 1 END) as nul 
                        FROM liaison_etu_act liai JOIN activite act ON liai.idActivite=act.idActivite JOIN sequence seq ON act.Numero_sequence=seq.Numero_sequence";
		                $result = $conn->requeterMaBD($sql);
                        if ($result->num_rows > 0 and $result->num_rows < 60) { 
                            while($row = $result->fetch_assoc()) {
                                $ok = $row['ok'];
                                $ret = $row['retard'];
                                $nul = $row['nul'];
                            }
                        echo"myDoughnutChart.data.datasets[0].data = [$ok,$ret,$nul];";
                        echo"myDoughnutChart.data.labels = ['Activité(s) rendue(s) à temps', 'Activité(s) en retard', 'Activité(s) non rendue(s)'];";
                        echo"myDoughnutChart.update();";
                        }elseif ($result->num_rows == 0) {
                            echo "Aucun résultat trouvé.";
                        }
                    ?>
                
                }

                this.Note();
            </script>
        </div>
        </div>

        </div>
    </div>

    <script>
    function searchFunction(event, searchId) {
        if (event.keyCode === 13) {
            var searchTerm = document.getElementById(searchId).value;
            var xhttp = new XMLHttpRequest();
            xhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById('result' + searchId.slice(-1)).innerHTML = this.responseText;
                }
            };
            xhttp.open("GET", "search.php?search=" + searchTerm, true);
            xhttp.send();
        }
    }
    </script>
</body>