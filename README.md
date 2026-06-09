# PawCare — Sistem Persediaan Barang

Project ini memakai **satu database MySQL bernama `pawcare`** dan seluruh tabel dibuat melalui **CodeIgniter Migration**. Tidak perlu mengimpor file `.sql`.

## Instalasi database

1. Aktifkan Apache dan MySQL melalui XAMPP.
2. Buka phpMyAdmin, lalu buat **database kosong** bernama:

   ```text
   pawcare
   ```

3. Pastikan pengaturan `.env` berikut sesuai:

   ```env
   database.default.hostname = localhost
   database.default.database = pawcare
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

4. Buka terminal pada folder project, kemudian jalankan:

   ```bash
   php spark migrate
   ```

5. Setelah berhasil, database `pawcare` akan memiliki tabel:

   - `migrations`
   - `branches`
   - `users`
   - `categories`
   - `items`
   - `transactions`

## Akun awal

```text
Email    : admin@pawcare.com
Password : admin123
```

## Mengulang database dari awal

Perintah berikut menghapus seluruh tabel hasil migration, kemudian membuatnya kembali:

```bash
php spark migrate:refresh
```

> Jangan mengimpor file SQL karena struktur database sudah dikelola sepenuhnya oleh migration.
"# pawcare" 
"# pawcare" 
