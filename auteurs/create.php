<?php
require_once '../config/Database.php';
require_once '../classes/Auteur.php';

$database = new Database();
$db = $database->getConnection();
$auteur = new Auteur($db);

$message = '';
$error = '';

if($_POST) {
    $auteur->nom = $_POST['nom'];
    $auteur->prenom = $_POST['prenom'];
    $auteur->nationalite = $_POST['nationalite'];
    
    if($auteur->creer()) {
        header("Location: index.php?success=created");
        exit();
    } else {
        $error = "Erreur lors de la création";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un auteur</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>➕ Ajouter un auteur</h1>
        
        <?php if($error): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Nom :</label>
                <input type="text" name="nom" required>
            </div>
            <div class="form-group">
                <label>Prénom :</label>
                <input type="text" name="prenom" required>
            </div>
            <div class="form-group">
                <label>Nationalité :</label>
                <input type="text" name="nationalite">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
                <a href="index.php" class="btn">❌ Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>