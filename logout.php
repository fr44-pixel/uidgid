<?php
   session_start();
   session_destroy();
?>

<html>
  <head>
   <title>Form Keluar</title>
  </head>
<style>
body{
  background-image: linear-gradient(to top, #df89b5 0%, #bfd9fe 100%);
  height: 97%;
}
p.xlogout1{
  color: black;
  text-align: center;
  font-family: "Freestyle script";
  font-size: 70px;
  /* The opacity property can take a value from 0.0 - 1.0. The lower value, the more transparent */
  opacity: 0.7;
}
p.xlogout2{
  color: #a04000;
  text-align: center;
  font-family: "Agency FB";
  font-weight: bold;
  font-size: 40px;
}
a.xlogout3{
  color: black;
  background-image: linear-gradient(-225deg, #2CD8D5 0%, #C5C1FF 56%, #FFBAC3 100%);
  font-family: "Cooper Black";
  font-size: 40px;
}
a {
  text-decoration: none;
}
</style>
  <body>
    <br><br><br>
    <p class="xlogout1">Anda Telah Berhasil Logout ...</p>
    <p class="xlogout2">Silahkan Klik &ensp;
    <b><a class="xlogout3" href="login.php">DISINI</a></b> &ensp; Untuk Login Kembali
    </p>
  </body>
</html>
