
                            UIDGID Web-Inventory
                    by Firmanto Ruslan <firman.62@yahoo.com>
                          https://ruslan01.my.id


Website buatan sendiri yang berjalan di NetBSD 11.1 dengan nginx, PHP, dan MySQL.
Website ini juga bisa di jalankan di semua jenis Distro Linux

## Fitur

- Pendaftaran dan login pengguna
- Pencarian data
- Pengeditan data
- Halaman sejarah 

## Kebutuhan

- NetBSD, Linux, Windows, Mac
- nginx
- PHP
- MySQL atau MariaDB

## Cara memasang

1. Salin repo ini:

       git clone git@github.com:fr44-pixel/uidgid.git

2. Buat file koneksi database sendiri (file ini sengaja tidak ikut diupload):
   `koneksi.php` di folder /var/www/uidgid/
   `dbcon.php` di dalam folder `monitorix/editing`,
   `monitorix/searching`, dan `monitorix/sejarah`.

3. Saat membuat file `koneksi.php` dan `dbcon.php`
   buat aturan penulisan seperti dibawah ini
   
   <?php
   $hostname  = 'localhost';
   $username  = 'root';
   $password  = 'your-password';
   $dbname  = 'ruslan_cmwj';
   $db = new mysqli($hostname, $username, $password, $dbname);
   ?>

4. Database .SQL ada di dalam folder database
   sebelum di uplod buat tabel SQL dengan nama `ruslan_cmwj`

5. Arahkan nginx ke folder website.

## Cara menggunakan

1. Anda bisa login langsung dengan web-browser menggunakan
   username : ruslan
   password : 123321

2. Anda bisa mendaftarkan user baru menggunakan
   confirm : superadmin

## Lisensi

Lihat file LICENSE.
