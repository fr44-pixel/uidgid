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
