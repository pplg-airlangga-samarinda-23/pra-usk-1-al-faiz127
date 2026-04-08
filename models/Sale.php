<?php
class Sale {
    private $conn;
    private $table_penjualan = "penjualan";
    private $table_detail = "detail_penjualan";
    private $table_produk = "produk";

    public $user_id;
    public $total_harga;
    public $items; // Array of items [{produk_id, jumlah, subtotal}]

    public function __construct($db) {
        $this->conn = $db;
    }

    public function checkout() {
        try {
            $this->conn->beginTransaction();

            // Insert Penjualan
            $query = "INSERT INTO " . $this->table_penjualan . " (tanggal_penjualan, total_harga, user_id) VALUES (CURDATE(), :total_harga, :user_id)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":total_harga", $this->total_harga);
            $stmt->bindParam(":user_id", $this->user_id);
            $stmt->execute();

            $penjualan_id = $this->conn->lastInsertId();

            // Insert Detail & Reduce Stock
            foreach($this->items as $item) {
                // Insert detail
                $q_detail = "INSERT INTO " . $this->table_detail . " (penjualan_id, produk_id, jumlah_produk, subtotal) VALUES (:penjualan_id, :produk_id, :jumlah_produk, :subtotal)";
                $s_detail = $this->conn->prepare($q_detail);
                $s_detail->bindParam(":penjualan_id", $penjualan_id);
                $s_detail->bindParam(":produk_id", $item['produk_id']);
                $s_detail->bindParam(":jumlah_produk", $item['jumlah']);
                $s_detail->bindParam(":subtotal", $item['subtotal']);
                $s_detail->execute();

                // Update stock
                $q_stock = "UPDATE " . $this->table_produk . " SET stok = stok - :jumlah WHERE id = :produk_id";
                $s_stock = $this->conn->prepare($q_stock);
                $s_stock->bindParam(":jumlah", $item['jumlah']);
                $s_stock->bindParam(":produk_id", $item['produk_id']);
                $s_stock->execute();
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
}
?>
