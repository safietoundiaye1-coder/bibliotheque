<?php
class Categorie {
    private $conn;
    private $table = "categories";
    public $id;
    public $libelle;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function lire() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY libelle";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function lireUn() {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if($row) {
            $this->libelle = $row['libelle'];
            return true;
        }
        return false;
    }

    public function creer() {
        $query = "INSERT INTO " . $this->table . " SET libelle=:libelle";
        $stmt = $this->conn->prepare($query);
        $this->libelle = htmlspecialchars(strip_tags($this->libelle));
        $stmt->bindParam(":libelle", $this->libelle);
        return $stmt->execute();
    }

    public function modifier() {
        $query = "UPDATE " . $this->table . " SET libelle=:libelle WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        $this->libelle = htmlspecialchars(strip_tags($this->libelle));
        $stmt->bindParam(":libelle", $this->libelle);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }

    public function supprimer() {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);
        return $stmt->execute();
    }
}
?>