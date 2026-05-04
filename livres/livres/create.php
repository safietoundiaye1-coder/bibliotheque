<?php
require_once '../config/Database.php';
require_once '../classes/Livre.php';
require_once '../classes/Auteur.php';
require_once '../classes/Categorie.php';

$database = new Database();
$db = $database->getConnection();

$livre = new Livre($db);
$auteur = new Auteur($db);
$categorie = new Categorie($db);

// Récupérer les listes pour les menus déroulants
$stmtAuteurs = $auteur->lire();
$stmtCategories = $categorie->lire();

$error = '';

if($_POST) {
    $livre->titre = $_POST['titre'];
    $livre->isbn = $_POST['isbn'];
    $livre->annee = $_POST['annee'];
    $livre->quantite = $_POST['quantite'];
    $livre->auteur_id = $_POST['auteur_id'];
    $livre->categorie_id = $_POST['categorie_id'];
    
    if($livre->creer()) {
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
    <title>Ajouter un livre</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>➕ Ajouter un livre</h1>
        
        <?php if($error): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Titre :</label>
                <input type="text" name="titre" required>
            </div>
            <div class="form-group">
                <label>ISBN :</label>
                <input type="text" name="isbn">
            </div>
            <div class="form-group">
                <label>Année :</label>
                <input type="number" name="annee">
            </div>
            <div class="form-group">
                <label>Quantité :</label>
                <input type="number" name="quantite" value="0">
            </div>
            <div class="form-group">
                <label>Auteur :</label>
                <select name="auteur_id" required>
                    <option value="">Sélectionner un auteur</option>
                    <?php while($row = $stmtAuteurs->fetch(PDO::FETCH_ASSOC)): ?>
                        <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['prenom'] . ' ' . $row['nom']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Catégorie :</label>
                <select name="categorie_id" required>
                    <option value="">Sélectionner une catégorie</option>
                    <?php while($row = $stmtCategories->fetch(PDO::FETCH_ASSOC)): ?>
                        <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['libelle']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">💾 Enregistrer</button>
                <a href="index.php" class="btn">❌ Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>