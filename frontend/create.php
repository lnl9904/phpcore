<?php
require_once __DIR__ . '/../backend/db.php';

$errors = [];
$old = ['fullname'=>'','email'=>'','phone'=>'','address'=>''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old['fullname'] = trim($_POST['fullname'] ?? '');
    $old['email'] = trim($_POST['email'] ?? '');
    $old['phone'] = trim($_POST['phone'] ?? '');
    $old['address'] = trim($_POST['address'] ?? '');

    if ($old['fullname'] === '' || $old['email'] === '') {
        $errors[] = 'Họ tên và email là bắt buộc.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO students (fullname, email, phone, address) VALUES (?, ?, ?, ?)");
        try {
            $stmt->execute([$old['fullname'], $old['email'], $old['phone'], $old['address']]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'Email đã tồn tại.';
            } else {
                $errors[] = 'Lỗi khi thêm sinh viên: ' . $e->getMessage();
            }
        }
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Thêm sinh viên</title>
  <style>body{font-family:Arial;padding:20px} label{display:block;margin-top:8px}</style>
</head>
<body>
  <h1>Thêm sinh viên</h1>
  <?php if ($errors): ?>
    <div style="color:red">
      <ul>
        <?php foreach ($errors as $e): ?>
          <li><?php echo htmlspecialchars($e); ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <form method="post" action="">
    <label>Họ tên<br>
      <input type="text" name="fullname" value="<?php echo htmlspecialchars($old['fullname']); ?>" required>
    </label>
    <label>Email<br>
      <input type="email" name="email" value="<?php echo htmlspecialchars($old['email']); ?>" required>
    </label>
    <label>Điện thoại<br>
      <input type="text" name="phone" value="<?php echo htmlspecialchars($old['phone']); ?>">
    </label>
    <label>Địa chỉ<br>
      <textarea name="address"><?php echo htmlspecialchars($old['address']); ?></textarea>
    </label>
    <p>
      <button type="submit">Thêm</button>
      <a href="index.php">Hủy</a>
    </p>
  </form>
</body>
</html>
