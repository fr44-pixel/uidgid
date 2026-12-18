<?php
/**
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
 */

   session_start();
   session_destroy();
?>

<html>
  <head>
   <title>Form Keluar</title>
  </head>
<style>
body{
  background-image: linear-gradient(to top, #df89b5 0%, #bfd9fe 100%);
  height: 97%;
}
p.xlogout1{
  color: black;
  text-align: center;
  font-family: "Freestyle script";
  font-size: 70px;
  /* The opacity property can take a value from 0.0 - 1.0. The lower value, the more transparent */
  opacity: 0.7;
}
p.xlogout2{
  color: #a04000;
  text-align: center;
  font-family: "Agency FB";
  font-weight: bold;
  font-size: 40px;
}
a.xlogout3{
  color: black;
  background-image: linear-gradient(-225deg, #2CD8D5 0%, #C5C1FF 56%, #FFBAC3 100%);
  font-family: "Cooper Black";
  font-size: 40px;
}
a {
  text-decoration: none;
}
</style>
  <body>
    <br><br><br>
    <p class="xlogout1">Anda Telah Berhasil Logout ...</p>
    <p class="xlogout2">Silahkan Klik &ensp;
    <b><a class="xlogout3" href="login.php">DISINI</a></b> &ensp; Untuk Login Kembali
    </p>
  </body>
</html>
