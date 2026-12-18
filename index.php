<?php
session_start();
if(!isset($_SESSION['user_formlog'])) {
   header('location:/login.php');
} else {
   $userindex = $_SESSION['user_formlog'];
}
?>

<html>
<head>
 <title>Form Index</title>
</head>

<style>
body{
  background-image: linear-gradient(to top, #9795f0 0%, #fbc8d4 100%);
  height: 97%;
}
p.xidx1{
  color: red;
  font-family: "Freestyle Script";
  font-size: 70px;
  /* The opacity property can take a value from 0.0 - 1.0. The lower value, the more transparent */
  opacity: 0.7;
}
a.xidx2{
  color: black;
  background-image: linear-gradient(-20deg, #ddd6f3 0%, #faaca8 100%, #faaca8 100%);
  font-family: "Agency FB";
  font-size: 50;
}
a.xidx3{
  color: black;
  background-image: linear-gradient(-20deg, #dcb0ed 0%, #99c99c 100%);
  font-family: "Agency FB";
  font-size: 50;
}
a {
  text-decoration: none;
}
</style>

<body>
<div align='center'>
  <p class="xidx1"> <?php echo " Selamat Datang $userindex";?></p>
     <a class="xidx2" href="logout.php"><b>Logout Program</b></a>
     <br/> <br/> <br/>
     <a class="xidx3" href="/monitorix/menu_utama.php"><b>Login Ke Menu Utama</b></a>
  </div>
</body>

</html>
