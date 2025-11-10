<?php

class Connexion
{
    private $host = "mysql";
    private $user = "root";
    private $password = "3705";
    private $database = "gestion_scolarite";

    public function connexion()
    {
        try {
            return new PDO("mysql:host=$this->host;dbname=$this->database", $this->user, $this->password);
        }catch (PDOException $e){
            return $e->getMessage();
        }
    }
}