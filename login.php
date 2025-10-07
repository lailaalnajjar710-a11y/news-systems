<?php
require 'includes/db.php';
session_start();

$errors=[];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'بريد غير صالح';

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        // مقارنة كلمة المرور بنص واضح (حسب طلبك)
        if ($user && $user['password'] === $password) {
            $_SESSION['user_id'] = $user['id'];
            header('Location: dashboard.php');
            exit;
        } else {
            $errors[] = 'بيانات الدخول غير صحيحة';
        }
    }
}
?>
<!doctype html>
<html lang="ar">
<head>
  <meta charset="utf-8">
  <title>تسجيل الدخول</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <header><h1>تسجيل الدخول</h1></header>
  <?php foreach($errors as $e): ?><div class="error"><?=htmlspecialchars($e)?></div><?php endforeach; ?>
  <form method="post">
    <label>البريد الإلكتروني:</label>
    <input name="email" value="<?=htmlspecialchars($email ?? '')?>">
    <label>كلمة المرور:</label>
    <input type="password" name="password">
    <button type="submit">دخول</button>
  </form>
  <p class="small">ليس لديك حساب؟ <a href="register.php">سجل الآن</a></p>
</div>
</body>
</html>
