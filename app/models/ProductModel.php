<?php
class ProductModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function getAll($category = null) {
        $sql = "SELECT * FROM products WHERE 1=1";
        if ($category && $category !== 'all') $sql .= " AND category=:cat";
        $sql .= " ORDER BY created_at DESC";
        $this->db->query($sql);
        if ($category && $category !== 'all') $this->db->bind(':cat', $category);
        return $this->db->resultSet();
    }

    public function getById($id) {
        $this->db->query("SELECT * FROM products WHERE id=:id");
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function create($d) {
        $this->db->query(
            "INSERT INTO products (name,description,category,price,billing,status,icon)
             VALUES (:name,:desc,:cat,:price,:billing,:status,:icon)"
        );
        $this->db->bind(':name',    $d['name']);
        $this->db->bind(':desc',    $d['description'] ?? '');
        $this->db->bind(':cat',     $d['category']);
        $this->db->bind(':price',   $d['price']);
        $this->db->bind(':billing', $d['billing']);
        $this->db->bind(':status',  $d['status'] ?? 'active');
        $this->db->bind(':icon',    $d['icon'] ?? '📦');
        return $this->db->execute();
    }

    public function update($id, $d) {
        $this->db->query(
            "UPDATE products SET name=:name,description=:desc,category=:cat,
             price=:price,billing=:billing,status=:status WHERE id=:id"
        );
        $this->db->bind(':name',    $d['name']);
        $this->db->bind(':desc',    $d['description'] ?? '');
        $this->db->bind(':cat',     $d['category']);
        $this->db->bind(':price',   $d['price']);
        $this->db->bind(':billing', $d['billing']);
        $this->db->bind(':status',  $d['status']);
        $this->db->bind(':id',      $id);
        return $this->db->execute();
    }

    public function delete($id) {
        $this->db->query("DELETE FROM products WHERE id=:id");
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
