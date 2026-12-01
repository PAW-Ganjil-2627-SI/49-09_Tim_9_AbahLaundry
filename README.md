# Abah Laundry - Sistem Operasional Laundry

Web buat ngelola operasional laundry. Dibuat untuk tugas besar mata kuliah Pengembangan Aplikasi Website (WAD).

## Cara Install & Jalanin Project (Setelah Clone)

Pastikan di laptop udah keinstall **PHP**, **Composer**, sama **MySQL (XAMPP / Laragon)** ya. Kalau udah, tinggal ikutin langkah di bawah ini:

1. **Clone repo ini & masuk ke foldernya**
   ```bash
   git clone https://github.com/mldham/Abah_Laundry.git
   cd Abah_Laundry
   ```

2. **Install dependency Laravel**
   Jalanin perintah ini di terminal buat ngunduh folder `vendor`:
   ```bash
   composer install
   ```

3. **Setup file `.env`**
   Copy file `.env.example` terus rename jadi `.env` (atau lewat terminal):
   ```bash
   cp .env.example .env
   ```
   Abis itu generate app key-nya:
   ```bash
   php artisan key:generate
   ```

4. **Setting Database**
   - Nyalain Apache & MySQL di XAMPP / Laragon.
   - Bikin database baru di phpMyAdmin (misal namanya `abah_laundry` atau bebas).
   - Buka file `.env`, sesuaikan bagian `DB_DATABASE`, `DB_USERNAME`, sama `DB_PASSWORD` dengan settingan lokal masing-masing.

5. **Jalanin Migration & Seeder**
   Biar tabel sama data dummy-nya langsung masuk ke database:
   ```bash
   php artisan migrate --seed
   ```
   *(Kalau sebelumnya udah pernah migrate dan mau ngulang dari awal, pake `php artisan migrate:fresh --seed`)*

6. **Jalanin Server Lokal**
   ```bash
   php artisan serve
   ```
   Tinggal buka `http://127.0.0.1:8000` di browser.