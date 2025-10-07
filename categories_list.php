<?php
require 'includes/db.php';
require 'includes/auth.php';
requireLogin();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM news WHERE category_id = ?");
    $stmt->execute([$id]);
    if ($stmt->fetchColumn() == 0) {
        $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$id]);
    }
    header('Location: categories_list.php');
    exit;
}

$rows = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll();
?>
<!doctype html><html lang="ar"><head><meta charset="utf-8"><title>عرض الفئات</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="container">
<h2>قائمة الفئات</h2>
<p><a href="categories_add.php">إضافة فئة جديدة</a></p>
<table>
<tr><th>#</th><th>الاسم</th><th>تاريخ الإنشاء</th><th>إجراءات</th></tr>
<?php foreach($rows as $r): ?>
  <tr>
    <td><?= $r['id'] ?></td>
    <td><?= htmlspecialchars($r['title']) ?></td>
    <td><?= $r['created_at'] ?></td>
    <td>
      <a href="categories_add.php?edit=<?= $r['id'] ?>">تعديل</a> |
      <a href="categories_list.php?delete=<?= $r['id'] ?>" onclick="return confirm('حذف؟')">حذف</a>
    </td>
  </tr>
<?php endforeach; ?>
</table>
</div>
</body></html>
