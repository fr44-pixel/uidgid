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
   require_once("koneksi.php");
?>

<HTML>
<head>
  <title> Form Login </title>
<!-- Penulisan Ulang Program
COLSPAN = Perintah Untuk Menggabungkan Beberapa Kolom Menjadi Satu
ROWSPAN = Perintah Untuk Menggabungkan Beberapa Baris Menjadi Satu -->
  <p class="xlogin1"> LOGIN </p>
</head>

<style>
  body {
  background-image: linear-gradient(to top, #feada6 10%, #f5efef 90%);
  height: 97%;
}
  p.xlogin1 {
  text-align: center;
  color: #8e44ad;
  font-family: "Cooper Black";
  font-size: 27px;
  font-weight: lighter;
}
   p.xlogin2 {
   text-align: center;
   color: black;
   font-family: "Freestyle Script";
   font-size: 27px;
   font-weight: lighter;
}
   table {
   border-collapse: collapse;
   }
   th, td {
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
a {
  text-decoration: none;
}
</style>

<body>
  <form action="proseslogin.php" method="post">
  <table align=center>
    <tr><td>Username</td><td> : <input name="user_formlog" type="text"></td></tr>
    <tr><td>Password</td><td> : <input name="pass_formlog" type="password"></td></tr>
    <tr><td colspan="2"><input class="input input1" value="Login" type="submit">
                        <input class="input input2" value="Batal" type="reset"></td></tr>
    <tr bgcolor="#fce8e0"><td colspan="2">Belum Punya Akun ? &ensp; <a href="daftar.php"><b>Daftar</b></a></td></tr>
  </table>
</form>

<div align="center">
<table border="0">
<tr><td>
<video width="590" height="290" controls align="center">
  <source src="documentary/How_Linux_is_Built.mp4" type="video/mp4">
    Your Browser Does Not Support HTML5 Video
</video>
</td></tr>
</table>
</div>

<p class="xlogin2"> Free_Software Foundation, Powered By Linux &ensp;
<a href="https://www.youtube.com/watch?v=yVpbFMhOAwE" target="_blank">Developer By Ruslan</a>
</p>
</body>

</HTML>
