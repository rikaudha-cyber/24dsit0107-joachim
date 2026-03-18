<?php

class Product {
    private $db;
    private $table = "products";

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll($category_id = null, $search = null) {
        $sql = "SELECT p.*, c.name as category_name FROM " . $this->table . " p 
                LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
        $params = [];

        if ($category_id) {
            $sql .= " AND p.category_id = ?";
            $params[] = $category_id;
        }

        if ($search) {
            $sql .= " AND p.name LIKE ?";
            $params[] = "%$search%";
        }

        $sql .= " ORDER BY p.created_at DESC";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getFeatured($limit = 8) {
        $sql = "SELECT p.*, c.name as category_name FROM " . $this->table . " p 
                LEFT JOIN categories c ON p.category_id = c.id 
                ORDER BY RAND() LIMIT ?";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $sql = "SELECT p.*, c.name as category_name FROM " . $this->table . " p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function add($data) {
        $sql = "INSERT INTO " . $this->table . " (name, description, price, category_id, stock, image, size, color) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['name'], $data['description'], $data['price'], 
            $data['category_id'], $data['stock'], $data['image'], 
            $data['size'], $data['color']
        ]);
    }
}
?>
