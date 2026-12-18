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

<html>
<head>
	<title>Add_Data</title>
</head>

<body>

<?php
//including the database connection file
include_once("dbcon.php");

if(isset($_POST['Submit'])) {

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
	if(empty($koderak) || empty($deskripsi) || empty($spesifikasi) || empty($foto) || empty($maker)	||
		 empty($supplier) || empty($kurs) || empty($harga) || empty($maxstok) || empty($minstok) ||
		 empty($leadtime) || empty($quantity) || empty($kategori) || empty($repeatorder) || empty($budgetpr) || empty($fixedpr)){

		if(empty($koderak)) {
			echo "<font color='red'>Kode Rak tidak boleh kosong.</font><br/>";
		}

		if(empty($deskripsi)) {
			echo "<font color='red'>Deskripsi tidak boleh kosong.</font><br/>";
		}

		if(empty($spesifikasi)) {
			echo "<font color='red'>Spesifikasi tidak boleh kosong.</font><br/>";
		}

		if(empty($foto)) {
			echo "<font color='red'>Gambar tidak boleh kosong.</font><br/>";
		}

		if(empty($maker)) {
			echo "<font color='red'>Maker tidak boleh kosong.</font><br/>";
		}

		if(empty($supplier)) {
			echo "<font color='red'>Supplier tidak boleh kosong.</font><br/>";
		}

		if(empty($kurs)) {
			echo "<font color='red'>Mata Uang tidak boleh kosong.</font><br/>";
		}

		if(empty($harga)) {
			echo "<font color='red'>Harga tidak boleh kosong.</font><br/>";
		}

		if(empty($maxstok)) {
			echo "<font color='red'>Max Stok tidak boleh kosong.</font><br/>";
		}

		if(empty($minstok)) {
			echo "<font color='red'>Min Stok tidak boleh kosong.</font><br/>";
		}

		if(empty($leadtime)) {
			echo "<font color='red'>Lead Time tidak boleh kosong.</font><br/>";
		}

		if(empty($quantity)) {
			echo "<font color='red'>Quantity tidak boleh kosong.</font><br/>";
		}

		if(empty($kategori)) {
			echo "<font color='red'>Kategori tidak boleh kosong.</font><br/>";
		}

		if(empty($repeatorder)) {
			echo "<font color='red'>Repeat Order tidak boleh kosong.</font><br/>";
		}

		if(empty($budgetpr)) {
			echo "<font color='red'>Budget Number tidak boleh kosong.</font><br/>";
		}

		if(empty($fixedpr)) {
			echo "<font color='red'>Fixed Asset tidak boleh kosong.</font><br/>";
		}

		//link to the previous page
		echo "<br/><a href='javascript:self.history.back();'>Kembali</a>";
	} else {
		// if all the fields are filled (not empty)

		//insert data to database
		$result = mysqli_query($mysqli, "INSERT INTO sparepart(koderak,deskripsi,spesifikasi,foto,maker,supplier,kurs,harga,maxstok,minstok,leadtime,quantity,kategori,repeatorder,budgetpr,fixedpr)
							VALUES('$koderak','$deskripsi','$spesifikasi','$foto','$maker','$supplier','$kurs','$harga','$maxstok','$minstok','$leadtime','$quantity','$kategori','$repeatorder','$budgetpr','$fixedpr')");

		$tgl_waktu = date("Y-m-d H:i:s");
		$tgl_now = date("Y-m-d");

		$result = mysqli_query($mysqli, "INSERT INTO sejarah(koderak,deskripsi,spesifikasi,foto,maker,supplier,kurs,harga,maxstok,minstok,leadtime,quantity,kategori,repeatorder,budgetpr,fixedpr,status,tglauto,tglmanual,userlogin)
							VALUES('$koderak','$deskripsi','$spesifikasi','$foto','$maker','$supplier','$kurs','$harga','$maxstok','$minstok','$leadtime','$quantity','$kategori','$repeatorder','$budgetpr','$fixedpr','Data_Baru','$tgl_waktu','$tgl_now','$userindex')");

		//display success message
		echo "<font color='green'>Data terbaru berhasil disimpan.";
		echo "<br/><br/><a href='pengeditan.php'>Kembali ke halaman utama</a>";
	}
}
?>
</body>
</html>
