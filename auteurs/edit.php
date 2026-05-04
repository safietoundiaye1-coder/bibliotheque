<?php
require_once '../config/Database.php';
require_once '../classes/Auteur.php';

$database = new Database();
$db = $database->getConnection();
$auteur = new Auteur($db);

if($_POST) {
    $auteur->id = $_POST['id'];
    $auteur->nom = $_POST['nom'];
    $auteur->prenom = $_POST['prenom'];
    $auteur->nationalite = $_POST['nationalite'];
    
    if($auteur->modifier()) {
        header("Location: index.php?success=updated");
        exit();
    } else {
        $error = "Erreur lors de la modification";
    }
} else {
    $auteur->id = $_GET['id'];
    if(!$auteur->lireUn()) {
        header("Location: index.php?error=notfound");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un auteur</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>✏️ Modifier un auteur</h1>
        
        <?php if(isset($error)): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="hidden" name="id" value="<?= $auteur->id ?>">
            <div class="form-group">
                <label>Nom :</label>
                <input type="text" name="nom" value="<?= htmlspecialchars($auteur->nom) ?>" required>
            </div>
            <div class="form-group">
                <label>Prénom :</label>
                <input type="text" name="prenom" value="<?= htmlspecialchars($auteur->prenom) ?>" required>
            </div>
            <div class="form-group">
                <label>Nationalité :</label>
                <input type="text" name="nationalite" value="<?= htmlspecialchars($auteur->nationalite) ?>">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
                <a href="index.php" class="btn">❌ Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>