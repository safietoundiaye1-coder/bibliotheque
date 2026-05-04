<?php
require_once '../config/Database.php';
require_once '../classes/Emprunt.php';

$database = new Database();
$db = $database->getConnection();
$emprunt = new Emprunt($db);

$stmt = $emprunt->lire();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Emprunts</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container">
        <h1>🔄 Gestion des Emprunts</h1>
        <div class="actions">
            <a href="create.php" class="btn btn-primary">➕ Nouvel emprunt</a>
            <a href="../index.php" class="btn">🏠 Accueil</a>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Livre</th>
                    <th>Emprunteur</th>
                    <th>Date emprunt</th>
                    <th>Retour prévu</th>
                    <th>Retour réel</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['livre_titre']) ?></td>
                    <td><?= htmlspecialchars($row['emprunteur']) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['date_emprunt'])) ?></td>
                    <td><?= date('d/m/Y', strtotime($row['date_retour_prevue'])) ?></td>
                    <td><?= $row['date_retour_reelle'] ? date('d/m/Y', strtotime($row['date_retour_reelle'])) : '-' ?></td>
                    <td>
                        <?php if($row['statut'] == 'en_cours'): ?>
                            <span class="badge en-cours">En cours</span>
                        <?php else: ?>
                            <span class="badge retourne">Retourné</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($row['statut'] == 'en_cours'): ?>
                            <a href="return.php?id=<?= $row['id'] ?>" class="btn-edit" onclick="return confirm('Retourner ce livre ?')">📖 Retour</a>
                        <?php endif; ?>
                        <a href="delete.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Supprimer cet emprunt ?')">🗑️</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>