<?php

class Order {
    private $db;
    private $table = "orders";

    public function __construct($db) {
        $this->db = $db;
    }

    public function create($user_id, $total_price, $payment_method, $items) {
        try {
            $this->db->beginTransaction();

            $sql = "INSERT INTO " . $this->table . " (user_id, total_price, payment_method) VALUES (?, ?, ?)";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$user_id, $total_price, $payment_method]);
            $order_id = $this->db->lastInsertId();

            $sql = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt = $this->db->prepare($sql);

            foreach ($items as $item) {
                $stmt->execute([$order_id, $item['product_id'], $item['quantity'], $item['price']]);
                
                // Reduce stock
                $update_stock = "UPDATE products SET stock = stock - ? WHERE id = ?";
                $stock_stmt = $this->db->prepare($update_stock);
                $stock_stmt->execute([$item['quantity'], $item['product_id']]);
            }

            $this->db->commit();
            return $order_id;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }

    public function getByUser($user_id) {
        $sql = "SELECT * FROM " . $this->table . " WHERE user_id = ? ORDER BY created_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$user_id]);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $sql = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        $order = $stmt->fetch();

        if ($order) {
            $sql = "SELECT oi.*, p.name as product_name, p.image 
                    FROM order_items oi 
                    LEFT JOIN products p ON oi.product_id = p.id 
                    WHERE oi.order_id = ?";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$id]);
            $order['items'] = $stmt->fetchAll();
        }

        return $order;
    }
}
?>
