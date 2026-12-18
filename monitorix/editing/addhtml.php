<?php
require_once("log.php");
?>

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
if(!(isset($_SESSION['user_formlog']) && ($_SESSION['user_formlog']) != '')) {
	header('location:/login.php');
} else {
	$userindex = $_SESSION['user_formlog'];
}
?>

<html>
<head>
	<title>Add_Data</title>
</head>

<style media="screen">
body {
    background-image: url("bg.png");
    background-repeat: repeat;
}
</style>

<body>

<br><br>
	<form name="" method="post" action="add.php">
		<table cellpadding=3 cellspacing=3 align="left" width="40%" border="0">

			<tr> <td></td>
				<td>Kode Rak</td>
				<td><input type="text" name="koderak"></td>
			</tr>

			<tr> <td></td>
				<td>Deskripsi</td>
				<td><input type="text" name="deskripsi"></td>
			</tr>

			<tr> <td></td>
				<td>Spesifikasi</td>
				<td><input type="text" name="spesifikasi"></td>
			</tr>

			<tr> <td></td>
				<td>Image</td>
				<td><input type="text" name="foto"></td>
			</tr>

			<tr> <td></td>
				<td>Maker</td>
				<td><input type="text" name="maker"></td>
			</tr>

			<tr> <td></td>
				<td>Supplier</td>
				<td><input type="text" name="supplier"></td>
			</tr>

			<tr> <td></td>
				<td>Mata Uang</td>
				<td><input type="text" name="kurs"></td>
			</tr>

			<tr> <td></td>
				<td>Harga</td>
				<td><input add New type="text" name="harga"></td>
			</tr>

			<tr> <td></td>
				<td>Maksimal Stok</td>
				<td><input type="text" name="maxstok"></td>
			</tr>

			<tr> <td></td>
				<td>Minimal Stok</td>
				<td><input type="text" name="minstok"></td>
			</tr>

			<tr> <td></td>
				<td>Lead Time</td>
				<td><input type="text" name="leadtime"></td>
			</tr>

			<tr> <td></td>
				<td>Quantity</td>
				<td><input type="text" name="quantity"></td>
			</tr>
			<tr> <td></td>
				<td>Kategori</td>
				<td><input type="text" name="kategori"></td>
			</tr>

			<tr> <td></td>
				<td>Repeat Order</td>
				<td><input type="text" name="repeatorder"></td>
			</tr>
			<tr> <td></td>
				<td>Budget Number</td>
				<td><input type="text" name="budgetpr"></td>
			</tr>

			<tr> <td></td>
				<td>Fixed Asset</td>
				<td><input type="text" name="fixedpr"></td>
			</tr>

			<!-- koneksi ke Database, dan mengambil nilai nomor id = uidgid (AUTO_INCREMENT) -->
			<tr>
				<td></td>
				<td></td>
				<td><input type="submit" name="Submit" value="Simpan" title="Simpan Data Baru"></td>
			</tr>

			<tr> <td></td>
				<td></td>
				<td> <input type="button" value="Cancel" onclick="window.location.href='pengeditan.php'" title="Ke Halaman Editing"> </td>
			</tr>

		</table>
	</form>

</body>
</html>
