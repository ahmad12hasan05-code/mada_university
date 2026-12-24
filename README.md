# تشغيل المشروع محليًا

المشروع يستخدم PHP وMySQL عبر PDO. شغّل MySQL، وتأكد من تفعيل إضافة `pdo_mysql` في PHP.

1. عدّل بيانات الاتصال في `config.local.php` إذا لم تكن إعدادات MySQL لديك هي الافتراضية. هذا الملف مستثنى من Git.
2. جدول `student` في قاعدة `iu_database` يجب أن يحتوي الأعمدة `student_id`, `password_hash`, `name`, `deducted_hours`, و`gpa`.
3. يجب أن تكون قيمة `password_hash` ناتجة عن `password_hash()` في PHP؛ تسجيل الدخول يتحقق منها باستخدام `password_verify()`.
4. شغّل خادم PHP من مجلد المشروع، مثلًا:

   ```powershell
   php -S 127.0.0.1:8000 -t "C:\my cv\university"
   ```

5. افتح `http://127.0.0.1:8000` في المتصفح. لا تفتح `index.html` مباشرة من الملفات لأن PHP والجلسات لن يعملا عبر `file://`.
