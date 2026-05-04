<?php
class Livre {
    private $conn;
    private $table = "livres";
    public $id;
    public $titre;
    public $isbn;
    public $annee;
    public $quantite;
    public $auteur_id;
    public $categorie_id;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Lire tous les livres avec auteur et catégorie
    public function lire() {
        $query = "SELECT l.*, a.nom as auteur_nom, a.prenom as auteur_prenom, c.libelle as categorie_libelle 
                  FROM " . $this->table . " l
                  LEFT JOIN auteurs a ON l.auteur_id = a.id
                  LEFT JOIN categories c ON l.categorie_id = c.id
                  ORDER BY l.titre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Lire un livre
    public function lireUn() {
        $query = "SELECT l.*, a.nom as auteur_nom, a.prenom as auteur_prenom, c.libelle as categorie_libelle 
                  FROM " . $this->table . " l
                  LEFT JOIN auteurs a ON l.auteur_id = a.id
                  LEFT JOIN categories c ON l.categorie_id = c.id
                  WHERE l.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Créer un livre
    public function creer() {
        $query = "INSERT INTO " . $this->table . " 
                  SET titre=:titre, isbn=:isbn, annee=:annee, quantite=:quantite, 
                      auteur_id=:auteur_id, categorie_id=:categorie_id";
        $stmt = $this->conn->prepare($query);
        
        $this->titre = htmlspecialchars(strip_tags($this->titre));
        $this->isbn = htmlspecialchars(strip_tags($this->isbn));
        $this->annee = htmlspecialchars(strip_tags($this->annee));
        $this->quantite = htmlspecialchars(strip_tags($this->quantite));
        
        $stmt->bindParam(":titre", $this->titre);
        $stmt->bindParam(":isbn", $this->isbn);
        $stmt->bindParam(":annee", $this->annee);
        $stmt->bindParam(":quantite", $this->quantite);
        $stmt->bindParam(":auteur_id", $this->auteur_id);
        $stmt->bindParam(":categorie_id", $this->categorie_id);
        
        return $stmt->execute();
    }

    // Modifier un livre
    public function modifier() {
        $query = "UPDATE " . $this->table . " 
                  SET titre=:titre, isbn=:isbn, annee=:annee, quantite=:quantite, 
                      auteur_id=:auteur_id, categorie_id=:categorie_id 
                  WHERE id=:id";
        $stmt = $this->conn->prepare($query);
        
        $this->titre = htmlspecialchars(strip_tags($this->titre));
        $this->isbn = htmlspecialchars(strip_tags($this->isbn));
        $this->annee = htmlspecialchars(strip_tags($this->annee));
        $this->quantite = htmlspecialchars(strip_tags($this->quantite));
        
        $stmt->bindParam(":titre", $this->titre);
        $stmt->bindParam(":isbn", $this->isbn);
        $stmt->bindParam(":annee", $this->annee);
        $stmt->bindParam(":quantite", $this->quantite);
        $stmt->bindParam(":auteur_id", $this->auteur_id);
        $stmt->bindParam(":categorie_id", $this->categorie_id);
        $stmt->bindParam(":id", $this->id);
        
        return $stmt->execute();
    }

    // Supprimer un livre
    public function supprimer() {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(1, $this->id);
        return $stmt->execute();
    }
}
?>