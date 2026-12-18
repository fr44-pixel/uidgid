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

<?php
// including the database connection file
include_once("dbcon.php");

if(isset($_POST['update']))
{
	$uidgid = mysqli_real_escape_string($mysqli, trim($_POST['uidgid']));
	$koderak = mysqli_real_escape_string($mysqli, trim($_POST['koderak']));
	$deskripsi = mysqli_real_escape_string($mysqli, trim($_POST['deskripsi']));
	$spesifikasi = mysqli_real_escape_string($mysqli, trim($_POST['spesifikasi']));
	$foto = mysqli_real_escape_string($mysqli, trim($_POST['foto']));
	$maker = mysqli_real_escape_string($mysqli, trim($_POST['maker']));
	$supplier = mysqli_real_escape_string($mysqli, trim($_POST['supplier']));
	$kurs = mysqli_real_escape_string($mysqli, trim($_POST['kurs']));
	$harga = mysqli_real_escape_string($mysqli, trim($_POST['harga']));
	$maxstok = mysqli_real_escape_string($mysqli, trim($_POST['maxstok']));
	$minstok = mysqli_real_escape_string($mysqli, trim($_POST['minstok']));
	$leadtime = mysqli_real_escape_string($mysqli, trim($_POST['leadtime']));
	$quantity = mysqli_real_escape_string($mysqli, trim($_POST['quantity']));
	$kategori = mysqli_real_escape_string($mysqli, trim($_POST['kategori']));
	$repeatorder = mysqli_real_escape_string($mysqli, trim($_POST['repeatorder']));
	$budgetpr = mysqli_real_escape_string($mysqli, trim($_POST['budgetpr']));
	$fixedpr = mysqli_real_escape_string($mysqli, trim($_POST['fixedpr']));

	// checking empty fields
	if(empty($koderak) || empty($deskripsi) || empty($spesifikasi) || empty($foto) || empty($maker)	|| empty($supplier)
			|| empty($kurs) || empty($harga) || empty($maxstok) || empty($minstok) || empty($leadtime) || empty($quantity)
			|| empty($kategori) || empty($repeatorder) || empty($budgetpr) || empty($fixedpr)){

		if(empty($koderak)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Kode Rak tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($deskripsi)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Deskripsi tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($spesifikasi)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Spesifikasi tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($foto)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Gambar tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($maker)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Maker tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($supplier)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Supplier tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($kurs)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Kurs tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($spesifikasi)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Spesifikasi tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($harga)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Harga tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($maxstok)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Max_Stok tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($minstok)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Min_Stok tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($leadtime)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Leadtime tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($quantity)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Quantity tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($kategori)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Kategori tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($repeatorder)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Quantity tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($budgetpr)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Budget Number tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}

		if(empty($fixedpr)) {
			echo "<a href='javascript:self.history.back();'>Kembali</a><br/>";
			echo "<font color='red'>Fixed Asset tidak boleh kosong.</font><br/>";
			die("Lakukan pengetikan update data dengan benar");
		}
	} else {
		//updating the table
		$result = mysqli_query($mysqli, "UPDATE sparepart SET koderak='$koderak', deskripsi='$deskripsi',
													 spesifikasi='$spesifikasi', foto='$foto', maker='$maker', supplier='$supplier', kurs='$kurs',
													 harga='$harga', maxstok='$maxstok', minstok='$minstok', Leadtime='$leadtime', quantity='$quantity',
													 kategori='$kategori', repeatorder='$repeatorder', budgetpr='$budgetpr', fixedpr='$fixedpr' WHERE uidgid=$uidgid");

		date_default_timezone_set('Asia/Jakara');
		$tgl_waktu = date("Y-m-d H:i:s");
		$tgl_now = date("Y-m-d");

		$result = mysqli_query($mysqli, "INSERT INTO sejarah SET koderak='$koderak', deskripsi='$deskripsi', spesifikasi='$spesifikasi',
													foto='$foto', maker='$maker', supplier='$supplier', kurs='$kurs', harga='$harga', maxstok='$maxstok',
													minstok='$minstok', Leadtime='$leadtime', quantity='$quantity', kategori='$kategori', repeatorder='$repeatorder',
													budgetpr='$budgetpr', fixedpr='$fixedpr', status='Ubah_Data', tglauto='$tgl_waktu', tglmanual='$tgl_now',
													userlogin='$userindex' ");

		//redirecting to the display page. In our case, it is pengeditan.php
			header("Location: pengeditan.php");
	}
}
?>
<?php

//getting id from url
$uidgid = $_GET['uidgid'];

//selecting data associated with this particular id
$result = mysqli_query($mysqli, "SELECT * FROM sparepart WHERE uidgid=$uidgid");

while($data = mysqli_fetch_array($result))
{
	$koderak = $data['koderak'];
	$deskripsi = $data['deskripsi'];
	$spesifikasi = $data['spesifikasi'];
	$foto= $data['foto'];
	$maker = $data['maker'];
	$supplier = $data['supplier'];
	$kurs = $data['kurs'];
	$harga = $data['harga'];
	$maxstok = $data['maxstok'];
	$minstok = $data['minstok'];
	$leadtime = $data['leadtime'];
	$quantity = $data['quantity'];
	$kategori = $data['kategori'];
	$repeatorder = $data['repeatorder'];
	$budgetpr = $data['budgetpr'];
	$fixedpr = $data['fixedpr'];

}
?>
<html>
<head>
	<title>Edit_Data</title>
</head>

<link rel="stylesheet" type="text/css" href="style_1.css">
<link rel="stylesheet" type="text/css" href="style_2.css">
<link rel="stylesheet" type="text/css" href="style_3.css">

<style>
a {
	text-decoration: none;
}
body {
    background-image: url("bg.png");
    background-repeat: repeat;
}
</style>

<body>

<br><br>
	<form name="" method="post" action="edit.php">
		<table cellpadding=3 cellspacing=3 align="left" width="40%" border="0">

			<tr> <td></td>
				<td>Kode Rak</td>
				<td><input type="text" name="koderak" value="<?php echo $koderak;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Deskripsi</td>
				<td><input type="text" name="deskripsi" value="<?php echo $deskripsi;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Spesifikasi</td>
				<td><input type="text" name="spesifikasi" value="<?php echo $spesifikasi;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Image</td>
				<td><input type="text" name="foto" value="<?php echo $foto;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Maker</td>
				<td><input type="text" name="maker" value="<?php echo $maker;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Supplier</td>
				<td><input type="text" name="supplier" value="<?php echo $supplier;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Mata Uang</td>
				<td><input type="text" name="kurs" value="<?php echo $kurs;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Harga</td>
				<td><input type="text" name="harga" value="<?php echo $harga;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Maksimal Stok</td>
				<td><input type="text" name="maxstok" value="<?php echo $maxstok;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Minimal Stok</td>
				<td><input type="text" name="minstok" value="<?php echo $minstok;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Lead Time</td>
				<td><input type="text" name="leadtime" value="<?php echo $leadtime;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Quantity</td>
				<td><input type="text" name="quantity" value="<?php echo $quantity;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Kategori</td>
				<td><input type="text" name="kategori" value="<?php echo $kategori;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Repeat Order</td>
				<td><input type="text" name="repeatorder" value="<?php echo $repeatorder;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Budget Number</td>
				<td><input type="text" name="budgetpr" value="<?php echo $budgetpr;?>"></td>
			</tr>

			<tr> <td></td>
				<td>Fixed Asset</td>
				<td><input type="text" name="fixedpr" value="<?php echo $fixedpr;?>"></td>
			</tr>

			<!-- koneksi ke Database, dan mengambil nilai nomor id = uidgid (AUTO_INCREMENT) -->
			<tr> <td></td>
				<td> <input type="hidden" name="uidgid" value=<?php echo $_GET['uidgid'];?>> </td>
				<td> <input type="submit" name="update" value="Update" title="Memperbaharui Data"> </td>
			</tr>

			<tr> <td></td>
				<td></td>
				<td> <input type="button" value="Cancel" onclick="window.location.href='pengeditan.php'" title="Ke Halaman Editing"> </td>
			</tr>


		</table>
	</form>

</body>
</html>
