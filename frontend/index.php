<?php
require_once __DIR__ . '/../backend/db.php';

// fetch all students
$stmt = $pdo->query('SELECT * FROM students ORDER BY id ASC');
$students = $stmt->fetchAll();
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Manager — Danh sách sinh viên</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1>Danh sách sinh viên</h1>
      <a class="btn btn-primary" href="create.php">
        <i class="bi bi-plus-lg"></i> Thêm mới
      </a>
    </div>

    <div class="card shadow-sm">
      <div class="table-responsive">
        <table class="table table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th scope="col">#</th>
              <th scope="col">Họ tên</th>
              <th scope="col">Email</th>
              <th scope="col">Điện thoại</th>
              <th scope="col">Địa chỉ</th>
              <th scope="col">Ngày tạo</th>
              <th scope="col" style="width: 120px;">Hành động</th>
            </tr>
          </thead>
    <?php if (count($students) === 0): ?>
      <tr><td colspan="7" class="text-center p-4 text-muted">Không có sinh viên nào.</td></tr>
    <?php else: ?>
      <?php foreach ($students as $s): ?>
        <tr>
          <td><?php echo htmlspecialchars($s['id']); ?></td>
          <td><?php echo htmlspecialchars($s['fullname']); ?></td>
          <td><?php echo htmlspecialchars($s['email']); ?></td>
          <td><?php echo htmlspecialchars($s['phone'] ?: '—'); ?></td>
          <td><?php echo htmlspecialchars($s['address'] ?: '—'); ?></td>
          <td><?php echo date('d/m/Y H:i', strtotime($s['created_at'])); ?></td>
          <td>
            <div class="btn-group btn-group-sm">
              <a href="edit.php?id=<?php echo $s['id']; ?>" class="btn btn-outline-primary">
                <i class="bi bi-pencil"></i> Sửa
              </a>
              <a href="delete.php?id=<?php echo $s['id']; ?>" class="btn btn-outline-danger" 
                 onclick="return confirm('Bạn có chắc muốn xóa sinh viên này?')">
                <i class="bi bi-trash"></i> Xóa
              </a>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
        </table>
      </div>
    </div>
  </div>
  
  <!-- Bootstrap JS bundle with Popper -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</body>
</html>
