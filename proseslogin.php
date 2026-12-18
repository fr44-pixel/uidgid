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
  background-image: linear-gradient(-20deg, #e9defa 0%, #fbfcdb 100%);
  height: 97%;
}
p.xproslog1{
  color: red;
  font-family: "Freestyle Script";
  font-size: 70px;
  /* The opacity property can take a value from 0.0 - 1.0. The lower value, the more transparent */
  opacity: 0.7;
}
a.xproslog2{
  color: black;
  background-image: linear-gradient(135deg, #fdfcfb 0%, #e2d1c3 100%);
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
     session_start();
     require_once("koneksi.php");
     $userformlog = $_POST['user_formlog'];
     $passformlog = md5($_POST['pass_formlog']);
     $sql = "SELECT * FROM log_akses WHERE logdb_user = '$userformlog'";
     $query = $db->query($sql);
     $hasil = $query->fetch_assoc();
     if($query->num_rows == 0) {
       echo "<div align='center'><p class='xproslog1'> Username Belum Terdaftar! </p> &ensp;
       <a class='xproslog2' href='login.php'>BACK</a></div>";
     } else {
       if($passformlog <> $hasil['logdb_pass']) {
         echo "<div align='center'> <p class='xproslog1'> Password Yang Diinput Salah! </p> &ensp;
         <a class='xproslog2' href='login.php'>BACK</a></div>";
       } else {
         $_SESSION['user_formlog'] = $hasil['logdb_user'];
         header('location:/index.php');
       }
     }
  ?>
</body>

</html>
