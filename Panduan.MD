==============================
📘 PANDUAN INSTALASI APLIKASI LARAVEL
==============================

Aplikasi ini merupakan sistem berbasis web yang dikembangkan menggunakan framework Laravel. 
Terdapat 3 server yang dijalankan untuk keperluan Backend (API), Frontend (UI), dan assets.

--------------------------------
🛠️ SYARAT SEBELUM MENJALANKAN
--------------------------------
Pastikan sudah terinstall:
- PHP versi 8.x
- Composer
- Node.js & NPM
- MySQL atau MariaDB
- Browser (Chrome/Firefox)

--------------------------------
📦 LANGKAH INSTALASI & SETUP
--------------------------------

1. Ekstrak file ZIP project ke folder yang diinginkan

2. Buka terminal/command prompt, lalu masuk ke folder project:
   cd nama-folder-project

3. Salin file konfigurasi environment:
   - Linux/Mac:
     cp .env.example .env
   - Windows CMD:
     copy .env.example .env

4. Install dependency Laravel (Backend):
   composer install

5. Install dependency frontend (NPM):
   npm install

6. Generate application key:
   php artisan key:generate

7. Atur koneksi database di file `.env`:
   DB_CONNECTION=mysql  
   DB_HOST=127.0.0.1  
   DB_PORT=3306  
   DB_DATABASE=nama_database (isi sesuai dengan database yang ada)
   DB_USERNAME=root  
   DB_PASSWORD=

8. Import database (jika tersedia):
   - Buka phpMyAdmin / DB Client lainnya
   - Import file database.sql

--------------------------------
🚀 MENJALANKAN APLIKASI (3 SERVER)
--------------------------------

1. Jalankan Backend (API) Laravel:
   php artisan serve

2. Jalankan Frontend (UI) Laravel di port 8001:
   php artisan serve --port=8001

3. Jalankan Asset Frontend (Vite/NPM):
   npm run dev

💡 Pastikan ketiga command di atas dijalankan di terminal berbeda (atau gunakan tmux, Git Bash, atau tab terpisah).

--------------------------------
🌐 AKSES APLIKASI DI BROWSER
--------------------------------

- Backend API:  
  http://127.0.0.1:8000

- Frontend (UI):  
  http://127.0.0.1:8001

- Assets (Vite hot reload):  
  http://localhost:5173 (digunakan otomatis di background)

--------------------------------
ℹ️ CATATAN TAMBAHAN
--------------------------------

- Aplikasi ini berbasis web, tidak menggunakan file `.exe`, `.jar`, atau `.app`.
- Pastikan PHP, Composer, dan NPM sudah terinstall sebelum menjalankan aplikasi.
- Jika menggunakan Windows, disarankan pakai Git Bash / PowerShell untuk kemudahan.

==============================
Selesai! Selamat menggunakan 🎉
==============================
