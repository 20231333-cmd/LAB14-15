<?php
class Product {
    private $db;

    public function __construct() {
        // Gọi biến kết nối $conn từ file db.php global
       global $db; 
        
        $this->db = $db;
    }

    // TOPIC 1: Đếm tổng (Pagination)
    public function countAll() {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM products");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    // TOPIC 1: Lấy danh sách phân trang
    public function getPage($limit, $offset) {
        $stmt = $this->db->prepare("SELECT * FROM products ORDER BY id DESC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Lấy 1 sản phẩm để sửa
    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create (Thêm cột price)
    public function create($name, $price, $image) {
        $sql = "INSERT INTO products (name, price, image, created_at) VALUES (:name, :price, :image, NOW())";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'name' => $name, 
            'price' => $price, 
            'image' => $image
        ]);
    }

    // Update (Thêm cột price)
    public function update($id, $name, $price, $image) {
        $sql = "UPDATE products SET name = :name, price = :price, image = :image WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'name' => $name, 
            'price' => $price, 
            'image' => $image,
            'id' => $id
        ]);
    }

    // Delete
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
?>