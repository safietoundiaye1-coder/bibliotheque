<?php
require_once '../config/Database.php';
require_once '../classes/Livre.php';

$database = new Database();
$db = $database->getConnection();
$livre = new Livre($db);

$stmt = $livre->lire();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Livres</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>📚 Gestion des Livres</h1>
        <div class="actions">
            <a href="create.php" class="btn btn-primary">➕ Ajouter un livre</a>
            <a href="../index.php" class="btn">🏠 Accueil</a>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Titre</th>
                    <th>ISBN</th>
                    <th>Année</th>
                    <th>Quantité</th>
                    <th>Auteur</th>
                    <th>Catégorie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['titre']) ?></td>
                    <td><?= htmlspecialchars($row['isbn']) ?></td>
                    <td><?= $row['annee'] ?></td>
                    <td><?= $row['quantite'] ?></td>
                    <td><?= htmlspecialchars($row['auteur_prenom'] . ' ' . $row['auteur_nom']) ?></td>
                    <td><?= htmlspecialchars($row['categorie_libelle']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn-edit">✏️ Modifier</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Supprimer ce livre ?')">🗑️ Supprimer</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>