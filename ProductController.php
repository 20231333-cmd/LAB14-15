<?php
// Đường dẫn require phải tính từ file chạy (public/index.php) hoặc dùng đường dẫn tuyệt đối
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../helpers/flash.php';

class ProductController {
    private $productModel;

    public function __construct() {
        $this->productModel = new Product();
    }

    public function index() {
        $limit = 5; 
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        
        $totalRecords = $this->productModel->countAll();
        $totalPages = ceil($totalRecords / $limit);

        if ($page < 1) $page = 1;
        if ($page > $totalPages && $totalPages > 0) $page = $totalPages;

        $offset = ($page - 1) * $limit;
        $products = $this->productModel->getPage($limit, $offset);

        // Load view (đường dẫn tính từ public/index.php đi ngược ra)
        $data = ['products' => $products, 'currentPage' => $page, 'totalPages' => $totalPages, 'totalRecords' => $totalRecords];
        extract($data);
        include __DIR__ . '/../../views/product/index.php';
    }

    // Helper Upload ảnh (Topic 2)
    private function uploadImage($file) {
        // Lưu vào folder public/assets/uploads/
        $targetDir = __DIR__ . "/../../public/assets/uploads/";
        
        // Tạo folder nếu chưa có
        if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

        $allowedTypes = ['jpg', 'jpeg', 'png', 'webp'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        // Validate
        if (!in_array($fileExt, $allowedTypes)) return ['status' => false, 'msg' => 'Chỉ cho phép file ảnh.'];
        if ($file['size'] > 2097152) return ['status' => false, 'msg' => 'File quá lớn (>2MB).'];
        if (getimagesize($file['tmp_name']) === false) return ['status' => false, 'msg' => 'File không hợp lệ.'];

        // Đổi tên file
        $newFileName = uniqid() . '.' . $fileExt;
        
        if (move_uploaded_file($file['tmp_name'], $targetDir . $newFileName)) {
            return ['status' => true, 'path' => $newFileName];
        }
        return ['status' => false, 'msg' => 'Lỗi upload hệ thống.'];
    }

    // Xử lý Thêm mới
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $price = $_POST['price'];
            $imagePath = 'default.png'; // Ảnh mặc định

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $res = $this->uploadImage($_FILES['image']);
                if ($res['status']) {
                    $imagePath = $res['path'];
                } else {
                    set_flash('error', $res['msg']);
                    header('Location: index.php?action=create');
                    exit;
                }
            }

            $this->productModel->create($name, $price, $imagePath);
            set_flash('success', 'Thêm thành công!');
            header('Location: index.php'); // PRG
            exit;
        }
        include __DIR__ . '/../../views/product/create.php';
    }

    // Trang Edit
    public function edit() {
        $id = $_GET['id'];
        $page = $_GET['page'] ?? 1;
        $product = $this->productModel->find($id);
        include __DIR__ . '/../../views/product/edit.php';
    }

    // Xử lý Update
    public function update() {
        $id = $_POST['id'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $page = $_POST['page'] ?? 1;

        $currentProduct = $this->productModel->find($id);
        $newImage = $currentProduct['image'];

        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $res = $this->uploadImage($_FILES['image']);
            if ($res['status']) {
                $newImage = $res['path'];
                // Xóa ảnh cũ (Topic 2)
                $oldFile = __DIR__ . "/../../public/assets/uploads/" . $currentProduct['image'];
                if ($currentProduct['image'] != 'default.png' && file_exists($oldFile)) {
                    unlink($oldFile);
                }
            } else {
                set_flash('error', $res['msg']);
                header("Location: index.php?action=edit&id=$id&page=$page");
                exit;
            }
        }

        $this->productModel->update($id, $name, $price, $newImage);
        set_flash('success', 'Cập nhật thành công!');
        header("Location: index.php?page=$page");
        exit;
    }
    
    public function delete() {
        $id = $_GET['id'];
        $page = $_GET['page'] ?? 1;
        // Có thể thêm code xóa ảnh vật lý tại đây nếu muốn
        $this->productModel->delete($id);
        set_flash('success', 'Đã xóa bản ghi!');
        header("Location: index.php?page=$page");
        exit;
    }
}
?>