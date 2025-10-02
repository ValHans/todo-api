# Todo API - Laravel

API sederhana untuk mengelola **Todo List** dengan fitur:
- CRUD Todo
- Export data ke Excel (pakai `maatwebsite/excel`)
- Statistik chart berdasarkan **status**, **priority**, dan **assignee**

---

## 🚀 Persyaratan
Sebelum memulai, pastikan sudah terinstall:
- [PHP](https://www.php.net/downloads.php)
- [Composer](https://getcomposer.org/)
- [MySQL/MariaDB](https://dev.mysql.com/downloads/)
- [Node.js & NPM](https://nodejs.org/) (opsional, jika ingin jalankan frontend)

---

## 📥 Instalasi

1. **Clone repository**
   ```bash
   git clone repo ini
   ```

2. **Install dependency PHP**
   ```bash
   composer install
   ```

3. **Copy file environment**
   ```bash
   cp .env.example .env
   ```
   Lalu sesuaikan konfigurasi database di file `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=todo_api
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate app key**
   ```bash
   php artisan key:generate
   ```

5. **Jalankan migrasi database**
   ```bash
   php artisan migrate
   ```

6. **(Opsional) Jalankan seeder**
   ```bash
   php artisan db:seed
   ```

---

## ▶️ Menjalankan Project

1. **Start server Laravel**
   ```bash
   php artisan serve
   ```
   Secara default jalan di:
   ```
   http://127.0.0.1:8000
   ```

2. **Cek semua route**
   ```bash
   php artisan route:list
   ```

---

## 📡 Endpoint Utama (Menggunakan Postman)

### Todo
- `POST /api/todos` → Tambah Todo
- `GET /api/todos` → Ambil semua Todo
- `GET /api/todos/{id}` → Detail Todo
- `PUT /api/todos/{id}` → Update Todo
- `DELETE /api/todos/{id}` → Hapus Todo

### Export
- `GET /api/todos/export` → Export semua Todo ke Excel

### Chart
- `GET /api/chart?type=status` → Ringkasan todo berdasarkan status  
- `GET /api/chart?type=priority` → Ringkasan todo berdasarkan priority  
- `GET /api/chart?type=assignee` → Ringkasan todo berdasarkan assignee  

---

## 🛠️ Troubleshooting

- **Kolom sudah ada saat migrate**
  > Hapus migration terkait atau jalankan `php artisan migrate:rollback --step=1`.

- **500 Internal Server Error**
  > Cek log di `storage/logs/laravel.log`.

- **Package Excel gagal terinstall**
  > Pastikan versi PHP dan ekstensi (gd, zip) yang dibutuhkan oleh maatwebsite/excel sudah aktif.
  ```bash
  composer require maatwebsite/excel
  ```

---

## 📄 Lisensi
Proyek ini dibuat sebagai bagian dari proses rekrutmen Backend Developer di Talenavi.
