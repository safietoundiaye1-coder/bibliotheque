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

$stmtAuteurs = $auteur->lire();
$stmtCategories = $categorie->lire();

if($_POST) {
    $livre->id = $_POST['id'];
    $livre->titre = $_POST['titre'];
    $livre->isbn = $_POST['isbn'];
    $livre->annee = $_POST['annee'];
    $livre->quantite = $_POST['quantite'];
    $livre->auteur_id = $_POST['auteur_id'];
    $livre->categorie_id = $_POST['categorie_id'];
    
    if($livre->modifier()) {
        header("Location: index.php?success=updated");
        exit();
    } else {
        $error = "Erreur lors de la modification";
    }
} else {
    $livre->id = $_GET['id'];
    $livreData = $livre->lireUn();
    if(!$livreData) {
        header("Location: index.php?error=notfound");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un livre</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>✏️ Modifier un livre</h1>
        
        <?php if(isset($error)): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <input type="hidden" name="id" value="<?= $livreData['id'] ?>">
            <div class="form-group">
                <label>Titre :</label>
                <input type="text" name="titre" value="<?= htmlspecialchars($livreData['titre']) ?>" required>
            </div>
            <div class="form-group">
                <label>ISBN :</label>
                <input type="text" name="isbn" value="<?= htmlspecialchars($livreData['isbn']) ?>">
            </div>
            <div class="form-group">
                <label>Année :</label>
                <input type="number" name="annee" value="<?= $livreData['annee'] ?>">
            </div>
            <div class="form-group">
                <label>Quantité :</label>
                <input type="number" name="quantite" value="<?= $livreData['quantite'] ?>">
            </div>
            <div class="form-group">
                <label>Auteur :</label>
                <select name="auteur_id" required>
                    <option value="">Sélectionner un auteur</option>
                    <?php while($row = $stmtAuteurs->fetch(PDO::FETCH_ASSOC)): ?>
                        <option value="<?= $row['id'] ?>" <?= ($row['id'] == $livreData['auteur_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($row['prenom'] . ' ' . $row['nom']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Catégorie :</label>
                <select name="categorie_id" required>
                    <option value="">Sélectionner une catégorie</option>
                    <?php while($row = $stmtCategories->fetch(PDO::FETCH_ASSOC)): ?>
                        <option value="<?= $row['id'] ?>" <?= ($row['id'] == $livreData['categorie_id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($row['libelle']) ?>
                        </option>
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