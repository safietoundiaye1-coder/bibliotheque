<?php
require_once '../config/Database.php';
require_once '../classes/Auteur.php';

$database = new Database();
$db = $database->getConnection();
$auteur = new Auteur($db);

if(isset($_GET['id'])) {
    $auteur->id = $_GET['id'];
    if($auteur->supprimer()) {
        header("Location: index.php?success=deleted");
    } else {
        header("Location: index.php?error=delete");
    }
} else {
    header("Location: index.php");
}
exit();
?>