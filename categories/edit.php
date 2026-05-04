<?php
require_once '../config/Database.php';
require_once '../classes/Categorie.php';

$database = new Database();
$db = $database->getConnection();
$categorie = new Categorie($db);

if($_POST) {
    $categorie->id = $_POST['id'];
    $categorie->libelle = $_POST['libelle'];
    
    if($categorie->modifier()) {
        header("Location: index.php?success=updated");
        exit();
    } else {
        $error = "Erreur lors de la modification";
    }
} else {
    $categorie->id = $_GET['id'];
    if(!$categorie->lireUn()) {
        header("Location: index.php?error=notfound");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier une catégorie</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>✏️ Modifier une catégorie</h1>
        
        <?php if(isset($error)): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="hidden" name="id" value="<?= $categorie->id ?>">
            <div class="form-group">
                <label>Libellé :</label>
                <input type="text" name="libelle" value="<?= htmlspecialchars($categorie->libelle) ?>" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
                <a href="index.php" class="btn">❌ Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>