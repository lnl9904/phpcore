<?php
require_once __DIR__ . '/../backend/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die('ID không hợp lệ.');
}

$stmt = $pdo->prepare('SELECT * FROM students WHERE id = ?');
$stmt->execute([$id]);
$student = $stmt->fetch();
if (!$student) {
    die('Không tìm thấy sinh viên.');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if ($fullname === '' || $email === '') {
        $errors[] = 'Họ tên và email là bắt buộc.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('UPDATE students SET fullname = ?, email = ?, phone = ?, address = ? WHERE id = ?');
        try {
            $stmt->execute([$fullname, $email, $phone, $address, $id]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'Email đã tồn tại.';
            } else {
                $errors[] = 'Lỗi khi cập nhật: ' . $e->getMessage();
            }
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Chỉnh sửa sinh viên</title>
  <style>body{font-family:Arial;padding:20px} label{display:block;margin-top:8px}</style>
</head>
<body>
  <h1>Chỉnh sửa sinh viên</h1>
  <?php if ($errors): ?>
    <div style="color:red">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?php echo htmlspecialchars($e); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="?id=<?php echo $id; ?>">
    <label>Họ tên<br>
      <input type="text" name="fullname" value="<?php echo htmlspecialchars($_POST['fullname'] ?? $student['fullname']); ?>" required>
    </label>
    <label>Email<br>
      <input type="email" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? $student['email']); ?>" required>
    </label>
    <label>Điện thoại<br>
      <input type="text" name="phone" value="<?php echo htmlspecialchars($_POST['phone'] ?? $student['phone']); ?>">
    </label>
    <label>Địa chỉ<br>
      <textarea name="address"><?php echo htmlspecialchars($_POST['address'] ?? $student['address']); ?></textarea>
    </label>
    <p>
      <button type="submit">Lưu</button>
      <a href="index.php">Hủy</a>
    </p>
  </form>
</body>
</html>
