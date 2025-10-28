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
  <title>Student Manager — Danh sách sinh viên</title>
  <style>
    body{font-family: Arial, Helvetica, sans-serif; padding:20px}
    table{border-collapse:collapse; width:100%}
    th,td{padding:8px; border:1px solid #ddd}
    th{background:#f5f5f5}
    a.button{display:inline-block; padding:6px 10px; background:#28a745; color:#fff; text-decoration:none; border-radius:4px}
    .actions a{margin-right:6px}
  </style>
</head>
<body>
  <h1>Danh sách sinh viên</h1>
  <p><a class="button" href="create.php">Thêm mới</a></p>

  <table>
    <tr>
      <th>ID</th>
      <th>Họ tên</th>
      <th>Email</th>
      <th>Điện thoại</th>
      <th>Địa chỉ</th>
      <th>Ngày tạo</th>
      <th>Hành động</th>
    </tr>
    <?php if (count($students) === 0): ?>
      <tr><td colspan="7" style="text-align:center">Không có sinh viên nào.</td></tr>
    <?php else: ?>
      <?php foreach ($students as $s): ?>
        <tr>
          <td><?php echo htmlspecialchars($s['id']); ?></td>
          <td><?php echo htmlspecialchars($s['fullname']); ?></td>
          <td><?php echo htmlspecialchars($s['email']); ?></td>
          <td><?php echo htmlspecialchars($s['phone']); ?></td>
          <td><?php echo htmlspecialchars($s['address']); ?></td>
          <td><?php echo htmlspecialchars($s['created_at']); ?></td>
          <td class="actions">
            <a href="edit.php?id=<?php echo $s['id']; ?>">Sửa</a> |
            <a href="delete.php?id=<?php echo $s['id']; ?>">Xóa</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </table>
</body>
</html>
