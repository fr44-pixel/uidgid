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
include('dbcon.php');
?>

<!DOCTYPE html>
<html>
<head>
<title>Hasil_Pencarian</title>
</head>

<link rel="stylesheet" type="text/css" href="style_1.css">
<link rel="stylesheet" type="text/css" href="style_2.css">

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
a {
	text-decoration: none;
}
</style>

	<body>

		<div class="link0 link1">
			<a href="sejarah.php" title="Ke Halaman History">KEMBALI</a>
				</div>
		<br><br>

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
  <th> STATUS </th>
  <th> TANGGAL </th>
  <th> USER </th>
        </tr>
      </thead>

			<tbody>

				<?php
				$no = 1;

				if (isset($_POST['search_spek'])){

					$search=$_POST['search_spek'];

					$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
					$sql = "SELECT * FROM sejarah WHERE spesifikasi like '%$search%'";
					$query = mysqli_query($conn, $sql);

					while($data=mysqli_fetch_array($query)){
						?>

			  <tr>
	  <td align='center'><?php echo $no++; ?></td>
	  <td> <?php echo $data['koderak']; ?></td>
	  <td> <?php echo $data['deskripsi']; ?></td>
	  <td> <?php echo $data['spesifikasi']; ?></td>
	 	<td align='center'>
	 			 <?php echo "<img class='link2' src=/monitorix/gambar/".$data['foto']." width='50' height='50'>
	       <a class='link2' href=/monitorix/gambar/".$data['foto']." target=_new title=Buka Gambar Di Tab Baru>Lihat_Gambar</a>"; ?></td>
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
	  <td> <?php echo $data['status']; ?></td>
	  <td> <?php echo $data['tglauto']; ?></td>
	  <td> <?php echo $data['userlogin']; ?></td>
	  </tr>

		<?php
			}}
				?>

  	</tbody>
		</table>

	</body>
	</html>
