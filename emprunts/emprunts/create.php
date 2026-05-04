<?php
require_once '../config/Database.php';
require_once '../classes/Emprunt.php';
require_once '../classes/Livre.php';

$database = new Database();
$db = $database->getConnection();

$emprunt = new Emprunt($db);
$livre = new Livre($db);

// Récupérer uniquement les livres disponibles
$stmtLivres = $livre->lire();

$error = '';

if($_POST) {
    $emprunt->livre_id = $_POST['livre_id'];
    $emprunt->emprunteur = $_POST['emprunteur'];
    $emprunt->date_emprunt = $_POST['date_emprunt'];
    $emprunt->date_retour_prevue = $_POST['date_retour_prevue'];
    
    if($emprunt->creer()) {
        header("Location: index.php?success=created");
        exit();
    } else {
        $error = "Erreur : Livre non disponible ou problème lors de l'emprunt";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvel emprunt</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>➕ Nouvel emprunt</h1>
        
        <?php if($error): ?>
            <div class="alert error"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Livre :</label>
                <select name="livre_id" required>
                    <option value="">Sélectionner un livre</option>
                    <?php while($row = $stmtLivres->fetch(PDO::FETCH_ASSOC)): ?>
                        <?php if($row['quantite'] > 0): ?>
                            <option value="<?= $row['id'] ?>">
                                <?= htmlspecialchars($row['titre']) ?> (Stock: <?= $row['quantite'] ?>)
                            </option>
                        <?php endif; ?>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Emprunteur :</label>
                <input type="text" name="emprunteur" required>
            </div>
            <div class="form-group">
                <label>Date d'emprunt :</label>
                <input type="date" name="date_emprunt" value="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="form-group">
                <label>Date de retour prévue :</label>
                <input type="date" name="date_retour_prevue" value="<?= date('Y-m-d', strtotime('+15 days')) ?>" required>
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary">💾 Enregistrer l'emprunt</button>
                <a href="index.php" class="btn">❌ Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>
