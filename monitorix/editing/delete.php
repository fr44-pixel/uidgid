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

<?php
//including the database connection file
include("dbcon.php");

//getting id of the data from url
$uidgid = $_GET['uidgid'];

date_default_timezone_set('Asia/Jakara');
$tgl_waktu = date("Y-m-d H:i:s");
$tgl_now = date("Y-m-d");

//menduplikasi isi dari tabel sumber sebelum data di hapus
$duplikat = mysqli_query($mysqli, "INSERT INTO sejarah (koderak,deskripsi,spesifikasi,foto,maker,supplier,
						kurs,harga,maxstok,minstok,leadtime,quantity,kategori,repeatorder,budgetpr,fixedpr,status,
						tglauto,tglmanual,userlogin) SELECT koderak,deskripsi,spesifikasi,foto,maker,supplier,kurs,
						harga,maxstok,minstok,leadtime,quantity,kategori,repeatorder,budgetpr,fixedpr,'Hapus_Data',
						'$tgl_waktu','$tgl_now','$userindex' FROM sparepart WHERE uidgid=$uidgid");

//$last_id = mysqli_insert_id($mysqli,$duplikat);
//$perbaharui = "UPDATE sejarah SET status='Hapus_Data' WHERE uid=$last_id";

//deleting the row from table
$result = mysqli_query($mysqli, "DELETE FROM sparepart WHERE uidgid=$uidgid");

//redirecting to the display page (pengeditan.php in our case)
header("Location:pengeditan.php");
?>
