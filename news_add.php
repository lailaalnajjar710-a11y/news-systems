<?php
require 'includes/db.php';
require 'includes/auth.php';
requireLogin();
$userId = currentUserId();

$errors=[];
$title=''; $content=''; $category_id='';

$categories = $pdo->query("SELECT * FROM categories ORDER BY title")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);

    if ($title === '') $errors[] = 'عنوان الخبر مطلوب';
    if ($content === '') $errors[] = 'تفاصيل الخبر مطلوبة';
    if (!$category_id) $errors[] = 'اختر الفئة';

    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['jpg','jpeg','png','gif'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed)) {
            $errors[] = 'نوع الصورة غير مسموح';
        } else {
            $imageName = time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
            $target = __DIR__ . '/uploads/' . $imageName;
            if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $errors[] = 'خطأ في رفع الصورة';
            }
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO news (title, category_id, content, image, user_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$title, $category_id, $content, $imageName, $userId]);
        header('Location: news_list.php');
        exit;
    }
}
?>
<!doctype html><html lang="ar"><head><meta charset="utf-8"><title>إضافة خبر</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="container">
<h2>إضافة خبر</h2>
<?php foreach($errors as $e) echo "<div class='error'>{$e}</div>"; ?>
<form method="post" enctype="multipart/form-data">
  <label>العنوان:</label>
  <input name="title" value="<?=htmlspecialchars($title)?>">
  <label>الفئة:</label>
  <select name="category_id">
    <option value="">-- اختر --</option>
    <?php foreach($categories as $c): ?>
      <option value="<?=$c['id']?>" <?=($category_id==$c['id'])?'selected':''?>><?=htmlspecialchars($c['title'])?></option>
    <?php endforeach; ?>
  </select>
  <label>تفاصيل:</label>
  <textarea name="content" rows="6"><?=htmlspecialchars($content)?></textarea>
  <label>صورة الخبر:</label>
  <input type="file" name="image" accept="image/*">
  <button type="submit">حفظ الخبر</button>
</form>
<p class="small"><a href="news_list.php">عرض الأخبار</a></p>
</div>
</body></html>
