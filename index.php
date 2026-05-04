<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bibliothèque - Accueil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <h1>📚 Gestion de Bibliothèque</h1>
        
        <div class="nav-cards">
            <a href="auteurs/index.php" class="card">
                <div class="card-icon">📖</div>
                <h3>Auteurs</h3>
                <p>Gérer les auteurs de la bibliothèque</p>
            </a>
            
            <a href="categories/index.php" class="card">
                <div class="card-icon">🏷️</div>
                <h3>Catégories</h3>
                <p>Gérer les catégories de livres</p>
            </a>
            
            <a href="livres/index.php" class="card">
                <div class="card-icon">📚</div>
                <h3>Livres</h3>
                <p>Gérer le catalogue des livres</p>
            </a>
            
            <a href="emprunts/index.php" class="card">
                <div class="card-icon">🔄</div>
                <h3>Emprunts</h3>
                <p>Gérer les emprunts et retours</p>
            </a>
        </div>
        
        <footer>
            <p>Application développée avec PHP POO et PDO</p>
        </footer>
    </div>
</body>
</html>