<?php
require 'includes/db.php';
require 'includes/auth.php';
requireLogin();

$userId = currentUserId();

$totalNews = $pdo->query("SELECT COUNT(*) FROM news WHERE deleted = 0")->fetchColumn();
$totalCategories = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
$totalDeleted = $pdo->query("SELECT COUNT(*) FROM news WHERE deleted = 1")->fetchColumn();
?>
<!doctype html>
<html lang="ar">
<head>
  <meta charset="utf-8">
  <title>لوحة التحكم</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <header class="flex"><h1>لوحة التحكم</h1><div><a href="logout.php">تسجيل خروج</a></div></header>
  <nav>
    <a href="categories_add.php">إضافة فئة</a> |
    <a href="categories_list.php">عرض الفئات</a> |
    <a href="news_add.php">إضافة خبر</a> |
    <a href="news_list.php">عرض جميع الأخبار</a> |
    <a href="news_deleted.php">الأخبار المحذوفة (<?=$totalDeleted?>)</a>
  </nav>

  <section>
    <h3>إحصاءات</h3>
    <ul>
      <li>إجمالي الأخبار: <?=$totalNews?></li>
      <li>إجمالي الفئات: <?=$totalCategories?></li>
      <li>الأخبار المحذوفة: <?=$totalDeleted?></li>
    </ul>
  </section>

  <section>
    <h3>آخر الأخبار</h3>
    <?php
    $stmt = $pdo->query("SELECT n.*, c.title as category_name, u.name as author FROM news n JOIN categories c ON n.category_id = c.id JOIN users u ON n.user_id = u.id WHERE n.deleted = 0 ORDER BY n.created_at DESC LIMIT 10");
    $rows = $stmt->fetchAll();
    if (!$rows) {
        echo "<p>لا توجد أخبار حالياً</p>";
    } else {
        echo "<table><tr><th>العنوان</th><th>الفئة</th><th>الكاتب</th><th>تاريخ</th><th>إجراءات</th></tr>";
        foreach($rows as $r){
            echo "<tr>";
            echo "<td>".htmlspecialchars($r['title'])."</td>";
            echo "<td>".htmlspecialchars($r['category_name'])."</td>";
            echo "<td>".htmlspecialchars($r['author'])."</td>";
            echo "<td>".htmlspecialchars($r['created_at'])."</td>";
            echo "<td class='actions'>
                  <a href='news_edit.php?id={$r['id']}'>تعديل</a> |
                  <a href='news_list.php?delete={$r['id']}' onclick="return confirm('هل تريد الحذف؟')">حذف</a>
                 </td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    ?>
  </section>
</div>
</body>
</html>
