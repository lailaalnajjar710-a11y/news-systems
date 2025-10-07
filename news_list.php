<?php
require 'includes/db.php';
require 'includes/auth.php';
requireLogin();

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("UPDATE news SET deleted = 1 WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: news_list.php');
    exit;
}

$rows = $pdo->query("SELECT n.*, c.title as category_name, u.name as author FROM news n JOIN categories c ON n.category_id = c.id JOIN users u ON n.user_id = u.id WHERE n.deleted = 0 ORDER BY n.created_at DESC")->fetchAll();
?>
<!doctype html><html lang="ar"><head><meta charset="utf-8"><title>قائمة الأخبار</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="container">
<h2>جميع الأخبار</h2>
<p><a href="news_add.php">إضافة خبر</a> | <a href="news_deleted.php">الأخبار المحذوفة</a></p>
<table>
<tr><th>#</th><th>العنوان</th><th>الفئة</th><th>الكاتب</th><th>صورة</th><th>تاريخ</th><th>إجراءات</th></tr>
<?php foreach($rows as $r): ?>
  <tr>
    <td><?=$r['id']?></td>
    <td><?=htmlspecialchars($r['title'])?></td>
    <td><?=htmlspecialchars($r['category_name'])?></td>
    <td><?=htmlspecialchars($r['author'])?></td>
    <td><?php if($r['image']): ?><img src="uploads/<?=htmlspecialchars($r['image'])?>" width="80"><?php endif; ?></td>
    <td><?=$r['created_at']?></td>
    <td>
      <a href="news_edit.php?id=<?=$r['id']?>">تعديل</a> |
      <a href="news_list.php?delete=<?=$r['id']?>" onclick="return confirm('حذف الخبر (سيتم نقله للمحذوفات)؟')">حذف</a>
    </td>
  </tr>
<?php endforeach; ?>
</table>
</div>
</body></html>
