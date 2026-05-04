<?php
require_once '../config/Database.php';
require_once '../classes/Categorie.php';

$database = new Database();
$db = $database->getConnection();
$categorie = new Categorie($db);

if(isset($_GET['id'])) {
    $categorie->id = $_GET['id'];
    if($categorie->supprimer()) {
        header("Location: index.php?success=deleted");
    } else {
        header("Location: index.php?error=delete");
    }
} else {
    header("Location: index.php");
}
exit();
?>