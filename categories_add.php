<?php
require 'includes/db.php';
require 'includes/auth.php';
requireLogin();

$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $title = trim($_POST['title'] ?? '');
    if ($title === '') $errors[] = 'اكتب اسم الفئة';
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO categories (title) VALUES (?)");
        $stmt->execute([$title]);
        header('Location: categories_list.php');
        exit;
    }
}
?>
<!doctype html><html lang="ar"><head><meta charset="utf-8"><title>إضافة فئة</title><link rel="stylesheet" href="styles.css"></head>
<body>
<div class="container">
<h2>إضافة فئة</h2>
<?php foreach($errors as $e) echo "<div class='error'>{$e}</div>"; ?>
<form method="post">
  <label>اسم الفئة:</label>
  <input name="title" value="<?=htmlspecialchars($title ?? '')?>">
  <button type="submit">حفظ</button>
</form>
<p class="small"><a href="categories_list.php">عرض الفئات</a></p>
</div>
</body></html>
