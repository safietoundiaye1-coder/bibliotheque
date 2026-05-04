<?php
class Emprunt {
    private $conn;
    private $table = "emprunts";
    public $id;
    public $livre_id;
    public $emprunteur;
    public $date_emprunt;
    public $date_retour_prevue;
    public $date_retour_reelle;
    public $statut;

    public function __construct($db) {
        $this->conn = $db;
        $this->creerTable();
    }

    // Créer la table des emprunts si elle n'existe pas
    private function creerTable() {
        $query = "CREATE TABLE IF NOT EXISTS " . $this->table . " (
            id INT AUTO_INCREMENT PRIMARY KEY,
            livre_id INT NOT NULL,
            emprunteur VARCHAR(100) NOT NULL,
            date_emprunt DATE NOT NULL,
            date_retour_prevue DATE NOT NULL,
            date_retour_reelle DATE,
            statut ENUM('en_cours', 'retourne') DEFAULT 'en_cours'
        )";
        $this->conn->exec($query);
    }

    // Lire tous les emprunts
    public function lire() {
        $query = "SELECT e.*, l.titre as livre_titre 
                  FROM " . $this->table . " e
                  LEFT JOIN livres l ON e.livre_id = l.id
                  ORDER BY e.date_emprunt DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Créer un emprunt
    public function creer() {
        // Vérifier si le livre est disponible
        if(!$this->estDisponible($this->livre_id)) {
            return false;
        }
        
        $query = "INSERT INTO " . $this->table . " 
                  SET livre_id=:livre_id, emprunteur=:emprunteur, 
                      date_emprunt=:date_emprunt, date_retour_prevue=:date_retour_prevue, 
                      statut='en_cours'";
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":livre_id", $this->livre_id);
        $stmt->bindParam(":emprunteur", $this->emprunteur);
        $stmt->bindParam(":date_emprunt", $this->date_emprunt);
        $stmt->bindParam(":date_retour_prevue", $this->date_retour_prevue);
        
        if($stmt->execute()) {
            // Diminuer la quantité du livre
            $this->mettreAJourQuantite($this->livre_id, -1);
            return true;
        }
        return false;
    }

    // Retourner un livre
    public function retourner($id) {
        $query = "UPDATE " . $this->table . " 
                  SET date_retour_reelle = CURDATE(), statut = 'retourne' 
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        
        if($stmt->execute()) {
            // Récupérer l'ID du livre
            $queryLivre = "SELECT livre_id FROM " . $this->table . " WHERE id = :id";
            $stmtLivre = $this->conn->prepare($queryLivre);
            $stmtLivre->bindParam(":id", $id);
            $stmtLivre->execute();
            $row = $stmtLivre->fetch(PDO::FETCH_ASSOC);
            // Augmenter la quantité du livre
            $this->mettreAJourQuantite($row['livre_id'], 1);
            return true;
        }
        return false;
    }

    // Vérifier la disponibilité d'un livre
    private function estDisponible($livre_id) {
        $query = "SELECT quantite FROM livres WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $livre_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['quantite'] > 0;
    }

    // Mettre à jour la quantité d'un livre
    private function mettreAJourQuantite($livre_id, $quantite) {
        $query = "UPDATE livres SET quantite = quantite + :quantite WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":quantite", $quantite);
        $stmt->bindParam(":id", $livre_id);
        $stmt->execute();
    }

    // Supprimer un emprunt
    public function supprimer($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $id);
        return $stmt->execute();
    }
}
?>