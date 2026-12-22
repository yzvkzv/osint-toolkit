APP CENTER — PENTING
URL: https://yusupindustries.page.gd/app-center/
Database memakai konfigurasi utama OSINT Toolkit di ../config/config.php, tidak memerlukan password baru.
1. Setelah deployment, buka phpMyAdmin pada database MySQL yang sudah dipakai.
2. Import file app-center/schema.sql. Tabel memakai prefix appcenter_ sehingga tidak mengubah tabel aplikasi lain.
3. Buka https://yusupindustries.page.gd/app-center/setup.php untuk membuat admin.
4. Setelah admin berhasil dibuat, hapus app-center/setup.php melalui File Manager hosting.
5. Login: https://yusupindustries.page.gd/app-center/admin/login.php
Catatan: deployment otomatis berjalan melalui workflow GitHub Actions yang sudah ada.
