<?php
class Product {
    private $conn;
    private $table_name = "produk";

    public $id;
    public $nama_produk;
    public $harga;
    public $stok;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET nama_produk=:nama_produk, harga=:harga, stok=:stok";
        $stmt = $this->conn->prepare($query);

        $this->nama_produk = htmlspecialchars(strip_tags($this->nama_produk));
        $this->harga = htmlspecialchars(strip_tags($this->harga));
        $this->stok = htmlspecialchars(strip_tags($this->stok));

        $stmt->bindParam(":nama_produk", $this->nama_produk);
        $stmt->bindParam(":harga", $this->harga);
        $stmt->bindParam(":stok", $this->stok);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET nama_produk = :nama_produk, harga = :harga, stok = :stok WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->nama_produk = htmlspecialchars(strip_tags($this->nama_produk));
        $this->harga = htmlspecialchars(strip_tags($this->harga));
        $this->stok = htmlspecialchars(strip_tags($this->stok));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(':nama_produk', $this->nama_produk);
        $stmt->bindParam(':harga', $this->harga);
        $stmt->bindParam(':stok', $this->stok);
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
