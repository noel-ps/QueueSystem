<?php
session_start();
date_default_timezone_set('Africa/Dar_es_Salaam');

class DB{
    private $server;
    private $user;
    private $password;
    private $database;

    public function conn(){
        $this->server = "localhost";
        $this->user = "root";
        $this->password = "";
        $this->database = "queuesystem";

        $conn = new mysqli($this->server,$this->user,$this->password,$this->database);
        return $conn;
    }

}

?>