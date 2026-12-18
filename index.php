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
if(!isset($_SESSION['user_formlog'])) {
   header('location:/login.php');
} else {
   $userindex = $_SESSION['user_formlog'];
}
?>

<html>
<head>
 <title>Form Index</title>
</head>

<style>
body{
  background-image: linear-gradient(to top, #9795f0 0%, #fbc8d4 100%);
  height: 97%;
}
p.xidx1{
  color: red;
  font-family: "Freestyle Script";
  font-size: 70px;
  /* The opacity property can take a value from 0.0 - 1.0. The lower value, the more transparent */
  opacity: 0.7;
}
a.xidx2{
  color: black;
  background-image: linear-gradient(-20deg, #ddd6f3 0%, #faaca8 100%, #faaca8 100%);
  font-family: "Agency FB";
  font-size: 50;
}
a.xidx3{
  color: black;
  background-image: linear-gradient(-20deg, #dcb0ed 0%, #99c99c 100%);
  font-family: "Agency FB";
  font-size: 50;
}
a {
  text-decoration: none;
}
</style>

<body>
<div align='center'>
  <p class="xidx1"> <?php echo " Selamat Datang $userindex";?></p>
     <a class="xidx2" href="logout.php"><b>Logout Program</b></a>
     <br/> <br/> <br/>
     <a class="xidx3" href="/monitorix/menu_utama.php"><b>Login Ke Menu Utama</b></a>
  </div>
</body>

</html>
