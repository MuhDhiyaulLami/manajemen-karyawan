   Fitur Utama
-Autentikasi Login & Register

-Multi Role (admin & karyawan)

-CRUD Data Karyawan

-Tambah karyawan

-Edit karyawan

-Hapus karyawan

-tambah foto foto profile 

-Dashboard Admin

-Admin dapat mengelola seluruh data, sedangkan karyawan hanya bisa melihat profil data pribadi.

Cara Install Project
1. Clone repository
https://github.com/MuhDhiyaulLami/manajemen-karyawan.git
cd manajemen-karyawan

2.Install dependencies
composer install
npm install
npm run build

3. Konfigurasi environment
cp .env.example .env


Atur koneksi database MySQL:

DB_DATABASE=manajemen_karyawan
DB_USERNAME=root
DB_PASSWORD=

4. Generate key
php artisan key:generate

5. Migrate + Seed database
php artisan migrate --seed

6.Jalankan storage link
php artisan storage:link

7. Jalankan server
php artisan serve

Akun yang Tersedia (Seeder)
role admin: admin@gmail.com
password:12345678

role karyawaan: karyawan@gmail.com
password:12345678


Alur Kerja Sistem – Manajemen Karyawan
1. User Mengakses Halaman Daftar Karyawan
-Sistem menampilkan seluruh data karyawan dari database dalam bentuk tabel.
-Pada tabel terdapat informasi karyawan dan tombol aksi: Tambah, Edit, dan Hapus.
-Pembatasan role:
-Admin → dapat melihat data karyawan dan mengakses seluruh tombol aksi (Tambah, Edit, Hapus).
-Karyawan→ hanya dapat melihat profil diri sendiri tanpa akses untuk CRUD.

2. Menambahkan Data Karyawan Baru
-Admin klik tombol Tambah Karyawan.
-Sistem membuka form input karyawan.
-Admin mengisi data karyawan → klik Submit/Simpan.
-Sistem memvalidasi input dan menyimpan data ke database.
-Setelah berhasil, sistem mengarahkan kembali ke halaman Daftar Karyawan dengan pesan sukses.

3. Mengedit Data Karyawan
-Pada tabel daftar karyawan, admin klik tombol Edit pada karyawan yang ingin diperbarui.
-Form edit terbuka dan menampilkan data lama secara otomatis.
-Admin melakukan perubahan → klik Update/Simpan.
-Sistem memvalidasi input dan memperbarui data di database.
-Sistem menampilkan pesan sukses dan mengarahkan kembali ke halaman Daftar Karyawan.

4. Menghapus Data Karyawan
-Pada tabel daftar karyawan, admin klik tombol Hapus/Delete.
-Sistem menampilkan konfirmasi penghapusan untuk memastikan tindakan admin.
-Jika admin menyetujui, sistem menghapus data karyawan dari database.
-Sistem menampilkan pesan berhasil dihapus dan kembali ke daftar karyawan.
