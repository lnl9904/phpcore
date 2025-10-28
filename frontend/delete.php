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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // confirm deletion
    if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {
        $del = $pdo->prepare('DELETE FROM students WHERE id = ?');
        $del->execute([$id]);
        header('Location: index.php');
        exit;
    } else {
        header('Location: index.php');
        exit;
    }
}
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Xóa sinh viên</title>
  <style>body{font-family:Arial;padding:20px}</style>
</head>
<body>
  <h1>Xóa sinh viên</h1>
  <p>Bạn có chắc chắn muốn xóa sinh viên <strong><?php echo htmlspecialchars($student['fullname']); ?></strong> không?</p>
  <form method="post" action="?id=<?php echo $id; ?>">
    <button type="submit" name="confirm" value="yes">Có, xóa</button>
    <button type="submit" name="confirm" value="no">Hủy</button>
  </form>
</body>
</html>
