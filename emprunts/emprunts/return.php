<?php
require_once '../config/Database.php';
require_once '../classes/Emprunt.php';

$database = new Database();
$db = $database->getConnection();
$emprunt = new Emprunt($db);

if(isset($_GET['id'])) {
    if($emprunt->retourner($_GET['id'])) {
        header("Location: index.php?success=returned");
    } else {
        header("Location: index.php?error=return");
    }
} else {
    header("Location: index.php");
}
exit();
?>