<?php

class Cart {
    private $db;
    private $table = "cart";

    public function __construct($db) {
        $this->db = $db;
    }

    public function add($user_id, $product_id, $quantity = 1) {
        // Check if product already in cart for this user
        $sql = "SELECT id, quantity FROM " . $this->table . " WHERE user_id = ? AND product_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$user_id, $product_id]);
        $existing = $stmt->fetch();

        if ($existing) {
            $new_quantity = $existing['quantity'] + $quantity;
            $sql = "UPDATE " . $this->table . " SET quantity = ? WHERE id = ?";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$new_quantity, $existing['id']]);
        } else {
            $sql = "INSERT INTO " . $this->table . " (user_id, product_id, quantity) VALUES (?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([$user_id, $product_id, $quantity]);
        }
    }

    public function getItems($user_id) {
        $sql = "SELECT c.*, p.name, p.price, p.image, (c.quantity * p.price) as subtotal 
                FROM " . $this->table . " c 
                JOIN products p ON c.product_id = p.id 
                WHERE c.user_id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function remove($cart_id) {
        $sql = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$cart_id]);
    }

    public function updateQuantity($cart_id, $quantity) {
        if ($quantity <= 0) {
            return $this->remove($cart_id);
        }
        $sql = "UPDATE " . $this->table . " SET quantity = ? WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$quantity, $cart_id]);
    }

    public function clear($user_id) {
        $sql = "DELETE FROM " . $this->table . " WHERE user_id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$user_id]);
    }
}
?>
