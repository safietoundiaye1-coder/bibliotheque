<?php
require_once '../config/Database.php';
require_once '../classes/Categorie.php';

$database = new Database();
$db = $database->getConnection();
$categorie = new Categorie($db);

$error = '';

if($_POST) {
    $categorie->libelle = $_POST['libelle'];
    
    if($categorie->creer()) {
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
    <title>Ajouter une catégorie</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>➕ Ajouter une catégorie</h1>
        
        <?php if($error): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Libellé :</label>
                <input type="text" name="libelle" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
                <a href="index.php" class="btn">❌ Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>