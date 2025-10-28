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
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Chỉnh sửa sinh viên</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container py-4">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <div class="card shadow-sm">
          <div class="card-body">
            <h2 class="card-title mb-4">Chỉnh sửa sinh viên</h2>
            
            <?php if ($errors): ?>
              <div class="alert alert-danger">
                <ul class="mb-0">
                  <?php foreach ($errors as $e): ?>
                    <li><?php echo htmlspecialchars($e); ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>

            <form method="post" action="?id=<?php echo $id; ?>" class="needs-validation" novalidate>
              <div class="mb-3">
                <label class="form-label">Họ tên</label>
                <input type="text" class="form-control" name="fullname" 
                       value="<?php echo htmlspecialchars($_POST['fullname'] ?? $student['fullname']); ?>" required>
                <div class="invalid-feedback">Vui lòng nhập họ tên</div>
              </div>

              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? $student['email']); ?>" required>
                <div class="invalid-feedback">Vui lòng nhập email hợp lệ</div>
              </div>

              <div class="mb-3">
                <label class="form-label">Điện thoại</label>
                <input type="tel" class="form-control" name="phone" 
                       value="<?php echo htmlspecialchars($_POST['phone'] ?? $student['phone']); ?>">
              </div>

              <div class="mb-3">
                <label class="form-label">Địa chỉ</label>
                <textarea class="form-control" name="address" rows="3"
                          ><?php echo htmlspecialchars($_POST['address'] ?? $student['address']); ?></textarea>
              </div>

              <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                  <i class="bi bi-save"></i> Lưu thay đổi
                </button>
                <a href="index.php" class="btn btn-light">
                  <i class="bi bi-x-lg"></i> Hủy
                </a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Enable Bootstrap validation
    (() => {
      'use strict'
      const forms = document.querySelectorAll('.needs-validation')
      Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
          if (!form.checkValidity()) {
            event.preventDefault()
            event.stopPropagation()
          }
          form.classList.add('was-validated')
        }, false)
      })
    })()
  </script>
</body>
</html>
