<?php
require 'includes/db.php';
session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (!$name) $errors[] = 'الاسم مطلوب';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'بريد إلكتروني غير صالح';
    if (strlen($password) < 3) $errors[] = 'كلمة المرور قصيرة (3 أحرف على الأقل)';
    if ($password !== $password_confirm) $errors[] = 'تأكيد كلمة المرور غير مطابق';

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'البريد مستخدم مسبقاً';
        } else {
            // **ملاحظة: تخزين كلمة المرور كنص عادي حسب طلبك**
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $password]);
            $_SESSION['user_id'] = $pdo->lastInsertId();
            header('Location: dashboard.php');
            exit;
        }
    }
}
?>
<!doctype html>
<html lang="ar">
<head>
  <meta charset="utf-8">
  <title>تسجيل حساب جديد</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <header><h1>تسجيل حساب جديد</h1></header>
  <?php foreach($errors as $e): ?><div class="error"><?=htmlspecialchars($e)?></div><?php endforeach; ?>
  <form method="post">
    <label>الاسم:</label>
    <input name="name" value="<?=htmlspecialchars($name ?? '')?>">
    <label>البريد الإلكتروني:</label>
    <input name="email" value="<?=htmlspecialchars($email ?? '')?>">
    <label>كلمة المرور:</label>
    <input type="password" name="password">
    <label>تأكيد كلمة المرور:</label>
    <input type="password" name="password_confirm">
    <button type="submit">تسجيل</button>
  </form>
  <p class="small">لديك حساب؟ <a href="login.php">تسجيل الدخول</a></p>
</div>
</body>
</html>
