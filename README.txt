مشروع نظام إدارة أخبار بسيط (PHP + MySQL)
- الواجهة باللغة العربية، تصميم HTML + CSS بسيط.
- كلمات المرور مخزنة كنص عادي (حسب طلب المستخدِم) — لاستخدام تجريبي فقط.
- لتحميل: استورد الملف news_system.sql في MySQL (phpMyAdmin أو MyCLI) ثم ضع الملفات داخل مجلد الخادم (مثلاً htdocs أو www).
- تأكد أن مجلد uploads قابل للكتابة (chmod 775 uploads).
- عدّل بيانات الاتصال في includes/db.php إذا لزم.

الملفات:
- register.php, login.php, logout.php
- dashboard.php
- categories_add.php, categories_list.php
- news_add.php, news_list.php, news_edit.php, news_deleted.php
- includes/db.php, includes/auth.php
- styles.css
- uploads/ (مجلد لرفع الصور)
- news_system.sql (قاعدة البيانات جاهزة للاستيراد)
