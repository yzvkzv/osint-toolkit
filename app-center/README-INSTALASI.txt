APP CENTER — INSTALASI TANPA ADMIN
URL: https://yusupindustries.page.gd/app-center/
Database memakai konfigurasi utama OSINT Toolkit di ../config/config.php, tidak memerlukan password baru.
1. Setelah deployment, buka phpMyAdmin pada database MySQL yang sudah dipakai.
2. Import file app-center/schema.sql. SQL hanya membuat tabel appcenter_apps dan mengisi katalog awal.
3. Buka https://yusupindustries.page.gd/app-center/
Tidak perlu membuat akun admin atau menjalankan setup.php.
Untuk mengubah daftar aplikasi, edit data tabel appcenter_apps melalui phpMyAdmin.
Catatan: deployment otomatis berjalan melalui workflow GitHub Actions yang sudah ada.
