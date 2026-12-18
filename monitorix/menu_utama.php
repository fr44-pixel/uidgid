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

<?php
require_once("log.php");
?>

<?php
session_start();
if(!(isset($_SESSION['user_formlog']) && ($_SESSION['user_formlog']) != '')) {
	header('location:/login.php');
} else {
	$userindex = $_SESSION['user_formlog'];
}
?>

<html>
<head>
<title>Halaman Utama</title>
</head>

<style>
body {
	background: url(warehouse.png) no-repeat center center fixed;
	-webkit-background-size: cover;
	-moz-background-size: cover;
	-o-background-size: cover;
	background-size: cover;
	}
	/* Sample Full Background */
	/* background: url(warehouse.png) no-repeat fixed;
  -webkit-background-size: 100% 100%;
  -moz-background-size: 100% 100%;
  -o-background-size: 100% 100%;
  background-size: 100% 100%; */
@font-face{
		font-family: myFirstFont1; src:url(Waving.ttf);
	}
@font-face{
		font-family: myFirstFont2; src: url(DKCrayon.ttf);
	}
.menu{
  color: white;
	text-align: center;
	font-size: 20px;
	border-radius: 50px;
	background-color: red;
	padding: 10px 15px;
	opacity: 0.8;
}
.menu1{
	font-family: myFirstFont2;
	background-color: purple; }
.menu2{
	font-family: myFirstFont2;
	background-color: red; }
.menu3{
	font-family: myFirstFont2;
	background-color: green; }
.menu4{
	font-family: myFirstFont2;
	background-color: blue; }
.font1{
	font-family: myFirstFont1;
	background: -webkit-linear-gradient(#ECFFA5,#1D0089);
	  -webkit-background-clip: text;
	  -webkit-text-fill-color: transparent;
	text-align: center;
	text-align: center;
	font-size: 50px;
}
.link0 a:link, .link0 a:visited {
	text-decoration: none;
}
.link0 a:hover, .link0 a:active{
	border: 3px solid;
	color: white;
	padding-left: 12px;
	padding-right: 12px;
}
</style>

<body>
        <p class="font1"> Hello, <b><?php echo "<font color='blue'>Welcome $userindex, </font>"; ?></b> In Warehouse EA
  <div class="link0" align="center">
		<a href="/monitorix/searching/pencarian.php" class="menu menu1">(SEARCH) PENCARIAN</a>
		&ensp;
		<a href="/monitorix/editing/pengeditan.php" class="menu menu2">(EDITING) PERUBAHAN</a>
		&ensp;
		<a href="/monitorix/sejarah/sejarah.php" class="menu menu3">(HISTORY) SEJARAH</a>
		&ensp;
		<a href="/logout.php" class="menu menu4">(LOG-OUT) KELUAR</a>
  </div>
</body>

	 <table> <tr><th>
		<a href="baca_text.php"><font color="#FEE8C9"> <h3>&clubs;</h3></a>
 </th></tr>
</table>

</html>
