<?php
require_once '../config/Database.php';
require_once '../classes/Livre.php';

$database = new Database();
$db = $database->getConnection();
$livre = new Livre($db);

if(isset($_GET['id'])) {
    $livre->id = $_GET['id'];
    if($livre->supprimer()) {
        header("Location: index.php?success=deleted");
    } else {
        header("Location: index.php?error=delete");
    }
} else {
    header("Location: index.php");
}
exit();
?>