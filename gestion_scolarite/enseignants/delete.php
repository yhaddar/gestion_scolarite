<?php

require_once "../config/connexion.php";

$id = $_GET["id"];

$db = new Connexion();
$cnx = $db->connexion();

$prepare = $cnx->prepare("DELETE FROM enseignant WHERE id = ?");
if($prepare->execute([$id])){
    header("Location: list.php");
}