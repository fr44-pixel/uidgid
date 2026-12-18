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
include('dbcon.php');
?>

<!DOCTYPE html>
<html>
<head>
<title>..:: EDITING ::..</title>
</head>

<link rel="stylesheet" type="text/css" href="style_1.css">
<link rel="stylesheet" type="text/css" href="style_2.css">
<link rel="stylesheet" type="text/css" href="style_3.css">

<style>
#ruslan {
  font-family: arial;
  font-size: 13px;
  border-collapse: collapse;
  width: auto;
}
#ruslan td, #ruslan th{
  border: 1px dashed #808080;
  padding: 5px;
}
#ruslan tr:nth-child(even){
  background-color: white;
}
#ruslan tr:hover{
  background-color: #D2FFFC;
}
#ruslan th{
  padding-top: 15px;
  padding-bottom: 15px;
  padding-left: 10px;
  padding-right: 10px;
  text-align: center;
  background-color: black;
  color: #A6FF00;
}
body {
    background-image: url("bg.png");
    background-repeat: repeat;
}

input, textarea, select {
  outline: 0;
}
input:hover, textarea:hover, input:focus, textarea:focus {
  border: solid 2px blue;
}
a {
	text-decoration: none;
}
</style>

<body>

	<div class="marquee">
	  <p>Created By : RUSLAN__</p>
	</div>

	<div class="link0 link1">
<a href="/monitorix/menu_utama.php" title="Ke Halaman Utama">HOME</a>
	</div>

	<div class="link0 link1">
<a href="addhtml.php" title="Tambah Data Baru">ADD_NEW</a>
	</div>

		<form method="POST" action="search1.php">
		<input class="inp_A0 inp_A1 inp_A2" type="text" name="search"  placeholder="Pencarian Semua Part">
		</form>

		<form method="POST" action="search2.php">
		<input class="inp_A0 inp_A1 inp_A2" type="text" name="search" placeholder="Pencarian Deskripsi">
		</form>

		<form method="POST" action="search3.php">
		<input class="inp_A0 inp_A1 inp_A2" type="text" name="search" placeholder="Pencarian Spesifikasi">
		</form>

<br><br><br>

<table id="ruslan">
	<thead>
		<tr>
			<th> NO </th>
		  <th> KODE_RAK </th>
		  <th> DESKRIPSI </th>
		  <th> SPESIFIKASI </th>
			<th> PICTURE </th>
		  <th> MAKER </th>
		  <th> SUPPLIER </th>
		  <th> KURS </th>
		  <th> HARGA </th>
		  <th> MAX_STOK </th>
		  <th> MIN_STOK </th>
		  <th> LEAD_TIME </th>
		  <th> QTY </th>
		  <th> KATEGORI </th>
		  <th> REP_ORDER </th>
		  <th> BUDGET_NO </th>
		  <th> FIXED_ASSET </th>
			<th> ACTION </th>
		</tr>
	</thead>

<tbody>

	<?php
	$no = 1;

	$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
	$sql = "SELECT * FROM sparepart";
	$query = mysqli_query($conn, $sql);

	while($data=mysqli_fetch_array($query)){
		?>

	<tr>
		<td align='center'><?php echo $no++; ?></td>
		<td> <?php echo $data['koderak']; ?></td>
	 	<td> <?php echo $data['deskripsi']; ?></td>
	 	<td> <?php echo $data['spesifikasi']; ?></td>
		<td align='center'>
				 <?php echo "<img src=/monitorix/gambar/".$data['foto']." width='50' height='50'>
				 <a href=/monitorix/gambar/".$data['foto']." target=_new title=Buka Gambar Di Tab Baru>Lihat_Gambar</a></h6> </td>";?></td>
		<td> <?php echo $data['maker']; ?></td>
		<td> <?php echo $data['supplier']; ?></td>
		<td align='center'> <?php echo $data['kurs']; ?></td>
		<td align='right'> <?php echo $data['harga']; ?></td>
		<td align='center'> <?php echo $data['maxstok']; ?></td>
		<td align='center'> <?php echo $data['minstok']; ?></td>
		<td align='center'> <?php echo $data['leadtime']; ?></td>
		<td align='center'> <?php echo $data['quantity']; ?></td>
		<td align='center'> <?php echo $data['kategori']; ?></td>
		<td align='center'> <?php echo $data['repeatorder']; ?></td>
		<td> <?php echo $data['budgetpr']; ?></td>
		<td> <?php echo $data['fixedpr']; ?></td>
		<!-- koneksi ke Database AUTO_INCREMENT, dan mengambil nilai nomor id = uidgid -->
		<td> <?php echo "<a href=\"edit.php?uidgid=$data[uidgid]\" >Edit</a>
				 <a href=\"delete.php?uidgid=$data[uidgid]\" onClick=\"return confirm('Anda Yakin Akan Menghapus Data Ini?')\">Delete</a>"; ?></td>
  </tr>

		<?php
			}
				?>

</tbody>
</table>

</body>
</html>
