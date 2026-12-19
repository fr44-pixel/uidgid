    UIDGID Website Inventory
    by Firmanto Ruslan <ruslan.62@yahoo.com>
    https://ruslan01.my.id/

Website buatan sendiri yang telah diuji dan berjalan di NetBSD 11.1 dengan nginx, PHP, dan MySQL. Website ini juga bisa di jalankan di semua jenis Distro Linux, Windows, MacOS

## Lisensi
Lihat file LICENSE.

## Fitur

- CRUD Operation
- Daftar, login user
- Pencarian data
- Pengeditan data
- Halaman sejarah

## Kebutuhan

- NetBSD, Linux, Windows, MacOS
- nginx web-server
- PHP server-side
- MySQL atau MariaDB

## Cara memasang

1. Salin repo ini:

       git clone git@github.com:fr44-pixel/uidgid.git

2. Buat file koneksi database sendiri (file ini sengaja tidak ikut diupload)
   >`koneksi.php` di folder `/var/www/uidgid/`
   >`dbcon.php` di dalam folder `monitorix/editing`,
   >`monitorix/searching`, dan `monitorix/sejarah`.

3. Saat membuat file `koneksi.php` dan `dbcon.php`, buat aturan penulisan seperti dibawah ini
     PHP code
       <?php
        $hostname  = 'localhost';
        $username  = 'root';
        $password  = 'your-password';
        $dbname  = 'ruslan_uidgid';
        $db = new mysqli($hostname, $username, $password, $dbname);
        ?>

4. Tabel `*.sql` ada di dalam folder database, sebelum di uplod buat Database SQL dengan nama `ruslan_uidgid`

5. Arahkan nginx ke folder website di `/var/www/uidgid`

## Cara menggunakan

1. Anda bisa login langsung dengan web-browser menggunakan
   >`username: ruslan`
   >`password: 123321`

2. Anda bisa mendaftarkan user baru menggunakan
   >`confirm: superadmin`

## Sequence Diagram
                    
     ```seq
     main-->Login: pilihan menu?
     Note right of main: login user\n add new user
     Login->menu utama: Logout Program\nLogin Ke Menu Utama
     menu utama-->proses: *Search\n *Editing\n *History\n*logout
     main-->add user:
     Note left of add user: username\npassword\nconfirm
     ```
## Sample Images
     Tampilan website inventory:
     ![](https://github.com/fr44-pixel/uidgid/tree/main/sample-img/sample-01.jpg)
     ![](https://github.com/fr44-pixel/uidgid/tree/main/sample-img/sample-02.jpg)
     ![](https://github.com/fr44-pixel/uidgid/tree/main/sample-img/sample-03.jpg)
     ![](https://github.com/fr44-pixel/uidgid/tree/main/sample-img/sample-04.jpg)
![](https://github.com/fr44-pixel/uidgid/tree/main/sample-img/sample-05.jpg)
![](https://github.com/fr44-pixel/uidgid/tree/main/sample-img/sample-06.jpg)
