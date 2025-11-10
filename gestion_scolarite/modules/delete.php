<?php

require_once "../config/connexion.php";

$id = $_GET["id"];

$db = new Connexion();
$cnx = $db->connexion();

$etudient = $cnx->prepare("DELETE FROM etudient WHERE id_module = ?");
$etudient->execute([$id]);
$prepare = $cnx->prepare("DELETE FROM module WHERE id = ?");
if($prepare->execute([$id])){
    header("Location: list.php");
}