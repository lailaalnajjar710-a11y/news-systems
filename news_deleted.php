<?php
require 'includes/db.php';
require 'includes/auth.php';
requireLogin();

if (isset($_GET['restore'])) {
    $id = (int)$_GET['restore'];
    $pdo->prepare("UPDATE news SET deleted = 0 WHERE id = ?")->execute([$id]);
    header('Location: news_deleted.php');
    exit;
}
if (isset($_GET['purge'])) {
    $id = (int)$_GET['purge'];
    $stmt = $pdo->prepare("SELECT image FROM news WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row && $row['image'] && file_exists(__DIR__ . '/uploads/' . $row['image'])) {
        @unlink(__DIR__ . '/uploads/' . $row['image']);
    }
    $pdo->prepare("DELETE FROM news WHERE id = ?")->execute([$id]);
    header('Location: news_deleted.php');
    exit;
}

$rows = $pdo->query("SELECT n.*, c.title as category_name, u.name as author FROM news n JOIN categories c ON n.category_id = c.id JOIN users u ON n.user_id = u.id WHERE n.deleted = 1 ORDER BY n.created_at DESC")->fetchAll();
?>
<!doctype html><html lang="ar"><head><meta charset="utf-8"><title>المحذوفات</title><link rel="stylesheet" href="styles.css"></head><body>
<div class="container">
<h2>الأخبار المحذوفة</h2>
<p class="small"><a href="news_list.php">العودة للأخبار</a></p>
<table>
<tr><th>#</th><th>العنوان</th><th>الفئة</th><th>الكاتب</th><th>تاريخ</th><th>إجراءات</th></tr>
<?php foreach($rows as $r): ?>
  <tr>
    <td><?=$r['id']?></td>
    <td><?=htmlspecialchars($r['title'])?></td>
    <td><?=htmlspecialchars($r['category_name'])?></td>
    <td><?=htmlspecialchars($r['author'])?></td>
    <td><?=$r['created_at']?></td>
    <td>
      <a href="news_deleted.php?restore=<?=$r['id']?>">استرجاع</a> |
      <a href="news_deleted.php?purge=<?=$r['id']?>" onclick="return confirm('حذف نهائي؟')">حذف نهائي</a>
    </td>
  </tr>
<?php endforeach; ?>
</table>
</div>
</body></html>
