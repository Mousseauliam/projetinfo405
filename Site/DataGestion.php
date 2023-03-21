<?php

class DataGestion
{
    //attributs
    private int $nb_data;

    //Constructeur
    public function __construct(){
        $this->nb_data = 20;
    }

    //Méthodes
    public function toHTML(){
        echo "<p> Dans la classe [". get_class($this)."]: la variable nb_data vaut: <span class=\"data\">".$this->nb_data."</span> !! </p>";
    }



}



?>