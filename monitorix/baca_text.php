<!DOCTYPE html>
<html>
<body>

<table cellpadding=1 cellspacing=1 align="center" width="0%" border="0">
<tr><td>
<div class="topnav-right">
        <a href="menu_utama.php"><h1>&#174;</h1></a>
     </div>
</td></tr>

<?php
$myfile = fopen("log.txt", "r") or die("Unable to open file!");
// Output one line until end-of-file
while(!feof($myfile)) {
  echo fgets($myfile) . "<br>";
}
fclose($myfile);
?>

</body>
</html>
