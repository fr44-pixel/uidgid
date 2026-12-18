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
   if(isset($_SESSION['user_formlog'])) {
   header('location:/index.php'); }
?>

<html>
<head>
  <title>Form Registrasi</title>
<!-- Penulisan Ulang Program
COLSPAN = Perintah Untuk Menggabungkan Beberapa Kolom Menjadi Satu
ROWSPAN = Perintah Untuk Menggabungkan Beberapa Baris Menjadi Satu -->
  <p class="xdaftar1">REGISTER</p>
</head>

<style>
body{
  background-image: linear-gradient(to top, #accbee 0%, #e7f0fd 100%);
  height: 97%
}
p.xdaftar1{
  text-align: center;
  color: #16a085;
  font-family: "Cooper black";
  font-size: 27px;
  font-weight: lighter;
}
p.xdaftar2{
  text-align: center;
  color: black;
  font-family: "Freestyle script";
  font-size: 30px;
  font-weight: lighter;
}
table{
  align:center;
  border-collapse: collapse;
}
th, td{
  padding: 7px;
  text-align: right;
  border-bottom: 1px solid #ff9368;
}
.input{
  border: none;
  color: white;
  padding: 3px 10px;
  text-align: center;
  font-size: 15px;
  margin: 2px 2px;
  cursor: progress;
}
.input1{
background-color: #008CBA;
}
.input2{
background-color: #f44336;
}
.img{
  height: 350px;
}
a {
  text-decoration: none;
}
</style>

<body>
 <div align='center'>
  <form action="/prosesdaftar.php" method="post">
  <table>
  <tbody>
  <tr><td>Username</td><td> : <input name="user_formdaftar" type="text"></td></tr>
  <tr><td>Password</td><td> : <input name="pass_formdaftar" type="password"></td></tr>
  <tr><td>Confirm</td><td> : <input name="pass_confdaftar" type="password"></td></tr>

  <tr><td colspan="2"><input class="input input1" value="Daftar" type="submit">
                      <input class="input input2" value="Batal" type="reset"></td></tr>
  <tr bgcolor="#d6eaf8" ><td colspan="2" >Sudah Punya Akun ? &ensp; <a href="login.php"><b>Login</b></a></td></tr>
  </tbody>
  </table>
  </form>
  </div>

<div align="center">
<table>
  <tr>
    <td><img border-bottom="none" class="img" src="GNU_Linux.png" alt="Logo" ></td>
    <td><p class="xdaftar2"> GNU Linux &ensp;
    <a href="https://www.gnu.org/" target="_blank">Free Software Foundation</a>
    </p></td>
  </tr>
</table>


</body>

</html>
