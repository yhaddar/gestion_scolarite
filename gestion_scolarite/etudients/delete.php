<?php

require_once "../config/connexion.php";

$id = $_GET["id"];

$db = new Connexion();
$cnx = $db->connexion();

$etudient = $cnx->prepare("DELETE FROM etudient WHERE id = ?");
if($etudient->execute([$id])){
    header("Location: list.php");
}