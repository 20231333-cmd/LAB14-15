<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sản phẩm</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h2 class="mb-4 text-primary">Danh sách sản phẩm</h2>

        <?php if ($msg = get_flash('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= $msg ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if ($msg = get_flash('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= $msg ?> <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <a href="index.php?action=create" class="btn btn-primary">
                + Thêm mới (Upload)
            </a>
            <span class="fw-bold">
                Trang <?= $totalRecords > 0 ? $currentPage : 0 ?>/<?= $totalPages ?> 
                - Tổng: <?= $totalRecords ?> bản ghi
            </span>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <table class="table table-hover table-bordered mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center" width="5%">ID</th>
                            <th class="text-center" width="15%">Ảnh</th>
                            <th width="35%">Tên sản phẩm</th>
                            <th width="15%">Giá</th>
                            <th width="15%">Ngày tạo</th>
                            <th class="text-center" width="15%">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($products) > 0): ?>
                            <?php foreach ($products as $row): ?>
                            <tr>
                                <td class="text-center"><?= $row['id'] ?></td>
                                <td class="text-center">
                                    <?php if (!empty($row['image'])): ?>
                                        <img src="assets/uploads/<?= htmlspecialchars($row['image']) ?>" 
                                             class="img-thumbnail" width="80" height="80" style="object-fit: cover;">
                                    <?php else: ?>
                                        <span class="text-muted">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold"><?= htmlspecialchars($row['name']) ?></td>
                                <td class="text-success"><?= number_format($row['price']) ?> VNĐ</td>
                                <td class="small text-muted"><?= $row['created_at'] ?></td>
                                <td class="text-center">
                                    <a href="index.php?action=edit&id=<?= $row['id'] ?>&page=<?= $currentPage ?>" 
                                       class="btn btn-sm btn-warning">Sửa</a>
                                    <a href="index.php?action=delete&id=<?= $row['id'] ?>&page=<?= $currentPage ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Bạn có chắc chắn muốn xóa không?')">Xóa</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Chưa có dữ liệu. Hãy bấm "Thêm mới".
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if ($totalPages > 1): ?>
        <nav class="mt-3">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=1">First</a>
                </li>
                <li class="page-item <?= ($currentPage <= 1) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $currentPage - 1 ?>">Prev</a>
                </li>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <li class="page-item <?= ($i == $currentPage) ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $currentPage + 1 ?>">Next</a>
                </li>
                <li class="page-item <?= ($currentPage >= $totalPages) ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $totalPages ?>">Last</a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>