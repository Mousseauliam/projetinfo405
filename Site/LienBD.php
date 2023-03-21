<?php

include_once ("../../include/mysql_tp-epua_inc.php");
/* 
Ce fichier permet de charger les variables suivantes (à utiliser ensuite avec le mot clé global dans les functions):
$mysql_user = "";
$mysql_passwd = "";
$mysql_host = ""; VAUT localhost
$mysql_port = ""; NON renseigner
$mysql_socket = "";
*/


/* class php dédiée à la connection à la base de données*/
class LienBD extends mysqli
{ 

	//paramètre de connexion sur la base de données Perso Lionel
	private string $dbhost = ""; //"p:" pour demander une connexion persistante
	private string $dbname = "";
	private string $dbuser = "";
	private string $dbpass = "";

 	// Constructor
	public function __construct ()
	{
        global $mysql_user;
        global $mysql_host;
        global $mysql_passwd;

        $this->dbhost = "p:tp-epua:3308";
        $this->dbname = $mysql_user;

        //printf("Info de connexion: host=%s, user=%s, pwd=%s, db=%s <br>\n", $this->dbhost, $mysql_user, $mysql_passwd, $this->dbname);
		parent::__construct($this->dbhost, $mysql_user, $mysql_passwd, $this->dbname);
		$this->set_charset('utf8mb4');
		//printf("Success... %s <br>\n", $this->host_info);
	}

    public function requeterMaBD ($requet)
    {
        $result = $this->query($requet);
        //var_dump($result);
        return($result);
    }
	
}

?>