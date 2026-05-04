<?php
class Auteur {
    private $conn;
    private $table = "auteurs";
    public $id;
    public $nom;
    public $prenom;
    public $nationalite;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Lire tous les auteurs
    public function lire() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY nom, prenom";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Lire un auteur
    public function lireUn() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->nom = $row['nom'];
            $this->prenom = $row['prenom'];
            $this->nationalite = $row['nationalite'];
            return true;
        }
        return false;
    }

    // Créer un auteur
    public function creer() {
        $query = "INSERT INTO " . $this->table . " SET nom=:nom, prenom=:prenom, nationalite=:nationalite";
        $stmt = $this->conn->prepare($query);
        
        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->prenom = htmlspecialchars(strip_tags($this->prenom));
        $this->nationalite = htmlspecialchars(strip_tags($this->nationalite));
        
        $stmt->bindParam(":nom", $this->nom);
        $stmt->bindParam(":prenom", $this->prenom);
        $stmt->bindParam(":nationalite", $this->nationalite);
        
        return $stmt->execute();
    }

    // Modifier un auteur
    public function modifier() {
        $query = "UPDATE " . $this->table . " SET nom=:nom, prenom=:prenom, nationalite=:nationalite WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        
        $this->nom = htmlspecialchars(strip_tags($this->nom));
        $this->prenom = htmlspecialchars(strip_tags($this->prenom));
        $this->nationalite = htmlspecialchars(strip_tags($this->nationalite));
        
        $stmt->bindParam(":nom", $this->nom);
        $stmt->bindParam(":prenom", $this->prenom);
        $stmt->bindParam(":nationalite", $this->nationalite);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }

    // Supprimer un auteur
    public function supprimer() {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);
        
        return $stmt->execute();
    }
}
?>