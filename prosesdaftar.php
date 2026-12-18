<!--
 * Program Inventory Pergudangan Berbahasa Indonesia
 * Copyright (C) 2026 https://github.com/fr44-pixel
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://gnu.org>.
-->

<html>
<head>
  <title>Form Konfirmasi</title>
</head>
<style>
body{
  background-image: linear-gradient(to top, #f3e7e9 0%, #e3eeff 99%, #e3eeff 100%);
  height: 97%;
}
p.xprosdaf1{
  color: red;
  font-family: "Freestyle script";
  font-size: 70px;
  /* The opacity property can take a value from 0.0 - 1.0. The lower value, the more transparent */
  opacity: 0.7;
}
a.xprosdaf2{
  color: black;
  background-image: linear-gradient(to top, #c4c5c7 0%, #dcdddf 52%, #ebebeb 100%);
  font-family: "Cooper Black";
  font-size: 70px;
  font-weight: lighter;
}
a {
  text-decoration: none;
}
</style>
<body>
  <?php
     require_once("koneksi.php");
     $passconfdaftar = md5($_POST['pass_confdaftar']);
     $sql_conf = "SELECT * FROM conf_akses";
     $query_conf = $db->query($sql_conf);
     $hasil_conf = $query_conf->fetch_assoc();

     $userformdaftar = $_POST['user_formdaftar'];
     $passformdaftar = $_POST['pass_formdaftar'];
     $pass_md5 = md5($_POST['pass_formdaftar']);
     $sql = "SELECT * FROM log_akses WHERE logdb_user = '$userformdaftar'";
     $query = $db->query($sql);
     if($query->num_rows != 0) {
       echo "<div align='center'><p class='xprosdaf1'>Username Sudah Terdaftar!</p> &ensp;
       <a class='xprosdaf2' href='daftar.php'>BACK</a></div>";
     } else {

       if(!$userformdaftar || !$passformdaftar) {
         echo "<div align='center'><p class='xprosdaf1'>Masih Ada Data Yang Kosong!</p> &ensp;
         <a class='xprosdaf2' href='daftar.php'>BACK</a>";
       } else {

       if($passconfdaftar <> $hasil_conf['confdb_pass']) {
         echo "<div align='center'><p class='xprosdaf1'>Kode Konfirmasi Salah!</p> &ensp;
         <a class='xprosdaf2' href='daftar.php'>BACK</a></div>";
       } else {

         $data = "INSERT INTO log_akses VALUES (NULL, '$userformdaftar', '$pass_md5')";
         $simpan = $db->query($data);
         if($simpan) {
           echo "<div align='center'><p class='xprosdaf1'>Pendaftaran Sukses, Silahkan</p> &ensp;
           <a class='xprosdaf2' href='login.php'>LOGIN</a></div>";
         } else {
           echo "<div align='center'><p class='xprosdaf1'>Proses Gagal!</p></div>";
         }
       }
     }
    }
  ?>
</body>
</html>
