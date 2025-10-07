<?php
require 'includes/db.php';
require 'includes/auth.php';
requireLogin();
$userId = currentUserId();

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    header('Location: news_list.php'); exit;
}

$stmt = $pdo->prepare("SELECT * FROM news WHERE id = ?");
$stmt->execute([$id]);
$news = $stmt->fetch();
if (!$news) { header('Location: news_list.php'); exit; }

$categories = $pdo->query("SELECT * FROM categories ORDER BY title")->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);

    if ($title === '') $errors[] = 'عنوان مطلوب';
    if ($content === '') $errors[] = 'التفاصيل مطلوبة';
    if (!$category_id) $errors[] = 'اختر الفئة';

    $imageName = $news['image'];
    if (!empty($_FILES['image']['name'])) {
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif'];
        if (!in_array($ext, $allowed)) {
            $errors[] = 'نوع الصورة غير مسموح';
        } else {
            $newImage = time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
            $target = __DIR__ . '/uploads/' . $newImage;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                if ($news['image'] && file_exists(__DIR__ . '/uploads/' . $news['image'])) {
                    @unlink(__DIR__ . '/uploads/' . $news['image']);
                }
                $imageName = $newImage;
            } else {
                $errors[] = 'فشل رفع الصورة الجديدة';
            }
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE news SET title=?, category_id=?, content=?, image=?, user_id=? WHERE id=?");
        $stmt->execute([$title, $category_id, $content, $imageName, $userId, $id]);
        header('Location: news_list.php');
        exit;
    }
} else {
    $title = $news['title'];
    $content = $news['content'];
    $category_id = $news['category_id'];
}
?>
<!doctype html><html lang="ar"><head><meta charset="utf-8"><title>تعديل خبر</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="container">
<h2>تعديل الخبر</h2>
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
  <label>صورة الخبر (اختياري - رفع جديد يستبدل القديم):</label>
  <input type="file" name="image" accept="image/*">
  <?php if($news['image']): ?><div><img src="uploads/<?=htmlspecialchars($news['image'])?>" width="120"></div><?php endif; ?>
  <button type="submit">حفظ التعديلات</button>
</form>
<p class="small"><a href="news_list.php">العودة للأخبار</a></p>
</div>
</body></html>
